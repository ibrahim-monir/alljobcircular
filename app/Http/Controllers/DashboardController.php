<?php
namespace App\Http\Controllers;
use App\Mail\CandidateApplicationStatusMail;
use App\Models\Job;
use App\Models\User;
use App\Models\Application;
use App\Models\ContactMessage;
use App\Models\HiringInvitation;
use App\Services\JobPublisher;
use App\Services\RecommendedJobFinder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
class DashboardController extends Controller {
    public function index(Request $request, RecommendedJobFinder $recommendedJobFinder) {
        $user = $request->user();
        if ($user->role === 'admin') {
            $filters = $request->validate([
                'q' => ['nullable', 'string', 'max:120'],
                'status' => ['nullable', 'in:draft,pending,published,rejected,expired'],
                'featured' => ['sometimes', 'boolean'],
                'possible_duplicate' => ['sometimes', 'boolean'],
            ]);
            $stats = [
                'users' => User::count(),
                'employers' => User::where('role', 'employer')->count(),
                'job_seekers' => User::where('role', 'job_seeker')->count(),
                'jobs' => Job::count(),
                'pending' => Job::where('status', 'pending')->count(),
                'published' => Job::published()->count(),
                'expired' => Job::where('status', 'expired')->count(),
                'applications' => Application::count(),
                'unread_messages' => ContactMessage::where('is_read', false)->count(),
            ];
            $jobs = Job::filterAdminListing($filters)->with([
                'company:id,type,logo_path,updated_at',
                'employer:id,role,company_logo_path',
            ])->latest()->take(30)->get();
            $applications = Application::with(['job.employer', 'candidate'])->latest()->take(10)->get();
            $recentUsers = User::latest()->take(8)->get();
            $recentMessages = ContactMessage::latest()->take(5)->get();

            return view('dashboard.admin', compact('stats', 'jobs', 'applications', 'recentUsers', 'recentMessages'));
        }

        if ($user->role === 'employer') {
            $jobs = Job::where('employer_id', $user->id)
                ->withCount('applications')
                ->with(['applications.candidate'])
                ->latest()
                ->get();
            $hiringInvitations = HiringInvitation::with(['candidate', 'job'])
                ->where('employer_id', $user->id)
                ->latest()
                ->get();
            $stats = [
                'jobs' => $jobs->count(),
                'published' => $jobs->where('status', 'published')->count(),
                'pending' => $jobs->where('status', 'pending')->count(),
                'applications' => $jobs->sum('applications_count'),
            ];

            return view('dashboard.employer', compact('jobs', 'stats', 'hiringInvitations'));
        }

        $hiringInvitations = HiringInvitation::with(['employer', 'job'])
            ->where('candidate_id', $user->id)
            ->latest()
            ->get();
        $applications = Application::with('job')
            ->where('job_seeker_id', $user->id)
            ->latest()
            ->get();
        $savedJobs = $user->savedJobs()->orderByDesc('jobs.created_at')->get();
        $jobAlerts = $user->jobAlerts()->latest()->get();
        $recentlyViewedJobs = $user->jobViews()
            ->with(['job.company:id,type,logo_path,updated_at', 'job.employer:id,role,company_logo_path', 'job.latestUpdate'])
            ->latest('viewed_at')
            ->orderByDesc('id')
            ->take(6)
            ->get()
            ->pluck('job')
            ->filter()
            ->values();
        $recommendedJobs = $recommendedJobFinder->for($user);
        $profileCompletionChecks = $user->profileCompletionChecks();
        $profileCompletion = $user->profile_completion_percentage;
        $savedJobIds = $savedJobs->modelKeys();
        $stats = [
            'applications' => $applications->count(),
            'reviewing' => $applications->where('status', 'reviewing')->count(),
            'shortlisted' => $applications->where('status', 'shortlisted')->count(),
            'saved' => $savedJobs->count(),
        ];

        return view('dashboard.seeker', compact('applications', 'savedJobs', 'savedJobIds', 'jobAlerts', 'stats', 'hiringInvitations', 'recentlyViewedJobs', 'recommendedJobs', 'profileCompletionChecks', 'profileCompletion'));
    }
    public function approve(Job $job, JobPublisher $publisher) {
        abort_unless($job->status !== 'expired' && ! $job->deadline_at?->isPast(), 422);
        $job->update(['status'=>'published']);
        $publisher->notifyIfReady($job);
        return back()->with('success', __('The job has been published.'));
    }
    public function reject(Job $job) { $job->update(['status'=>'rejected']); return back()->with('success', __('The job has been rejected.')); }
    public function bulkJobAction(Request $request, JobPublisher $publisher)
    {
        $data = $request->validate([
            'job_ids' => ['required', 'array', 'min:1', 'max:30'],
            'job_ids.*' => ['required', 'integer', 'distinct', 'exists:jobs,id'],
            'action' => ['required', 'in:approve,reject,delete,feature,unfeature,urgent,clear_urgent,verify,unverify'],
        ]);
        $jobs = Job::whereIn('id', $data['job_ids'])->get();
        $count = $jobs->count();

        if ($data['action'] === 'approve') {
            $approved = 0;
            foreach ($jobs as $job) {
                if ($job->status === 'published' || $job->status === 'expired' || $job->deadline_at?->isPast()) {
                    continue;
                }

                $job->update(['status' => 'published']);
                $publisher->notifyIfReady($job);
                $approved++;
            }

            return back()->with('success', __('Bulk action completed: :count jobs approved.', ['count' => $approved]));
        }

        if ($data['action'] === 'reject') {
            Job::whereIn('id', $jobs->modelKeys())->update(['status' => 'rejected']);

            return back()->with('success', __('Bulk action completed: :count jobs rejected.', ['count' => $count]));
        }

        $bulkFlags = [
            'feature' => ['featured' => true],
            'unfeature' => ['featured' => false],
            'urgent' => ['urgent' => true],
            'clear_urgent' => ['urgent' => false],
            'verify' => ['verified' => true],
            'unverify' => ['verified' => false],
        ];
        if (isset($bulkFlags[$data['action']])) {
            Job::whereIn('id', $jobs->modelKeys())->update($bulkFlags[$data['action']]);

            return back()->with('success', __('Bulk action completed: :count jobs updated.', ['count' => $count]));
        }

        foreach ($jobs as $job) {
            $file = $job->circular_file_path;
            $job->delete();

            if ($file) {
                Storage::disk('local')->delete($file);
            }
        }

        return back()->with('success', __('Bulk action completed: :count jobs deleted.', ['count' => $count]));
    }

    public function applicationStatus(Request $request, Application $application) {
        $request->validate(['status'=>'required|in:reviewing,shortlisted,interview,rejected,selected']);
        abort_unless($request->user()->role==='admin' || $application->job->employer_id===$request->user()->id,403);
        $previousStatus = $application->status;
        $application->update(['status'=>$request->status]);

        if ($previousStatus !== $application->status) {
            $application->load(['candidate', 'job']);
            Mail::to($application->candidate->email)
                ->send(new CandidateApplicationStatusMail($application, $previousStatus));
        }

        return back()->with('success', __('Application status updated.'));
    }
}
