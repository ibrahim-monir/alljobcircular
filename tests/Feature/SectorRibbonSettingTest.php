<?php

namespace Tests\Feature;

use App\Models\Job;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class SectorRibbonSettingTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_hide_and_show_the_sector_ribbon(): void
    {
        Storage::fake('local');
        $admin = User::create(['name' => 'Admin', 'email' => Str::uuid().'@example.test', 'password' => 'Password123!', 'role' => 'admin']);
        $admin->forceFill(['email_verified_at' => now()])->save();
        Job::create([
            'employer_id' => $admin->id, 'company_name' => 'DC Office Feni', 'title' => 'Office Assistant',
            'slug' => 'oa-'.Str::random(5), 'category' => 'Government', 'job_type' => 'Full-time', 'location' => 'Feni',
            'vacancies' => 3, 'description' => 'Apply.', 'deadline' => now()->addDays(5)->toDateString(), 'status' => 'published',
        ]);

        $this->get(route('jobs.index'))->assertOk()->assertSee('rotate-45', false);

        $fields = collect(['hero_eyebrow', 'hero_title', 'hero_subtitle', 'featured_jobs_heading', 'latest_jobs_heading'])
            ->flatMap(fn ($f) => [$f.'_en' => 'Text', $f.'_bn' => 'লেখা'])->all();

        $this->actingAs($admin)->put(route('admin.site-settings.update'), $fields + ['show_sector_ribbon' => '0'])->assertSessionHasNoErrors();
        $this->assertFalse(SiteSetting::flag('show_sector_ribbon'));
        $this->get(route('jobs.index'))->assertOk()->assertDontSee('rotate-45', false);

        $this->actingAs($admin)->put(route('admin.site-settings.update'), $fields + ['show_sector_ribbon' => '1'])->assertSessionHasNoErrors();
        $this->get(route('jobs.index'))->assertOk()->assertSee('rotate-45', false);
    }
}
