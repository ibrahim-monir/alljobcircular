<?php

namespace App\Http\Controllers;

use App\Mail\JobUpdateMail;
use App\Models\Job;
use App\Models\JobUpdate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class JobUpdateController extends Controller
{
    /** Public list of the latest admit cards, exam dates and results across all circulars. */
    public function index(Request $request)
    {
        $type = $request->validate(['type' => 'nullable|in:'.implode(',', array_keys(JobUpdate::TYPES))])['type'] ?? null;

        $updates = JobUpdate::query()
            ->with('job:id,title,slug,company_name,category,company_id', 'job.company:id,type')
            ->whereHas('job', fn ($q) => $q->where('status', 'published'))
            ->when($type, fn ($q) => $q->where('type', $type))
            ->latest()
            ->paginate(24)
            ->withQueryString();

        return view('updates.index', compact('updates', 'type'));
    }

    public function store(Request $request, Job $job)
    {
        $data = $request->validate([
            'type' => 'required|in:'.implode(',', array_keys(JobUpdate::TYPES)),
            'title' => 'required|string|max:255',
            'event_date' => 'nullable|date',
            'link' => 'nullable|url|max:500',
            'body' => 'nullable|string|max:5000',
            'file' => 'nullable|file|mimes:pdf,jpg,jpeg,png,webp|max:10240',
            'notify' => 'nullable|boolean',
        ]);

        if ($request->hasFile('file')) {
            $data['file_path'] = $request->file('file')->store('job-updates', 'local');
        }
        unset($data['file'], $data['notify']);
        $data['created_by'] = $request->user()->id;

        $update = $job->updates()->create($data);

        $sent = $request->boolean('notify') ? $this->notifySavers($update) : 0;

        return redirect()->to(route('jobs.show', $job->slug).'#updates')->with('success', $sent
            ? __('Update added. :count people who saved this job were emailed.', ['count' => $sent])
            : __('Update added.'));
    }

    public function destroy(JobUpdate $update)
    {
        if ($update->file_path) {
            Storage::disk('local')->delete($update->file_path);
        }
        $job = $update->job;
        $update->delete();

        return redirect()->to(route('jobs.show', $job->slug).'#updates')->with('success', __('Update deleted.'));
    }

    public function file(Request $request, JobUpdate $update)
    {
        abort_unless($update->file_path && Storage::disk('local')->exists($update->file_path), 404);
        $job = $update->job;
        abort_unless($job->status === 'published' || $request->user()?->role === 'admin', 404);

        $name = (Str::slug($update->typeLabel().' '.$job->title) ?: 'update-'.$update->id).'.'.pathinfo($update->file_path, PATHINFO_EXTENSION);

        return $request->boolean('download')
            ? Storage::disk('local')->download($update->file_path, $name)
            : Storage::disk('local')->response($update->file_path, $name);
    }

    /** Email everyone who saved this job. Mail failures are logged and never block the admin. */
    private function notifySavers(JobUpdate $update): int
    {
        $sent = 0;
        $update->job->savedBy()->where('is_active', true)->whereNotNull('email_verified_at')
            ->select('users.id', 'users.email')
            ->chunk(100, function ($users) use ($update, &$sent) {
                foreach ($users as $user) {
                    try {
                        Mail::to($user->email)->send(new JobUpdateMail($update));
                        $sent++;
                    } catch (\Throwable $e) {
                        Log::warning('Job update email failed', ['user' => $user->id, 'update' => $update->id, 'error' => $e->getMessage()]);
                    }
                }
            });

        return $sent;
    }
}
