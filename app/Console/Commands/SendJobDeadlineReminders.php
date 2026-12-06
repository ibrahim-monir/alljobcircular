<?php

namespace App\Console\Commands;

use App\Mail\JobDeadlineReminderMail;
use App\Models\Job;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendJobDeadlineReminders extends Command
{
    protected $signature = 'jobs:send-deadline-reminders';

    protected $description = 'Email employers and applicants three days before an application deadline.';

    public function handle(): int
    {
        $jobs = Job::query()
            ->where('status', 'published')
            ->whereNull('deadline_reminder_sent_at')
            ->whereDate('deadline', today()->addDays(3)->toDateString())
            ->where(fn ($query) => $query->whereNull('scheduled_at')->orWhere('scheduled_at', '<=', now()))
            ->with(['employer', 'applications.candidate'])
            ->get()
            ->filter(fn (Job $job) => $job->deadline_at?->isFuture());

        foreach ($jobs as $job) {
            $recipients = collect([$job->employer])
                ->merge($job->applications->pluck('candidate'))
                ->filter(fn ($user) => $user && $user->is_active && $user->email_verified_at)
                ->unique('email');

            foreach ($recipients as $recipient) {
                Mail::to($recipient->email)->send(new JobDeadlineReminderMail($job));
            }

            $job->forceFill(['deadline_reminder_sent_at' => now()])->save();
        }

        $this->info("Sent reminders for {$jobs->count()} job(s).");

        return self::SUCCESS;
    }
}
