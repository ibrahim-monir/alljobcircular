<?php
namespace App\Http\Controllers;
use App\Mail\CandidateApplicationStatusMail;
use App\Models\Job;
use App\Models\User;
use App\Models\Application;
use App\Models\ContactMessage;
use App\Models\HiringInvitation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
class DashboardController extends Controller {
    public function index(Request $request) {
        $user = $request->user();
        if ($user->role === 'admin') {
            $stats = [
                'users' => User::count(),
                'employers' => User::where('role', 'employer')->count(),
                'job_seekers' => User::where('role', 'job_seeker')->count(),
                'jobs' => Job::count(),
                'pending' => Job::where('status', 'pending')->count(),
                'published' => Job::published()->count(),
                'expired' => Job::where('status', 'published')->whereDate('deadline', '<', today())->count(),
                'applications' => Application::count(),
                'unread_messages' => ContactMessage::where('is_read', false)->count(),
            ];
            $jobs = Job::with('employer')->latest()->take(30)->get();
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
        $savedJobIds = $savedJobs->modelKeys();
        $stats = [
            'applications' => $applications->count(),
            'reviewing' => $applications->where('status', 'reviewing')->count(),
            'shortlisted' => $applications->where('status', 'shortlisted')->count(),
            'saved' => $savedJobs->count(),
        ];

        return view('dashboard.seeker', compact('applications', 'savedJobs', 'savedJobIds', 'stats', 'hiringInvitations'));
    }
    public function approve(Job $job) { $job->update(['status'=>'published']); return back()->with('success', __('The job has been published.')); }
    public function reject(Job $job) { $job->update(['status'=>'rejected']); return back()->with('success', __('The job has been rejected.')); }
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
