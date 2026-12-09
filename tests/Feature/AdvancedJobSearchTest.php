<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Job;
use App\Models\JobSearchHistory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdvancedJobSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_advanced_filters_are_collapsed_by_default_on_jobs_and_archive_pages(): void
    {
        foreach ([route('jobs.index'), route('jobs.archive')] as $url) {
            $response = $this->get($url)->assertOk()->assertSee('<details', false);
            $this->assertDoesNotMatchRegularExpression('/<details\b[^>]*\bopen(?:\s|=|>)/i', $response->getContent());
        }

        $this->get(route('jobs.index'))
            ->assertOk()
            ->assertSee('id="job-filters"', false)
            ->assertSee('form="job-filters"', false);
    }

    public function test_featured_archive_card_does_not_repeat_the_featured_badge_under_the_title(): void
    {
        $employer = $this->user('employer');
        $company = $this->company($employer, 'Featured archive company', 'private');
        $this->job($employer, $company, ['featured' => true]);

        $this->get(route('jobs.index'))
            ->assertOk()
            ->assertSee('title="Featured">★ Featured', false)
            ->assertDontSee('px-2.5 py-1 text-xs font-semibold text-amber-800', false)
            ->assertDontSee('<div class="mt-2"><div class="flex flex-wrap gap-2"></div></div>', false);
    }

    public function test_advanced_filters_match_job_company_location_salary_and_deadline(): void
    {
        $employer = $this->user('employer');
        $governmentCompany = $this->company($employer, 'Ministry of Public Service', 'government');
        $privateCompany = $this->company($employer, 'Private Systems Ltd', 'private');
        $matching = $this->job($employer, $governmentCompany, [
            'title' => 'Senior Systems Engineer',
            'category' => 'Government',
            'subcategory' => 'Engineering',
            'job_type' => 'Full-time',
            'location' => 'Dhaka',
            'district' => 'Dhaka',
            'upazila' => 'Gulshan',
            'salary_min' => 50000,
            'salary_max' => 70000,
            'experience' => '3 years',
            'education' => 'Bachelor degree',
            'deadline' => today()->addDays(15)->toDateString(),
        ]);
        $this->job($employer, $privateCompany, [
            'title' => 'Senior Systems Engineer',
            'category' => 'Private',
            'location' => 'Dhaka',
            'salary_min' => 80000,
            'salary_max' => 100000,
            'deadline' => today()->addDays(15)->toDateString(),
        ]);

        $this->get(route('jobs.index', [
            'q' => 'Systems',
            'company' => 'Ministry',
            'location' => 'Gulshan',
            'category' => 'Government',
            'subcategory' => 'Engineering',
            'sector' => 'government',
            'type' => 'Full-time',
            'min_salary' => 60000,
            'max_salary' => 80000,
            'experience' => '3 years',
            'education' => 'Bachelor',
            'deadline_from' => today()->toDateString(),
            'deadline_to' => today()->addDays(20)->toDateString(),
            'sort' => 'latest',
        ]))->assertOk()
            ->assertSee($matching->title)
            ->assertDontSee('Private Systems Ltd');
    }

    public function test_salary_range_filter_excludes_jobs_outside_the_selected_range(): void
    {
        $employer = $this->user('employer');
        $company = $this->company($employer, 'Salary Search Co', 'private');
        $matching = $this->job($employer, $company, [
            'title' => 'Salary range match',
            'salary_min' => 40000,
            'salary_max' => 60000,
        ]);
        $this->job($employer, $company, [
            'title' => 'Salary range too high',
            'salary_min' => 80000,
            'salary_max' => 100000,
        ]);
        $this->job($employer, $company, [
            'title' => 'Salary range too low',
            'salary_min' => 10000,
            'salary_max' => 20000,
        ]);

        $this->get(route('jobs.index', ['min_salary' => 50000, 'max_salary' => 70000]))
            ->assertOk()
            ->assertSee($matching->title)
            ->assertDontSee('Salary range too high')
            ->assertDontSee('Salary range too low');

        $this->get(route('jobs.index', ['max_salary' => 70000, 'deadline_to' => today()->toDateString()]))
            ->assertOk();
    }

    public function test_expired_archive_can_be_searched_and_sorted_by_recent_updates(): void
    {
        $employer = $this->user('employer');
        $company = $this->company($employer, 'Archive Search Company', 'private');
        $matching = $this->job($employer, $company, [
            'title' => 'Archived Analyst Position',
            'status' => 'expired',
            'deadline' => today()->subDays(3)->toDateString(),
        ]);
        $this->job($employer, $company, [
            'title' => 'Other archived role',
            'status' => 'expired',
            'deadline' => today()->subDays(3)->toDateString(),
        ]);
        $olderUpdate = $this->job($employer, $company, [
            'title' => 'Updated later in archive',
            'status' => 'expired',
            'deadline' => today()->subDays(3)->toDateString(),
        ]);
        $olderUpdate->forceFill(['updated_at' => now()->subDay()])->save();

        $this->get(route('jobs.archive', ['q' => 'Archived Analyst', 'company' => 'Archive Search']))
            ->assertOk()
            ->assertSee($matching->title)
            ->assertDontSee('Other archived role');

        $response = $this->get(route('jobs.archive', ['sort' => 'updated']))->assertOk();
        $this->assertLessThan(
            strpos($response->getContent(), $olderUpdate->title),
            strpos($response->getContent(), $matching->title),
        );
    }

    public function test_suggestions_only_use_visible_published_jobs(): void
    {
        $employer = $this->user('employer');
        $company = $this->company($employer, 'Bright Future Group', 'private');
        $this->job($employer, $company, ['title' => 'Backend Developer']);
        $this->job($employer, $company, ['title' => 'Private Hidden Role', 'status' => 'pending']);

        $this->getJson(route('jobs.suggestions', ['q' => 'Bright']))
            ->assertOk()
            ->assertJsonFragment(['value' => 'Bright Future Group', 'type' => 'Company'])
            ->assertJsonMissing(['value' => 'Private Hidden Role']);
    }

    public function test_job_seekers_keep_only_their_ten_most_recent_distinct_searches(): void
    {
        $candidate = $this->user('job_seeker');
        $this->actingAs($candidate)->get(route('jobs.index', ['q' => 'keyword-1']))->assertOk();
        $this->get(route('jobs.index', ['q' => 'keyword-1']))->assertOk();

        for ($number = 2; $number <= 11; $number++) {
            $this->get(route('jobs.index', ['q' => 'keyword-'.$number]))->assertOk();
        }

        $this->assertSame(10, JobSearchHistory::where('user_id', $candidate->id)->count());
        $this->assertDatabaseMissing('job_search_histories', [
            'user_id' => $candidate->id,
            'query_hash' => hash('sha256', 'active:'.json_encode(['q' => 'keyword-1'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)),
        ]);
        $this->get(route('jobs.index'))->assertSee(__('Recent searches'));
    }

    public function test_archive_search_history_links_back_to_the_expired_archive(): void
    {
        $candidate = $this->user('job_seeker');
        $this->actingAs($candidate)->get(route('jobs.archive', ['q' => 'archived keyword']))->assertOk();

        $this->assertDatabaseHas('job_search_histories', [
            'user_id' => $candidate->id,
            'context' => 'archive',
        ]);
        $this->get(route('jobs.index'))
            ->assertOk()
            ->assertSee(route('jobs.archive', ['q' => 'archived keyword']), false);
    }

    private function user(string $role): User
    {
        $user = User::create([
            'name' => ucfirst($role).' '.Str::random(6),
            'email' => Str::uuid().'@example.test',
            'password' => 'Password123!',
            'role' => $role,
        ]);
        $user->forceFill(['email_verified_at' => now()])->save();

        return $user;
    }

    private function company(User $owner, string $name, string $type): Company
    {
        $company = Company::create([
            'name' => $name,
            'type' => $type,
            'phone' => '01712345678',
            'user_id' => $owner->id,
            'created_by' => $owner->id,
        ]);
        $company->forceFill(['phone_verified_at' => now()])->save();

        return $company;
    }

    private function job(User $employer, Company $company, array $attributes = []): Job
    {
        $title = $attributes['title'] ?? 'Search Test Role '.Str::random(6);

        return Job::create(array_merge([
            'employer_id' => $employer->id,
            'company_id' => $company->id,
            'company_name' => $company->name,
            'title' => $title,
            'slug' => Str::slug($title).'-'.Str::lower(Str::random(6)),
            'category' => 'Private',
            'job_type' => 'Full-time',
            'location' => 'Dhaka',
            'description' => str_repeat('Detailed role information for candidates. ', 2),
            'deadline' => today()->addDays(20)->toDateString(),
            'status' => 'published',
        ], $attributes));
    }
}
