<?php

namespace App\Services;

use App\Mail\JobAlertMail;
use App\Models\Job;
use App\Models\JobAlert;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

class JobAlertNotifier
{
    public function notifyForPublishedJob(Job $job): void
    {
        if (
            $job->status !== 'published'
            || ($job->scheduled_at && $job->scheduled_at->isFuture())
            || ! $job->deadline
            || $job->deadline_at?->isPast()
        ) {
            return;
        }

        $alerts = JobAlert::query()
            ->whereHas('user', fn ($query) => $query
                ->where('role', 'job_seeker')
                ->where('is_active', true)
                ->whereNotNull('email_verified_at'))
            ->with('user')
            ->get()
            ->filter(fn (JobAlert $alert) => $this->matches($alert, $job));

        $alerts->groupBy('user_id')->each(function ($userAlerts) use ($job) {
            $user = $userAlerts->first()?->user;
            if (! $user) {
                return;
            }

            $unsubscribeLinks = $userAlerts->map(fn (JobAlert $alert) => [
                'label' => collect([$alert->keywords, $alert->category, $alert->location])->filter()->implode(' · '),
                'url' => URL::temporarySignedRoute(
                    'job-alerts.unsubscribe',
                    now()->addMonths(6),
                    ['jobAlert' => $alert->id],
                ),
            ])->all();

            Mail::to($user->email)->send(new JobAlertMail($job, $unsubscribeLinks));
        });
    }

    private function matches(JobAlert $alert, Job $job): bool
    {
        if ($alert->category && Str::lower($alert->category) !== Str::lower($job->category)) {
            return false;
        }

        if ($alert->location && ! Str::contains($job->location_label, $alert->location, true)) {
            return false;
        }

        if ($alert->keywords) {
            $searchable = [
                $job->title,
                $job->company_name,
                $job->subcategory,
                $job->district,
                $job->upazila,
                strip_tags($job->description),
                strip_tags((string) $job->requirements),
                $job->circular_no,
                json_encode($job->posts ?? [], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
            ];

            return collect($searchable)
                ->filter()
                ->contains(fn ($value) => Str::contains((string) $value, $alert->keywords, true));
        }

        return true;
    }
}
