<?php

namespace App\Mail;

use App\Models\HiringInvitation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class HiringInvitationResponseMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public HiringInvitation $invitation)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Hiring invitation '.$this->invitation->status);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.hiring-invitation-response');
    }
}
