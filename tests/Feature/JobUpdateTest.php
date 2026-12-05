<?php

namespace Tests\Feature;

use App\Mail\JobUpdateMail;
use App\Models\Company;
use App\Models\Job;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class JobUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_adds_admit_card_update_and_savers_are_emailed(): void
    {
        Mail::fake();
        Storage::fake('local');
        $admin = $this->user('admin');
        $seeker = $this->user('job_seeker');
        $job = $this->circular($admin);
        $seeker->savedJobs()->attach($job->id);

        $this->actingAs($admin)->post(route('job-updates.store', $job), [
            'type' => 'admit_card',
            'title' => 'Admit card download for the written exam',
            'event_date' => now()->addDays(5)->toDateString(),
            'link' => 'https://dcfeni.teletalk.com.bd/admit',
            'file' => UploadedFile::fake()->create('notice.pdf', 100, 'application/pdf'),
            'notify' => 1,
        ])->assertSessionHasNoErrors()->assertRedirect(route('jobs.show', $job->slug).'#updates');

        Mail::assertSent(JobUpdateMail::class, fn ($m) => $m->hasTo($seeker->email));
        $update = $job->updates()->firstOrFail();

        $this->get(route('jobs.show', $job))->assertOk()
            ->assertSee('Admit card download for the written exam')
            ->assertSee('https://dcfeni.teletalk.com.bd/admit', false)
            ->assertSee(route('job-updates.file', $update), false);
        $this->get(route('updates.index'))->assertOk()->assertSee('Admit card download for the written exam');
        $this->get(route('updates.index', ['type' => 'result']))->assertOk()->assertDontSee('Admit card download for the written exam');
        $this->get(route('job-updates.file', $update))->assertOk();
        $this->get(route('jobs.index'))->assertOk()->assertSee('#updates', false);

        $this->actingAs($admin)->delete(route('job-updates.destroy', $update))->assertRedirect();
        $this->assertSame(0, $job->updates()->count());
    }

    public function test_only_admin_can_add_updates(): void
    {
        $admin = $this->user('admin');
        $job = $this->circular($admin);

        $this->actingAs($this->user('employer'))->post(route('job-updates.store', $job), [
            'type' => 'result', 'title' => 'Fake result',
        ])->assertForbidden();
        $this->get(route('jobs.show', $job))->assertDontSee('Add an update');
    }

    private function circular(User $admin): Job
    {
        $company = Company::create(['name' => 'DC Office Feni', 'type' => 'government', 'created_by' => $admin->id]);

        return Job::create([
            'employer_id' => $admin->id, 'company_id' => $company->id, 'company_name' => 'DC Office Feni',
            'title' => 'DC Office Feni Recruitment', 'slug' => 'dc-feni-'.Str::random(5), 'category' => 'Government',
            'job_type' => 'Full-time', 'location' => 'Feni', 'vacancies' => 5, 'description' => 'Apply now.',
            'deadline' => now()->addDays(10)->toDateString(), 'status' => 'published', 'circular_no' => 'ADV-1',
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
