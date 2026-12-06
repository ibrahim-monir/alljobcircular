<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Company;
use App\Models\Job;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminBulkJobActionTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_job_list_exposes_bulk_selection_controls(): void
    {
        $admin = $this->user('admin');
        $employer = $this->user('employer');
        $company = Company::create([
            'name' => 'Logo Test Company',
            'type' => 'private',
            'user_id' => $employer->id,
            'created_by' => $employer->id,
        ]);
        $company->forceFill(['logo_path' => 'company-logos/logo.png'])->save();
        $job = $this->job('pending', $employer);
        $job->update(['company_id' => $company->id]);

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('/admin/jobs/bulk-action')
            ->assertSee('select-all-jobs')
            ->assertSee('name="job_ids[]"', false)
            ->assertSee('Choose bulk action')
            ->assertSee('/company-logos/'.$company->id);
    }

    public function test_manage_jobs_menu_opens_a_dedicated_admin_page(): void
    {
        $admin = $this->user('admin');
        $job = $this->job('pending');

        $response = $this->actingAs($admin)
            ->get(route('admin.jobs.index'))
            ->assertOk()
            ->assertSee($job->title)
            ->assertSee('/admin/jobs')
            ->assertSee('data-nav-group-toggle', false)
            ->assertSee('data-nav-submenu', false)
            ->assertSee('aria-current="page"', false)
            ->assertDontSee('/dashboard#jobs');

        $html = $response->getContent();
        $dashboardLink = strpos($html, 'href="'.route('dashboard').'"');
        $firstSubmenuGroup = strpos($html, 'data-nav-group');
        $systemGroup = strpos($html, '<span class="flex-1">System</span>');
        $analyticsLink = strpos($html, 'href="'.route('admin.analytics.index').'"');
        $auditLogsLink = strpos($html, 'href="'.route('admin.audit-logs.index').'"');

        $this->assertNotFalse($dashboardLink);
        $this->assertNotFalse($firstSubmenuGroup);
        $this->assertNotFalse($systemGroup);
        $this->assertNotFalse($analyticsLink);
        $this->assertNotFalse($auditLogsLink);
        $this->assertLessThan($firstSubmenuGroup, $dashboardLink);
        $this->assertLessThan($analyticsLink, $systemGroup);
        $this->assertLessThan($auditLogsLink, $analyticsLink);
    }

    public function test_job_lists_can_be_filtered_by_keyword_and_status(): void
    {
        $admin = $this->user('admin');
        $matchingJob = $this->job('pending');
        $matchingJob->update(['title' => 'Filter Match Developer', 'company_name' => 'Filter Company']);
        $otherJob = $this->job('published');
        $otherJob->update(['title' => 'Different Published Role']);

        foreach ([route('admin.jobs.index'), route('dashboard')] as $listUrl) {
            $this->actingAs($admin)
                ->get($listUrl.'?'.http_build_query(['q' => 'Filter Match', 'status' => 'pending']))
                ->assertOk()
                ->assertSee('Filter Match Developer')
                ->assertDontSee('Different Published Role')
                ->assertSee('value="pending" selected', false);
        }
    }

    public function test_admin_job_lists_can_filter_featured_and_possible_duplicates(): void
    {
        $admin = $this->user('admin');
        $featured = $this->job('published', null, ['featured' => true]);
        $duplicate = $this->job('published', null, ['possible_duplicate' => true]);
        $ordinary = $this->job('published');

        foreach ([route('admin.jobs.index'), route('dashboard')] as $listUrl) {
            $this->actingAs($admin)
                ->get($listUrl.'?featured=1')
                ->assertOk()
                ->assertSee($featured->title)
                ->assertDontSee($duplicate->title)
                ->assertDontSee($ordinary->title);

            $this->get($listUrl.'?possible_duplicate=1')
                ->assertOk()
                ->assertSee($duplicate->title)
                ->assertDontSee($featured->title)
                ->assertDontSee($ordinary->title);
        }
    }

    public function test_admin_dashboard_shows_employer_and_active_job_counters(): void
    {
        $admin = $this->user('admin');
        $employer = $this->user('employer');
        $this->user('job_seeker');
        $this->job('published', $employer);
        $this->job('expired', $employer);
        $this->job('pending', $employer);

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee(__('Total Employers'))
            ->assertSee(__('Active Jobs'))
            ->assertSee(__('Admin shortcuts'))
            ->assertSee(route('admin.users.index', ['role' => 'employer']))
            ->assertViewHas('stats', fn ($stats) => $stats['employers'] === 1
                && $stats['published'] === 1
                && $stats['pending'] === 1
                && $stats['expired'] === 1);
    }

    public function test_admin_can_bulk_approve_and_reject_jobs(): void
    {
        $admin = $this->user('admin');
        $first = $this->job('pending');
        $second = $this->job('rejected');

        $this->actingAs($admin)
            ->post(route('admin.jobs.bulk-action'), [
                'job_ids' => [$first->id, $second->id],
                'action' => 'approve',
            ])
            ->assertRedirect()
            ->assertSessionHas('success', 'Bulk action completed: 2 jobs approved.');

        $this->assertDatabaseHas('jobs', ['id' => $first->id, 'status' => 'published']);
        $this->assertDatabaseHas('jobs', ['id' => $second->id, 'status' => 'published']);

        $this->actingAs($admin)
            ->post(route('admin.jobs.bulk-action'), [
                'job_ids' => [$first->id, $second->id],
                'action' => 'reject',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('jobs', ['id' => $first->id, 'status' => 'rejected']);
        $this->assertDatabaseHas('jobs', ['id' => $second->id, 'status' => 'rejected']);
    }

    public function test_admin_can_bulk_edit_feature_urgent_and_verification_flags(): void
    {
        $admin = $this->user('admin');
        $first = $this->job('pending');
        $second = $this->job('published');

        foreach ([
            ['action' => 'feature', 'column' => 'featured', 'value' => true],
            ['action' => 'urgent', 'column' => 'urgent', 'value' => true],
            ['action' => 'verify', 'column' => 'verified', 'value' => true],
        ] as $update) {
            $this->actingAs($admin)
                ->post(route('admin.jobs.bulk-action'), [
                    'job_ids' => [$first->id, $second->id],
                    'action' => $update['action'],
                ])
                ->assertRedirect();

            $this->assertDatabaseHas('jobs', ['id' => $first->id, $update['column'] => $update['value']]);
            $this->assertDatabaseHas('jobs', ['id' => $second->id, $update['column'] => $update['value']]);
        }
    }

    public function test_admin_can_bulk_delete_jobs_applications_and_circular_files(): void
    {
        Storage::fake('local');
        $admin = $this->user('admin');
        $employer = $this->user('employer');
        $candidate = $this->user('job_seeker');
        $file = 'circulars/bulk-delete.pdf';
        Storage::disk('local')->put($file, 'pdf content');

        $first = $this->job('pending', $employer, ['circular_file_path' => $file]);
        $second = $this->job('published', $employer);
        Application::create(['job_id' => $first->id, 'job_seeker_id' => $candidate->id]);

        $this->actingAs($admin)
            ->post(route('admin.jobs.bulk-action'), [
                'job_ids' => [$first->id, $second->id],
                'action' => 'delete',
            ])
            ->assertRedirect()
            ->assertSessionHas('success', 'Bulk action completed: 2 jobs deleted.');

        $this->assertDatabaseMissing('jobs', ['id' => $first->id]);
        $this->assertDatabaseMissing('jobs', ['id' => $second->id]);
        $this->assertDatabaseMissing('applications', ['job_id' => $first->id]);
        Storage::disk('local')->assertMissing($file);
    }

    public function test_bulk_job_actions_are_admin_only_and_require_valid_selection(): void
    {
        $employer = $this->user('employer');
        $job = $this->job('pending', $employer);

        $this->actingAs($employer)
            ->post(route('admin.jobs.bulk-action'), [
                'job_ids' => [$job->id],
                'action' => 'approve',
            ])
            ->assertForbidden();

        $this->actingAs($this->user('admin'))
            ->post(route('admin.jobs.bulk-action'), ['action' => 'approve'])
            ->assertSessionHasErrors('job_ids');

        $this->assertDatabaseHas('jobs', ['id' => $job->id, 'status' => 'pending']);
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

    private function job(string $status, ?User $employer = null, array $attributes = []): Job
    {
        $employer ??= $this->user('employer');
        $title = 'Bulk Job '.Str::random(5);

        return Job::create(array_merge([
            'employer_id' => $employer->id,
            'company_name' => 'Bulk Test Company',
            'title' => $title,
            'slug' => Str::slug($title).'-'.Str::lower(Str::random(6)),
            'category' => 'Technology',
            'job_type' => 'Full-time',
            'location' => 'Dhaka',
            'description' => 'A role used to verify bulk job management behavior.',
            'deadline' => now()->addWeek()->toDateString(),
            'status' => $status,
        ], $attributes));
    }
}
