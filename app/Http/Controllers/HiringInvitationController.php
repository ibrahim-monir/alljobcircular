<?php

namespace App\Http\Controllers;

use App\Mail\HiringInvitationMail;
use App\Mail\HiringInvitationResponseMail;
use App\Models\HiringInvitation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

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
        ]);

        $invitation->load(['employer', 'candidate']);
        Mail::to($candidate->email)->send(new HiringInvitationMail($invitation));

        return back()->with('success', __('Hiring invitation sent.'));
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
