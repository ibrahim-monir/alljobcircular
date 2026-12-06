<?php
namespace App\Http\Controllers;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Mail\CandidateApplicationConfirmationMail;
use App\Mail\EmployerApplicationReceivedMail;
use App\Models\Job;
use App\Models\Application;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
class ApplicationController extends Controller {
    public function previewGeneratedCv(Request $request) {
        abort_unless($request->user()->role === 'job_seeker', 403);

        return view('cv.preview', ['candidate' => $request->user()]);
    }

    public function downloadGeneratedCv(Request $request) {
        abort_unless($request->user()->role === 'job_seeker', 403);

        $candidate = $request->user();
        $pdf = Pdf::loadView('cv.pdf', ['candidate' => $candidate])
            ->setPaper('a4', 'portrait');

        $filename = str($candidate->name)->slug('-')->toString().'-cv.pdf';

        return $pdf->download($filename);
    }
    public function store(Request $request, Job $job) {
        abort_unless(
            $job->status === 'published'
                && (! $job->scheduled_at || $job->scheduled_at->lte(now()))
                && $job->application_status === 'open',
            404
        );
        $data = $request->validate(['cover_letter' => 'nullable|string|max:10000']);
        $application = Application::firstOrCreate(
            ['job_id' => $job->id, 'job_seeker_id' => $request->user()->id],
            ['cover_letter' => $data['cover_letter'] ?? null, 'status' => 'submitted']
        );

        if ($application->wasRecentlyCreated) {
            $application->load(['candidate', 'job']);
            Mail::to($job->employer->email)->send(new EmployerApplicationReceivedMail($application));
            Mail::to($application->candidate->email)->send(new CandidateApplicationConfirmationMail($application));
        }

        return back()->with('success', __('Your application has been received.'));
    }
    public function save(Request $request, Job $job) {
        abort_unless(
            $job->status === 'published'
                && (! $job->scheduled_at || $job->scheduled_at->lte(now()))
                && $job->application_status === 'open',
            404
        );
        $request->user()->savedJobs()->syncWithoutDetaching([$job->id]);
        return back()->with('success', __('The job was added to your saved jobs.'));
    }
    public function unsave(Request $request, Job $job) {
        $request->user()->savedJobs()->detach($job->id);
        return back()->with('success', __('The job was removed from your saved jobs.'));
    }
    public function uploadCv(Request $request) {
        $request->validate(['cv'=>'required|file|mimes:pdf|max:5120']);
        $path = $request->file('cv')->store('cvs','local');
        $request->user()->update(['cv_path'=>$path]);
        return back()->with('success', __('CV uploaded successfully.'));
    }
    public function downloadCv(Request $request, User $user) {
        $viewer = $request->user();
        abort_unless(
            $viewer->role === 'admin'
                || $user->applications()->whereHas('job', fn ($query) => $query->where('employer_id', $viewer->id))->exists(),
            403
        );
        abort_unless($user->cv_path && Storage::disk('local')->exists($user->cv_path),404);
        return Storage::disk('local')->download($user->cv_path, 'candidate-'.$user->id.'-cv.pdf');
    }
}
