<?php

namespace App\Mail;

use App\Models\HiringInvitation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class HiringInvitationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public HiringInvitation $invitation)
    {
    }

    public function envelope(): Envelope
    {
        $employer = $this->invitation->employer->company_name ?: $this->invitation->employer->name;
        $subject = $this->invitation->isInterview()
            ? __('Interview invitation from :employer', ['employer' => $employer])
            : __('A hiring invitation from :employer', ['employer' => $employer]);

        return new Envelope(subject: $subject.' | '.config('app.name'));
    }

    public function content(): Content
    {
        return new Content(view: 'emails.hiring-invitation');
    }
}
