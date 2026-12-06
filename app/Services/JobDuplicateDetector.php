<?php

namespace App\Services;

use App\Models\Job;
use Illuminate\Support\Str;

class JobDuplicateDetector
{
    public function find(int $employerId, string $title, string $locationLabel, ?int $exceptJobId = null): ?Job
    {
        $normalizedTitle = Str::slug($title);
        $normalizedLocation = Str::lower(Str::squish($locationLabel));

        return Job::query()
            ->where('employer_id', $employerId)
            ->where('created_at', '>=', now()->subDays(30))
            ->when($exceptJobId, fn ($query) => $query->whereKeyNot($exceptJobId))
            ->latest()
            ->get()
            ->first(fn (Job $job) => Str::slug($job->title) === $normalizedTitle
                && Str::lower(Str::squish($job->location_label)) === $normalizedLocation);
    }
}
