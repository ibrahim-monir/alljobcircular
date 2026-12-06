<?php

namespace Tests\Feature;

use App\Mail\JobAlertMail;
use App\Models\Company;
use App\Models\Job;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Tests\TestCase;

class JobAlertTest extends TestCase
{
    use RefreshDatabase;

    public function test_candidates_can_save_deduplicate_and_remove_search_alerts(): void
    {
        $candidate = $this->user('job_seeker');
        $otherCandidate = $this->user('job_seeker');
        $search = ['keywords' => 'Laravel', 'category' => 'IT', 'location' => 'Dhaka'];

        $this->actingAs($candidate)
            ->get(route('jobs.index', ['q' => 'Laravel', 'category' => 'IT', 'location' => 'Dhaka']))
            ->assertOk()
            ->assertSee('Save search &amp; create alert', false);

        $this->from(route('jobs.index', $search))
            ->post(route('job-alerts.store'), $search)
            ->assertRedirect(route('jobs.index', $search))
            ->assertSessionHas('success', 'Job alert saved.');
        $alert = $candidate->jobAlerts()->firstOrFail();

        $this->post(route('job-alerts.store'), [
            'keywords' => 'laravel',
            'category' => 'it',
            'location' => 'dhaka',
        ])->assertSessionHas('success', 'This search is already saved as an alert.');
        $this->assertSame(1, $candidate->jobAlerts()->count());

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Laravel · IT · Dhaka')
            ->assertSee(route('job-alerts.destroy', $alert), false);

        $this->actingAs($otherCandidate)
            ->delete(route('job-alerts.destroy', $alert))
            ->assertNotFound();

        $this->actingAs($candidate)
            ->delete(route('job-alerts.destroy', $alert))
            ->assertSessionHas('success', 'Job alert deleted.');
        $this->assertDatabaseMissing('job_alerts', ['id' => $alert->id]);
    }

    public function test_publishing_jobs_emails_matching_alert_users_once(): void
    {
        Mail::fake();
        $admin = $this->user('admin');
        $matchingCandidate = $this->user('job_seeker');
        $wrongLocationCandidate = $this->user('job_seeker');
        $wrongCategoryCandidate = $this->user('job_seeker');

        $this->alert($matchingCandidate, [
            'keywords' => 'Laravel',
            'category' => 'IT',
            'location' => 'Savar',
        ]);
        $this->alert($matchingCandidate, ['keywords' => 'Engineer']);
        $this->alert($wrongLocationCandidate, ['category' => 'IT', 'location' => 'Chattogram']);
        $this->alert($wrongCategoryCandidate, ['category' => 'Finance']);
        $job = $this->job($admin);

        $this->actingAs($admin)
            ->post(route('admin.jobs.approve', $job))
            ->assertSessionHasNoErrors();
        $this->post(route('admin.jobs.approve', $job))->assertSessionHasNoErrors();

        Mail::assertSent(JobAlertMail::class, 1);
        Mail::assertSent(JobAlertMail::class, fn (JobAlertMail $mail) => $mail->hasTo($matchingCandidate->email)
            && $mail->job->is($job));
        Mail::assertNotSent(JobAlertMail::class, fn (JobAlertMail $mail) => $mail->hasTo($wrongLocationCandidate->email));
        Mail::assertNotSent(JobAlertMail::class, fn (JobAlertMail $mail) => $mail->hasTo($wrongCategoryCandidate->email));

        $bulkJob = $this->job($admin, 'Senior Laravel Engineer');
        $this->post(route('admin.jobs.bulk-action'), [
            'job_ids' => [$bulkJob->id],
            'action' => 'approve',
        ])->assertSessionHasNoErrors();
        Mail::assertSent(JobAlertMail::class, 2);
    }

    private function alert(User $user, array $criteria): void
    {
        $user->jobAlerts()->create(array_merge(
            ['keywords' => null, 'category' => null, 'location' => null],
            $criteria,
            ['criteria_hash' => hash('sha256', json_encode($criteria))]
        ));
    }

    private function job(User $admin, string $title = 'Laravel Engineer'): Job
    {
        $company = Company::create([
            'name' => 'Alert Test Company',
            'type' => 'private',
            'user_id' => $admin->id,
            'created_by' => $admin->id,
        ]);

        return Job::create([
            'employer_id' => $admin->id,
            'company_id' => $company->id,
            'company_name' => $company->name,
            'title' => $title,
            'slug' => Str::slug($title).'-'.Str::lower(Str::random(6)),
            'category' => 'IT',
            'job_type' => 'Full-time',
            'location' => 'Dhaka',
            'district' => 'Dhaka',
            'upazila' => 'Savar',
            'description' => 'Build Laravel applications for our growing engineering team.',
            'deadline' => now()->addDays(10)->toDateString(),
            'status' => 'pending',
        ]);
    }

    private function user(string $role): User
    {
        $user = User::create([
            'name' => ucfirst($role).' '.Str::random(4),
            'email' => Str::uuid().'@example.test',
            'password' => 'Password123!',
            'role' => $role,
        ]);
        $user->forceFill(['email_verified_at' => now()])->save();

        return $user;
    }
}
