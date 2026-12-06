<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class CvBuilderTest extends TestCase
{
    use RefreshDatabase;

    public function test_job_seeker_can_preview_and_download_profile_as_pdf(): void
    {
        $candidate = User::create([
            'name' => 'CV Builder Candidate',
            'email' => 'cv-builder@example.test',
            'password' => 'Password123!',
            'role' => 'job_seeker',
            'phone' => '01712345678',
            'headline' => 'Laravel Developer',
            'location' => 'Dhaka',
            'experience_years' => 3,
            'education' => 'BSc in Computer Science',
            'work_experience' => 'Backend Developer - Example Ltd',
            'skills' => 'Laravel, PHP, MySQL',
        ]);
        $candidate->forceFill(['email_verified_at' => now()])->save();

        $this->actingAs($candidate)
            ->get(route('cv.preview'))
            ->assertOk()
            ->assertSee('CV Builder Candidate')
            ->assertSee('Laravel Developer')
            ->assertSee('BSc in Computer Science');

        $this->actingAs($candidate)
            ->get(route('cv.generated-download'))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf')
            ->assertHeader('content-disposition', 'attachment; filename=cv-builder-candidate-cv.pdf');
    }

    public function test_employer_cannot_generate_candidate_cv(): void
    {
        $employer = User::create([
            'name' => 'CV Employer',
            'email' => Str::uuid().'@example.test',
            'password' => 'Password123!',
            'role' => 'employer',
        ]);
        $employer->forceFill(['email_verified_at' => now()])->save();

        $this->actingAs($employer)
            ->get(route('cv.preview'))
            ->assertForbidden();

        $this->actingAs($employer)
            ->get(route('cv.generated-download'))
            ->assertForbidden();
    }
}
