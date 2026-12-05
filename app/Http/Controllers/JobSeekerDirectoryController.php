<?php

namespace App\Http\Controllers;

use App\Models\HiringInvitation;
use App\Models\Location;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class JobSeekerDirectoryController extends Controller
{
    public const EXPERIENCE_RANGES = [
        '0-1' => [0, 1],
        '1-3' => [1, 3],
        '3-5' => [3, 5],
        '5-10' => [5, 10],
        '10+' => [10, null],
    ];

    public const SORTS = ['recent', 'name', 'experience_desc', 'experience_asc'];

    /** Candidates the viewer is allowed to see. */
    private function visibleCandidates(?User $viewer): Builder
    {
        return User::query()
            ->where('role', 'job_seeker')
            ->where('is_active', true)
            ->whereNotNull('email_verified_at')
            ->where(function ($query) use ($viewer) {
                $query->where('is_profile_public', true);
                if ($viewer?->isVerifiedEmployer()) {
                    $query->orWhere('is_profile_visible_to_employers', true);
                }
            });
    }

    private function canView(?User $viewer, User $candidate): bool
    {
        if ($candidate->role !== 'job_seeker' || ! $candidate->is_active || ! $candidate->email_verified_at) {
            return false;
        }

        return $candidate->is_profile_public
            || ($viewer?->isVerifiedEmployer() && $candidate->is_profile_visible_to_employers);
    }

    public function index(Request $request)
    {
        $viewer = $request->user();
        $isEmployer = (bool) $viewer?->isVerifiedEmployer();

        $filters = $request->validate([
            'q' => 'nullable|string|max:120',
            'skills' => 'nullable|string|max:120',
            'education' => 'nullable|string|max:120',
            'location' => 'nullable|string|max:120',
            'exp' => ['nullable', Rule::in(array_keys(self::EXPERIENCE_RANGES))],
            'availability' => ['nullable', Rule::in(User::AVAILABILITY)],
            'photo' => 'nullable|boolean',
            'shortlisted' => 'nullable|boolean',
            'sort' => ['nullable', Rule::in(self::SORTS)],
        ]);

        $query = $this->visibleCandidates($viewer);

        if (! empty($filters['q'])) {
            $search = '%'.$filters['q'].'%';
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', $search)
                    ->orWhere('headline', 'like', $search)
                    ->orWhere('skills', 'like', $search)
                    ->orWhere('education', 'like', $search)
                    ->orWhere('work_experience', 'like', $search);
            });
        }

        if (! empty($filters['skills'])) {
            // Every comma separated skill must match.
            foreach (array_filter(array_map('trim', explode(',', $filters['skills']))) as $skill) {
                $query->where('skills', 'like', '%'.$skill.'%');
            }
        }

        if (! empty($filters['education'])) {
            $query->where('education', 'like', '%'.$filters['education'].'%');
        }

        if (! empty($filters['location'])) {
            $query->where('location', 'like', '%'.$filters['location'].'%');
        }

        if (! empty($filters['exp'])) {
            [$min, $max] = self::EXPERIENCE_RANGES[$filters['exp']];
            $query->where('experience_years', '>=', $min);
            if ($max !== null) {
                $query->where('experience_years', '<=', $max);
            }
        }

        if (! empty($filters['availability'])) {
            $query->where('availability', $filters['availability']);
        }

        if (! empty($filters['photo'])) {
            $query->whereNotNull('profile_photo_path');
        }

        if ($isEmployer && ! empty($filters['shortlisted'])) {
            $query->whereIn('id', DB::table('candidate_shortlists')->where('employer_id', $viewer->id)->select('candidate_id'));
        }

        $stats = [
            'total' => (clone $this->visibleCandidates($viewer))->count(),
            'available' => (clone $this->visibleCandidates($viewer))->whereIn('availability', ['immediate', 'one_month'])->count(),
        ];

        match ($filters['sort'] ?? 'recent') {
            'name' => $query->orderBy('name'),
            'experience_desc' => $query->orderByRaw('experience_years IS NULL')->orderByDesc('experience_years')->orderBy('name'),
            'experience_asc' => $query->orderByRaw('experience_years IS NULL')->orderBy('experience_years')->orderBy('name'),
            default => $query->orderByDesc('updated_at')->orderByDesc('id'),
        };

        $candidates = $query->paginate(12)->withQueryString();
        $candidateIds = $candidates->getCollection()->modelKeys();

        $invitationStatuses = [];
        $shortlistedIds = [];
        if ($isEmployer) {
            $invitationStatuses = HiringInvitation::query()
                ->where('employer_id', $viewer->id)
                ->whereIn('candidate_id', $candidateIds)
                ->orderBy('id')
                ->pluck('status', 'candidate_id')
                ->all();
            $shortlistedIds = DB::table('candidate_shortlists')
                ->where('employer_id', $viewer->id)
                ->pluck('candidate_id')
                ->all();
        }

        $locations = Location::query()->orderBy('name')->pluck('name')
            ->merge(User::query()->where('role', 'job_seeker')->whereNotNull('location')->distinct()->pluck('location'))
            ->map(fn ($l) => trim($l))->filter()->unique(fn ($l) => mb_strtolower($l))->sort()->values();

        // Kept for older views/partials that still read it.
        $pendingInvitationCandidateIds = array_keys(array_filter($invitationStatuses, fn ($s) => $s === 'pending'));

        return view('job-seekers.index', compact(
            'candidates', 'filters', 'stats', 'locations', 'isEmployer',
            'invitationStatuses', 'shortlistedIds', 'pendingInvitationCandidateIds'
        ));
    }

    public function show(Request $request, User $candidate)
    {
        $viewer = $request->user();
        abort_unless($this->canView($viewer, $candidate), 404);

        $isEmployer = (bool) $viewer?->isVerifiedEmployer();

        $invitation = null;
        $isShortlisted = false;
        if ($isEmployer) {
            $invitation = HiringInvitation::query()
                ->where('employer_id', $viewer->id)
                ->where('candidate_id', $candidate->id)
                ->latest('id')
                ->first();
            $isShortlisted = DB::table('candidate_shortlists')
                ->where('employer_id', $viewer->id)
                ->where('candidate_id', $candidate->id)
                ->exists();
        }

        $contactShared = $isEmployer
            && $invitation?->status === 'accepted'
            && $candidate->is_profile_visible_to_employers;

        $similar = collect();
        $skills = $candidate->skillList();
        if ($skills->isNotEmpty()) {
            $similar = $this->visibleCandidates($viewer)
                ->where('id', '!=', $candidate->id)
                ->where(function ($q) use ($skills) {
                    foreach ($skills->take(4) as $skill) {
                        $q->orWhere('skills', 'like', '%'.$skill.'%');
                    }
                })
                ->latest('updated_at')
                ->take(3)
                ->get();
        }

        return view('job-seekers.show', compact('candidate', 'invitation', 'contactShared', 'isEmployer', 'isShortlisted', 'similar'));
    }

    public function photo(Request $request, User $candidate)
    {
        abort_unless($this->canView($request->user(), $candidate), 404);
        abort_unless(
            $candidate->profile_photo_path && Storage::disk('local')->exists($candidate->profile_photo_path),
            404
        );

        return Storage::disk('local')->response($candidate->profile_photo_path, null, [
            'Cache-Control' => 'private, max-age=3600',
        ]);
    }

    public function toggleShortlist(Request $request, User $candidate)
    {
        $viewer = $request->user();
        abort_unless($viewer->isVerifiedEmployer() && $this->canView($viewer, $candidate), 404);

        $exists = DB::table('candidate_shortlists')
            ->where('employer_id', $viewer->id)
            ->where('candidate_id', $candidate->id);

        if ($exists->exists()) {
            $exists->delete();
            $shortlisted = false;
        } else {
            DB::table('candidate_shortlists')->insert([
                'employer_id' => $viewer->id,
                'candidate_id' => $candidate->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $shortlisted = true;
        }

        $message = $shortlisted ? __('Candidate added to your shortlist.') : __('Candidate removed from your shortlist.');

        if ($request->expectsJson()) {
            return response()->json(['shortlisted' => $shortlisted, 'message' => $message]);
        }

        return back()->with('success', $message);
    }
}