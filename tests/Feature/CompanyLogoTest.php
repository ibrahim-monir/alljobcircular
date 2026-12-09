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

class CompanyLogoTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_uploads_replaces_and_removes_a_company_logo(): void
    {
        Storage::fake('local');
        $admin = $this->user('admin');
        $company = Company::create(['name' => 'DC Office Feni', 'type' => 'government', 'created_by' => $admin->id, 'phone_verified_at' => now()]);
        $job = Job::create([
            'employer_id' => $admin->id, 'company_id' => $company->id, 'company_name' => 'DC Office Feni',
            'title' => 'DC Office Feni Recruitment', 'slug' => 'dc-feni-'.Str::random(5), 'category' => 'Government',
            'job_type' => 'Full-time', 'location' => 'Feni', 'vacancies' => 5, 'description' => 'Apply now.',
            'deadline' => now()->addDays(10)->toDateString(), 'status' => 'published', 'circular_no' => 'ADV-1',
        ]);

        $this->actingAs($admin)->put(route('my-companies.update', $company), [
            'name' => 'DC Office Feni', 'type' => 'government',
            'logo' => UploadedFile::fake()->image('logo.png', 200, 200),
        ])->assertSessionHasNoErrors()->assertRedirect();

        $company->refresh();
        $first = $company->logo_path;
        $this->assertNotNull($first);
        Storage::disk('local')->assertExists($first);
        $this->get(route('company-logos.show', $company))->assertOk();
        $this->get(route('home'))->assertOk()->assertSee(route('company-logos.show', $company), false);
        $this->get(route('jobs.index'))->assertSee(route('company-logos.show', $company), false);
        $this->get(route('jobs.show', $job))->assertSee(route('company-logos.show', $company), false);

        $archivedJob = $job->replicate();
        $archivedJob->slug = 'archived-'.Str::random(8);
        $archivedJob->status = 'expired';
        $archivedJob->deadline = now()->subDay()->toDateString();
        $archivedJob->save();
        $this->get(route('jobs.archive'))
            ->assertOk()
            ->assertSee(route('company-logos.show', $company), false);

        $this->actingAs($admin)->put(route('my-companies.update', $company), [
            'name' => 'DC Office Feni', 'type' => 'government',
            'logo' => UploadedFile::fake()->image('new.webp', 120, 120),
        ])->assertSessionHasNoErrors();
        Storage::disk('local')->assertMissing($first);

        $this->actingAs($admin)->put(route('my-companies.update', $company), [
            'name' => 'DC Office Feni', 'type' => 'government', 'remove_logo' => 1,
        ])->assertSessionHasNoErrors();
        $this->assertNull($company->fresh()->logo_path);
        $this->get(route('company-logos.show', $company))->assertNotFound();
    }

    public function test_logo_must_be_an_image(): void
    {
        Storage::fake('local');
        $admin = $this->user('admin');
        $company = Company::create(['name' => 'DC Office Feni', 'type' => 'government', 'created_by' => $admin->id]);

        $this->actingAs($admin)->put(route('my-companies.update', $company), [
            'name' => 'DC Office Feni', 'type' => 'government',
            'logo' => UploadedFile::fake()->create('evil.svg', 5, 'image/svg+xml'),
        ])->assertSessionHasErrors('logo');
    }

    private function user(string $role): User
    {
        $user = User::create(['name' => ucfirst($role).' '.Str::random(4), 'email' => Str::uuid().'@example.test', 'password' => 'Password123!', 'role' => $role]);
        $user->forceFill(['email_verified_at' => now()])->save();

        return $user;
    }
}
