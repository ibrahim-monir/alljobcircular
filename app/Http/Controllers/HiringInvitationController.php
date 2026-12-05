<?php

namespace App\Http\Controllers;

use App\Mail\HiringInvitationMail;
use App\Mail\HiringInvitationResponseMail;
use App\Models\HiringInvitation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class HiringInvitationController extends Controller
{
    public function store(Request $request, User $candidate)
    {
        abort_unless(
            $candidate->role === 'job_seeker'
                && $candidate->is_active
                && ($candidate->is_profile_visible_to_employers || $candidate->is_profile_public)
                && $candidate->email_verified_at,
            404
        );

        $data = $request->validate([
            'message' => 'nullable|string|max:2000',
            'job_id' => ['nullable', 'integer', Rule::exists('jobs', 'id')->where('employer_id', $request->user()->id)],
            'interview_type' => ['nullable', Rule::in(HiringInvitation::INTERVIEW_TYPES)],
            'interview_at' => ['nullable', 'date', 'after:now', 'required_with:interview_type'],
            'interview_location' => ['nullable', 'string', 'max:500', 'required_with:interview_at'],
        ], [
            'interview_at.required_with' => __('Please choose the interview date and time.'),
            'interview_location.required_with' => __('Please add the interview address or meeting link.'),
        ]);

        $pendingInvitation = HiringInvitation::query()
            ->where('employer_id', $request->user()->id)
            ->where('candidate_id', $candidate->id)
            ->where('status', 'pending')
            ->exists();

        if ($pendingInvitation) {
            return back()->withErrors(['invitation' => __('A hiring invitation is already pending for this candidate.')]);
        }

        $invitation = HiringInvitation::create([
            'employer_id' => $request->user()->id,
            'candidate_id' => $candidate->id,
            'message' => $data['message'] ?? null,
            'job_id' => $data['job_id'] ?? null,
            'interview_type' => $data['interview_type'] ?? null,
            'interview_at' => $data['interview_at'] ?? null,
            'interview_location' => $data['interview_location'] ?? null,
        ]);

        $invitation->load(['employer', 'candidate', 'job']);
        Mail::to($candidate->email)->send(new HiringInvitationMail($invitation));

        return back()->with('success', $invitation->isInterview() ? __('Interview invitation sent.') : __('Hiring invitation sent.'));
    }

    public function respond(Request $request, HiringInvitation $invitation)
    {
        abort_unless($invitation->candidate_id === $request->user()->id, 403);

        $data = $request->validate([
            'status' => 'required|in:accepted,declined',
        ]);

        if ($invitation->status !== 'pending') {
            return back()->withErrors(['invitation' => __('This hiring invitation has already been answered.')]);
        }

        $invitation->update([
            'status' => $data['status'],
            'responded_at' => now(),
        ]);

        $invitation->load(['employer', 'candidate']);
        Mail::to($invitation->employer->email)->send(new HiringInvitationResponseMail($invitation));

        return back()->with('success', $data['status'] === 'accepted'
            ? __('Hiring invitation accepted.')
            : __('Hiring invitation declined.'));
    }
}
