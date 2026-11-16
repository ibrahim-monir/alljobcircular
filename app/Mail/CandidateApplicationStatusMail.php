<?php

namespace App\Mail;

use App\Models\Application;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CandidateApplicationStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Application $application, public string $previousStatus)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Application update: '.$this->application->job->title);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.candidate-application-status');
    }
}
