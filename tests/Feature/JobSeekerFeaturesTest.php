<?php

namespace Tests\Feature;

use App\Mail\JobAlertMail;
use App\Models\Company;
use App\Models\Job;
use App\Models\JobReport;
use App\Models\JobView;
use App\Models\User;
use App\Services\JobAlertNotifier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Tests\TestCase;

class JobSeekerFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_profile_completion_recommendations_and_recently_viewed_jobs(): void
    {
        $candidate = $this->user('job_seeker', [
            'phone' => '01712345678',
            'headline' => 'Laravel developer',
            'location' => 'Dhaka',
            'education' => 'Computer Science',
            'work_experience' => 'Backend engineer',
            'skills' => 'Laravel, MySQL',
        ]);
        $employer = $this->user('employer');
        $company = $this->company($employer);
        $matchingJob = $this->job($employer, $company, [
            'title' => 'Laravel Backend Engineer',
            'description' => 'Build Laravel APIs with MySQL for our Dhaka office.',
        ]);

        $this->actingAs($candidate)
            ->get(route('jobs.show', $matchingJob))
            ->assertOk();
        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('70%')
            ->assertSee(__('Recommended Jobs'))
            ->assertSee(__('Recently Viewed Jobs'))
            ->assertSee($matchingJob->title);

        $this->assertDatabaseHas('job_views', ['user_id' => $candidate->id, 'job_id' => $matchingJob->id]);
    }

    public function test_candidates_can_report_a_job_and_admins_can_review_the_report(): void
    {
        $candidate = $this->user('job_seeker');
        $admin = $this->user('admin');
        $company = $this->company($admin);
        $job = $this->job($admin, $company);

        $this->actingAs($candidate)
            ->get(route('jobs.show', $job))
            ->assertOk()
            ->assertSee(__('Report a suspicious job'));
        $this->post(route('jobs.report', $job), [
            'reason' => 'scam',
            'details' => 'The listing asks applicants to pay a recruitment fee.',
        ])->assertSessionHas('success', 'Thank you. Your report has been sent to the review team.');

        $report = JobReport::where('job_id', $job->id)->firstOrFail();
        $this->assertSame('pending', $report->status);
        $this->post(route('jobs.report', $job), ['reason' => 'fake'])
            ->assertSessionHas('success', 'You have already reported this job.');
        $this->assertSame(1, JobReport::where('job_id', $job->id)->count());

        $this->actingAs($admin)
            ->get(route('admin.job-reports.index'))
            ->assertOk()
            ->assertSee($job->title)
            ->assertSee($candidate->email);
        $this->patch(route('admin.job-reports.update', $report), ['status' => 'reviewed'])
            ->assertSessionHas('success', 'Job report updated.');
        $this->assertDatabaseHas('job_reports', ['id' => $report->id, 'status' => 'reviewed']);
    }

    public function test_job_alert_emails_include_a_signed_unsubscribe_link(): void
    {
        Mail::fake();
        $candidate = $this->user('job_seeker');
        $employer = $this->user('employer');
        $company = $this->company($employer);
        $alert = $candidate->jobAlerts()->create([
            'keywords' => 'Laravel',
            'category' => 'IT',
            'location' => 'Dhaka',
            'criteria_hash' => hash('sha256', 'candidate-laravel-alert'),
        ]);
        $job = $this->job($employer, $company, [
            'title' => 'Laravel Engineer',
            'category' => 'IT',
            'location' => 'Dhaka',
        ]);
        $job->update(['status' => 'published']);

        app(JobAlertNotifier::class)->notifyForPublishedJob($job->fresh());

        Mail::assertSent(JobAlertMail::class, function (JobAlertMail $mail) use ($candidate, $alert) {
            return $mail->hasTo($candidate->email)
                && count($mail->unsubscribeLinks) === 1
                && str_contains($mail->unsubscribeLinks[0]['url'], (string) $alert->id);
        });
        $unsubscribeUrl = Mail::sent(JobAlertMail::class)->first()->unsubscribeLinks[0]['url'];
        $this->get($unsubscribeUrl)->assertOk()->assertSee(__('Unsubscribe from this job alert?'));
        $this->post($unsubscribeUrl)->assertRedirect(route('job-alerts.unsubscribed'));
        $this->assertDatabaseMissing('job_alerts', ['id' => $alert->id]);
    }

    public function test_job_views_are_private_to_the_candidate_and_duplicate_views_update_the_timestamp(): void
    {
        $candidate = $this->user('job_seeker');
        $otherCandidate = $this->user('job_seeker');
        $employer = $this->user('employer');
        $job = $this->job($employer, $this->company($employer));

        $this->actingAs($candidate)->get(route('jobs.show', $job))->assertOk();
        $firstViewedAt = JobView::where('user_id', $candidate->id)->where('job_id', $job->id)->value('viewed_at');
        $this->travel(2)->seconds();
        $this->get(route('jobs.show', $job))->assertOk();

        $this->assertSame(1, JobView::where('user_id', $candidate->id)->where('job_id', $job->id)->count());
        $this->assertNotSame($firstViewedAt, JobView::where('user_id', $candidate->id)->where('job_id', $job->id)->value('viewed_at'));
        $this->assertDatabaseMissing('job_views', ['user_id' => $otherCandidate->id, 'job_id' => $job->id]);
    }

    private function user(string $role, array $attributes = []): User
    {
        $user = User::create(array_merge([
            'name' => ucfirst($role).' '.Str::random(6),
            'email' => Str::uuid().'@example.test',
            'password' => 'Password123!',
            'role' => $role,
        ], $attributes));
        $user->forceFill(['email_verified_at' => now()])->save();

        return $user;
    }

    private function company(User $owner): Company
    {
        $company = Company::create([
            'name' => 'Job Seeker Feature Company',
            'type' => 'private',
            'phone' => '01712345678',
            'user_id' => $owner->id,
            'created_by' => $owner->id,
        ]);
        $company->forceFill(['phone_verified_at' => now()])->save();

        return $company;
    }

    private function job(User $employer, Company $company, array $attributes = []): Job
    {
        $title = $attributes['title'] ?? 'Job Seeker Feature Role '.Str::random(5);

        return Job::create(array_merge([
            'employer_id' => $employer->id,
            'company_id' => $company->id,
            'company_name' => $company->name,
            'title' => $title,
            'slug' => Str::slug($title).'-'.Str::lower(Str::random(6)),
            'category' => 'IT',
            'job_type' => 'Full-time',
            'location' => 'Dhaka',
            'description' => 'A detailed role description for the position.',
            'deadline' => today()->addDays(20)->toDateString(),
            'status' => 'published',
        ], $attributes));
    }
}
