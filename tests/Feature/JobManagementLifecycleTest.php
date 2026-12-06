<?php

namespace Tests\Feature;

use App\Mail\JobDeadlineReminderMail;
use App\Models\Application;
use App\Models\Company;
use App\Models\Job;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Tests\TestCase;

class JobManagementLifecycleTest extends TestCase
{
    use RefreshDatabase;

    public function test_scheduled_jobs_are_hidden_until_publication_and_expired_details_remain_archived(): void
    {
        $this->travelTo(now()->startOfDay()->addHours(8));
        $employer = $this->user('employer');
        $admin = $this->user('admin');
        $scheduled = $this->job($employer, [
            'title' => 'Scheduled public role',
            'scheduled_at' => now()->addHour(),
            'status' => 'pending',
        ]);
        $expired = $this->job($employer, [
            'title' => 'Archived support role',
            'deadline' => now()->subDay()->toDateString(),
        ]);

        $this->actingAs($admin)->post(route('admin.jobs.approve', $scheduled))->assertRedirect();
        $this->assertDatabaseHas('jobs', ['id' => $scheduled->id, 'status' => 'published', 'publication_notice_sent_at' => null]);
        Artisan::call('jobs:process-lifecycle');
        $this->assertDatabaseHas('jobs', ['id' => $scheduled->id, 'publication_notice_sent_at' => null]);
        $this->assertDatabaseHas('jobs', ['id' => $expired->id, 'status' => 'expired']);
        $this->get(route('jobs.show', $scheduled))->assertNotFound();

        $this->travel(2)->hours();
        Artisan::call('jobs:process-lifecycle');
        $this->assertNotNull($scheduled->fresh()->publication_notice_sent_at);
        $this->get(route('jobs.show', $scheduled))->assertOk();

        $this->get(route('jobs.show', $expired))
            ->assertOk()
            ->assertSee('archived for reference')
            ->assertSee(route('jobs.archive'), false)
            ->assertDontSee(route('jobs.apply', $expired), false);
        $this->get(route('jobs.archive'))->assertOk()->assertSee($expired->title);
        $this->get(route('sitemap'))->assertOk()->assertSee(route('jobs.show', $expired), false);
    }

    public function test_deadline_reminder_is_sent_to_the_employer_and_applicants_once(): void
    {
        Mail::fake();
        $employer = $this->user('employer');
        $candidate = $this->user('job_seeker');
        $job = $this->job($employer, ['deadline' => today()->addDays(3)->toDateString()]);
        Application::create(['job_id' => $job->id, 'job_seeker_id' => $candidate->id]);

        Artisan::call('jobs:send-deadline-reminders');
        Artisan::call('jobs:send-deadline-reminders');

        Mail::assertSent(JobDeadlineReminderMail::class, 2);
        $this->assertNotNull($job->fresh()->deadline_reminder_sent_at);
    }

    public function test_employer_can_renew_jobs_without_losing_their_url_or_applications(): void
    {
        $employer = $this->user('employer');
        $candidate = $this->user('job_seeker');
        $job = $this->job($employer, [
            'deadline' => now()->subDay()->toDateString(),
            'status' => 'expired',
        ]);
        $slug = $job->slug;
        Application::create(['job_id' => $job->id, 'job_seeker_id' => $candidate->id]);

        $this->actingAs($employer)->post(route('jobs.renew', $job))->assertRedirect();

        $job->refresh();
        $this->assertSame('pending', $job->status);
        $this->assertSame(today()->addDays(30)->toDateString(), $job->deadline->toDateString());
        $this->assertSame($slug, $job->slug);
        $this->assertDatabaseHas('applications', ['job_id' => $job->id, 'job_seeker_id' => $candidate->id]);
    }

    public function test_csv_import_creates_pending_jobs_and_flags_recent_duplicates(): void
    {
        $employer = $this->user('employer');
        $company = $this->company($employer);
        $this->job($employer, [
            'title' => 'Customer Support Officer',
            'company_id' => $company->id,
            'location' => 'Dhaka',
        ]);
        $csv = implode("\n", [
            'title,category,job_type,location,deadline,description',
            'Customer Support Officer,Government,Full-time,Dhaka,'.today()->addDays(20)->toDateString().',"A detailed role description for customer support work."',
        ]);

        $this->actingAs($employer)->post(route('jobs.import'), [
            'company_id' => $company->id,
            'file' => UploadedFile::fake()->createWithContent('jobs.csv', $csv),
        ])->assertRedirect(route('jobs.import.create'));

        $imported = Job::where('title', 'Customer Support Officer')->latest('id')->firstOrFail();
        $this->assertSame('pending', $imported->status);
        $this->assertTrue($imported->possible_duplicate);
        $this->assertNotNull($imported->duplicate_of_job_id);
    }

