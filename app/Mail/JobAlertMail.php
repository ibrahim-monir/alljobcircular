<?php

namespace App\Mail;

use App\Models\Job;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class JobAlertMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Job $job, public array $unsubscribeLinks = []) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: __('New job matches your alert: :title', ['title' => $this->job->title]));
    }

    public function content(): Content
    {
        return new Content(view: 'emails.job-alert', with: ['unsubscribeLinks' => $this->unsubscribeLinks]);
    }
}
