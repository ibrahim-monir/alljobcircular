<?php

namespace App\Http\Controllers;

use App\Models\HiringInvitation;
use App\Models\User;
use Illuminate\Http\Request;

class JobSeekerDirectoryController extends Controller
{
    public function show(Request $request, User $candidate)
    {
        $viewer = $request->user();
        abort_unless(
            $candidate->role === 'job_seeker'
                && $candidate->is_active
                && $candidate->email_verified_at,
            404
        );

        $isPublic = $candidate->is_profile_public;
        $isVisibleToViewerEmployer = $viewer?->role === 'employer'
            && $viewer->is_active
            && $viewer->email_verified_at
            && $candidate->is_profile_visible_to_employers;
        abort_unless($isPublic || $isVisibleToViewerEmployer, 404);

        $invitation = null;
        if ($viewer?->role === 'employer' && $viewer->is_active && $viewer->email_verified_at) {
            $invitation = HiringInvitation::query()
                ->where('employer_id', $viewer->id)
                ->where('candidate_id', $candidate->id)
                ->latest()
                ->first();
        }

        $contactShared = $viewer?->role === 'employer'
            && $viewer->is_active
            && $viewer->email_verified_at
            && $invitation?->status === 'accepted'
            && $candidate->is_profile_visible_to_employers;

        return view('job-seekers.show', compact('candidate', 'invitation', 'contactShared'));
    }

    public function index(Request $request)
    {
        $viewer = $request->user();
        $filters = $request->validate([
            'q' => 'nullable|string|max:120',
            'skills' => 'nullable|string|max:120',
            'education' => 'nullable|string|max:120',
            'experience' => 'nullable|string|max:120',
        ]);

        $candidatesQuery = User::query()
            ->where('role', 'job_seeker')
            ->where('is_active', true)
            ->whereNotNull('email_verified_at')
            ->where(function ($query) use ($viewer) {
                $query->where('is_profile_public', true);
                if ($viewer?->role === 'employer' && $viewer->is_active && $viewer->email_verified_at) {
                    $query->orWhere('is_profile_visible_to_employers', true);
                }
            });

        if (! empty($filters['q'])) {
            $search = '%'.$filters['q'].'%';
            $candidatesQuery->where(function ($query) use ($search) {
                $query->where('name', 'like', $search)
                    ->orWhere('skills', 'like', $search)
                    ->orWhere('education', 'like', $search)
                    ->orWhere('work_experience', 'like', $search);
            });
        }

        foreach ([
            'skills' => 'skills',
            'education' => 'education',
            'experience' => 'work_experience',
        ] as $filter => $column) {
            if (! empty($filters[$filter])) {
                $candidatesQuery->where($column, 'like', '%'.$filters[$filter].'%');
            }
        }

        $candidates = $candidatesQuery
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        $pendingInvitationCandidateIds = [];
        if ($viewer?->role === 'employer' && $viewer->is_active && $viewer->email_verified_at) {
            $pendingInvitationCandidateIds = HiringInvitation::query()
                ->where('employer_id', $viewer->id)
                ->where('status', 'pending')
                ->whereIn('candidate_id', $candidates->getCollection()->modelKeys())
                ->pluck('candidate_id')
                ->all();
        }

        return view('job-seekers.index', compact('candidates', 'filters', 'pendingInvitationCandidateIds'));
    }
}
