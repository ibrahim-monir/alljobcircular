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
        return new Envelope(subject: 'A hiring invitation from '.$this->invitation->employer->name);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.hiring-invitation');
    }
}
