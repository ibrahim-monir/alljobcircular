<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Job;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class GovernmentCircularTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_add_government_organization_without_phone_and_it_is_verified(): void
    {
        $admin = $this->user('admin');

        $this->actingAs($admin)->post(route('my-companies.store'), [
            'type' => 'government',
            'name' => 'Deputy Commissioner Office, Feni',
            'phone' => '',
            'website' => 'https://www.feni.gov.bd',
        ])->assertRedirect(route('my-companies.index'));

        $company = Company::firstOrFail();
        $this->assertTrue($company->isGovernment());
        $this->assertNull($company->phone);
        $this->assertTrue($company->isVerified());
    }

    public function test_employer_cannot_create_government_organization(): void
    {
        $employer = $this->user('employer');

        $this->actingAs($employer)->post(route('my-companies.store'), [
            'type' => 'government',
            'name' => 'Fake Ministry',
            'phone' => '',
        ])->assertSessionHasErrors('phone');

        $this->actingAs($employer)->post(route('my-companies.store'), [
            'type' => 'government',
            'name' => 'Fake Ministry',
            'phone' => '01712345678',
        ]);

        $company = Company::firstOrFail();
        $this->assertSame('private', $company->type);
        $this->assertFalse($company->isVerified());
    }

    public function test_admin_can_post_multi_post_circular_and_it_renders(): void
    {
        Storage::fake('local');
        $admin = $this->user('admin');
        $company = Company::create(['name' => 'DC Office Feni', 'type' => 'government', 'created_by' => $admin->id]);
        $company->forceFill(['phone_verified_at' => now()])->save();

        $this->actingAs($admin)->post(route('jobs.store'), [
            'company_id' => $company->id,
            'title' => 'DC Office Feni Recruitment Circular 2026',
            'category' => 'Government',
            'job_type' => 'Full-time',
            'location' => 'Chattogram',
            'deadline' => now()->addDays(40)->toDateString(),
            'deadline_time' => '23:45',
            'application_start_at' => now()->addDays(3)->format('Y-m-d\TH:i'),
            'description' => str_repeat('Applications are invited for the following posts. ', 2),
            'circular_no' => '31.20.3000.021.11.010.26-1083',
            'apply_url' => 'https://dcfeni.teletalk.com.bd',
            'source_url' => 'https://www.feni.gov.bd',
            'age_limit' => '18-32 years',
            'application_fee' => 'Tk 112',
            'circular_file' => UploadedFile::fake()->image('circular.jpg'),
            'posts' => [
                ['title' => 'Office Support Staff', 'vacancies' => 10, 'salary' => 'Grade-20', 'qualification' => 'SSC'],
                ['title' => '', 'vacancies' => '', 'salary' => '', 'qualification' => ''],
                ['title' => 'Security Guard', 'vacancies' => 2, 'salary' => 'Grade-20', 'qualification' => ''],
            ],
        ])->assertSessionHasNoErrors()->assertRedirect(route('dashboard'));

        $job = Job::firstOrFail();
        $this->assertSame('published', $job->status);
        $this->assertCount(2, $job->posts);
        $this->assertSame(12, (int) $job->vacancies);
        $this->assertTrue($job->is_circular);
        Storage::disk('local')->assertExists($job->circular_file_path);

        $this->get(route('jobs.show', $job))
            ->assertOk()
            ->assertSee('Office Support Staff')
            ->assertSee('Security Guard')
            ->assertSee('31.20.3000.021.11.010.26-1083')
            ->assertSee('https://dcfeni.teletalk.com.bd', false)
            ->assertSee('11:45 PM')
            ->assertSee(route('jobs.circular', $job), false)
            ->assertDontSee(route('jobs.apply', $job), false);

        $this->get(route('jobs.circular', $job))->assertOk();
        $this->actingAs($admin)->get(route('jobs.edit', $job))
            ->assertOk()->assertSee('Office Support Staff')->assertSee('posts[1][title]', false);
        $this->actingAs($admin)->get(route('jobs.create'))->assertOk()->assertSee('DC Office Feni');
        $this->actingAs($admin)->get(route('my-companies.create'))->assertOk()->assertSee('name="type"', false);
        $this->actingAs($admin)->get(route('my-companies.index'))->assertOk()->assertSee('DC Office Feni');
        $this->get(route('jobs.index', ['q' => 'Security Guard']))->assertOk()->assertSee($job->title);
    }

    public function test_pdf_circular_is_embedded_and_downloadable(): void
    {
        Storage::fake('local');
        $admin = $this->user('admin');
        $company = Company::create(['name' => 'Ministry', 'type' => 'government', 'created_by' => $admin->id]);
        $company->forceFill(['phone_verified_at' => now()])->save();

        $this->actingAs($admin)->post(route('jobs.store'), [
            'company_id' => $company->id,
            'title' => 'জেলা প্রশাসকের কার্যালয় নিয়োগ',
            'category' => 'Government',
            'job_type' => 'Full-time',
            'location' => 'Dhaka',
            'deadline' => now()->addDays(5)->toDateString(),
            'description' => str_repeat('Some description text here. ', 2),
            'circular_file' => UploadedFile::fake()->create('circular.pdf', 300, 'application/pdf'),
        ])->assertSessionHasNoErrors();

        $job = Job::firstOrFail();
        $this->get(route('jobs.show', $job))
            ->assertOk()
            ->assertSee('<iframe src="'.route('jobs.circular', $job), false);

        $preview = $this->get(route('jobs.circular', $job))->assertOk();
        $preview->assertHeader('content-type', 'application/pdf');
        $preview->assertHeader('x-content-type-options', 'nosniff');
        $this->assertStringContainsString('inline', $preview->headers->get('content-disposition'));
        $download = $this->get(route('jobs.circular', ['job' => $job, 'download' => 1]))->assertOk();
        $this->assertStringContainsString('attachment', $download->headers->get('content-disposition'));
        $this->assertStringContainsString('-circular.pdf', $download->headers->get('content-disposition'));
    }

    public function test_application_start_after_deadline_is_rejected(): void
    {
        $admin = $this->user('admin');
        $company = Company::create(['name' => 'Ministry', 'type' => 'government', 'created_by' => $admin->id]);
        $company->forceFill(['phone_verified_at' => now()])->save();

        $this->actingAs($admin)->post(route('jobs.store'), [
            'company_id' => $company->id,
            'title' => 'Bad dates',
            'category' => 'Government',
            'job_type' => 'Full-time',
            'location' => 'Dhaka',
            'deadline' => now()->addDays(5)->toDateString(),
            'application_start_at' => now()->addDays(9)->format('Y-m-d\TH:i'),
            'description' => str_repeat('Some description text here. ', 2),
        ])->assertSessionHasErrors('application_start_at');

        $this->assertSame(0, Job::count());
    }

    public function test_live_circular_page_has_valid_job_posting_schema(): void
    {
        $admin = $this->user('admin');
        $company = Company::create(['name' => 'DC Office Feni', 'type' => 'government', 'created_by' => $admin->id]);
        $job = Job::create([
            'employer_id' => $admin->id, 'company_id' => $company->id, 'company_name' => 'DC Office Feni',
            'title' => 'Office Support Staff Recruitment', 'slug' => 'oss-'.Str::random(5), 'category' => 'Government',
            'job_type' => 'Full-time', 'location' => 'Feni', 'vacancies' => 12, 'description' => 'Apply now.',
            'deadline' => now()->addDays(10)->toDateString(), 'deadline_time' => '23:45', 'status' => 'published',
            'circular_no' => 'ADV-1083', 'posts' => [['title' => 'Office Support Staff', 'vacancies' => 10, 'salary' => 'Grade-20']],
        ]);

        $html = $this->get(route('jobs.show', $job))->assertOk()->getContent();
        preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $html, $m);
        $posting = collect($m[1])->map(fn ($j) => json_decode($j, true))->firstWhere('@type', 'JobPosting');

        $this->assertNotNull($posting);
        $this->assertSame('FULL_TIME', $posting['employmentType']);
        $this->assertSame(12, $posting['totalJobOpenings']);
        $this->assertSame('ADV-1083', $posting['identifier']['value']);
        $this->assertStringContainsString('23:45:00+06:00', $posting['validThrough']);
        $this->assertStringContainsString('Office Support Staff', $posting['description']);
        $this->assertStringContainsString('og:type" content="article"', $html);

        // Closing time already passed today: page still opens, but Google must not get an expired posting.
        $job->update(['deadline' => now()->toDateString(), 'deadline_time' => now()->subMinute()->format('H:i')]);
        $this->get(route('jobs.show', $job))->assertOk()->assertDontSee('"JobPosting"', false);
    }

    private function user(string $role): User
    {
        $user = User::create([
            'name' => ucfirst($role),
            'email' => Str::uuid().'@example.test',
            'password' => 'Password123!',
            'role' => $role,
        ]);
        $user->forceFill(['email_verified_at' => now()])->save();

        return $user;
    }
}