    public function test_employer_can_save_a_job_draft_without_submitting_for_approval(): void
    {
        $employer = $this->user('employer');
        $company = $this->company($employer);

        $this->actingAs($employer)->post(route('jobs.store'), [
            'company_id' => $company->id,
            'title' => 'Draft Support Officer',
            'category' => 'Government',
            'job_type' => 'Full-time',
            'location' => 'Dhaka',
            'deadline' => today()->addDays(20)->toDateString(),
            'description' => str_repeat('A detailed description for the draft position. ', 2),
            'submission_status' => 'draft',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('jobs', [
            'title' => 'Draft Support Officer',
            'employer_id' => $employer->id,
            'status' => 'draft',
        ]);
    }

    public function test_only_admins_can_set_featured_urgent_and_verified_job_flags(): void
    {
        $employer = $this->user('employer');
        $admin = $this->user('admin');
        $company = $this->company($employer);
        $adminJob = $this->job($employer, ['company_id' => $company->id]);
        $employerJob = $this->job($employer, ['company_id' => $company->id]);
        $fields = [
            'company_id' => $company->id,
            'title' => $adminJob->title,
            'category' => 'Government',
            'job_type' => 'Full-time',
            'location' => 'Dhaka',
            'deadline' => today()->addDays(10)->toDateString(),
            'description' => str_repeat('A detailed description for the position. ', 2),
            'scheduled_at' => '',
            'status' => 'published',
            'featured' => '1',
            'urgent' => '1',
            'verified' => '1',
        ];

        $this->actingAs($admin)->put(route('jobs.update', $adminJob), $fields)->assertSessionHasNoErrors();
        $this->assertDatabaseHas('jobs', ['id' => $adminJob->id, 'featured' => true, 'urgent' => true, 'verified' => true]);

        $fields['title'] = $employerJob->title;
        $fields['submission_status'] = 'pending';
        unset($fields['status']);
        $this->actingAs($employer)->put(route('jobs.update', $employerJob), $fields)->assertSessionHasNoErrors();
        $this->assertDatabaseHas('jobs', ['id' => $employerJob->id, 'featured' => false, 'urgent' => false, 'verified' => false]);
    }

    public function test_csv_template_and_job_badges_are_available(): void
    {
        $admin = $this->user('admin');
        $job = $this->job($admin, [
            'featured' => true,
            'urgent' => true,
            'verified' => true,
            'deadline' => today()->addDays(2)->toDateString(),
        ]);

        $template = $this->actingAs($admin)->get(route('jobs.import.template'))->assertOk();
        $this->assertStringContainsString('attachment', $template->headers->get('content-disposition'));
        $this->get(route('jobs.show', $job))
            ->assertOk()
            ->assertSee('Featured')
            ->assertSee('Urgent Hiring')
            ->assertSee('Verified Job')
            ->assertSee('Expiring Soon');
    }

    private function user(string $role): User
    {
        $user = User::create([
            'name' => ucfirst($role).' '.Str::random(5),
            'email' => Str::uuid().'@example.test',
            'password' => 'Password123!',
            'role' => $role,
        ]);
        $user->forceFill(['email_verified_at' => now()])->save();

        return $user;
    }

    private function company(User $owner): Company
    {
        $company = Company::create([
            'name' => 'Management Test Company',
            'type' => 'private',
            'phone' => '01712345678',
            'user_id' => $owner->id,
            'created_by' => $owner->id,
        ]);
        $company->forceFill(['phone_verified_at' => now()])->save();

        return $company;
    }

    private function job(User $employer, array $attributes = []): Job
    {
        $company = $attributes['company_id'] ?? $this->company($employer)->id;
        $title = $attributes['title'] ?? 'Management Test Role '.Str::random(5);

        return Job::create(array_merge([
            'employer_id' => $employer->id,
            'company_id' => $company,
            'company_name' => 'Management Test Company',
            'title' => $title,
            'slug' => Str::slug($title).'-'.Str::lower(Str::random(6)),
            'category' => 'Government',
            'job_type' => 'Full-time',
            'location' => 'Dhaka',
            'description' => str_repeat('A detailed job description for the role. ', 2),
            'deadline' => today()->addDays(10)->toDateString(),
            'status' => 'published',
        ], $attributes));
    }
}
