<?php

namespace App\Console\Commands;

use App\Models\Job;
use App\Services\JobPublisher;
use Illuminate\Console\Command;

class ProcessJobLifecycle extends Command
{
    protected $signature = 'jobs:process-lifecycle';

    protected $description = 'Publish scheduled jobs and archive jobs after their application deadlines.';

    public function handle(JobPublisher $publisher): int
    {
        $now = now();
        $expired = Job::query()
            ->where('status', 'published')
            ->where(function ($query) use ($now) {
                $query->whereDate('deadline', '<', $now->toDateString())
                    ->orWhere(function ($query) use ($now) {
                        $query->whereDate('deadline', $now->toDateString())
                            ->whereNotNull('deadline_time')
                            ->whereTime('deadline_time', '<=', $now->format('H:i:s'));
                    });
            })
            ->update(['status' => 'expired', 'updated_at' => $now]);

        $scheduled = Job::query()
            ->where('status', 'published')
            ->whereNotNull('scheduled_at')
            ->where('scheduled_at', '<=', $now)
            ->whereNull('publication_notice_sent_at')
            ->whereDate('deadline', '>=', $now->toDateString())
            ->get();

        foreach ($scheduled as $job) {
            $publisher->notifyIfReady($job);
        }

        $this->info("Archived {$expired} expired job(s); processed {$scheduled->count()} scheduled job(s).");

        return self::SUCCESS;
    }
}
