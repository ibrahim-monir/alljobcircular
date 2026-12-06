<?php

namespace App\Services;

use App\Models\Job;

class JobPublisher
{
    public function __construct(private JobAlertNotifier $jobAlertNotifier) {}

    public function notifyIfReady(Job $job): void
    {
        if (
            $job->status !== 'published'
            || ($job->scheduled_at && $job->scheduled_at->isFuture())
            || ($job->deadline_at && $job->deadline_at->isPast())
            || $job->publication_notice_sent_at
        ) {
            return;
        }

        $this->jobAlertNotifier->notifyForPublishedJob($job);
        $job->forceFill(['publication_notice_sent_at' => now()])->save();
    }
}
