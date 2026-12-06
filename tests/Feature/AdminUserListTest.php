<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminUserListTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_user_list_shows_profile_photos_and_initials_for_users_without_photos(): void
    {
        Storage::fake('local');
        $admin = User::create([
            'name' => 'List Admin',
            'email' => 'list-admin@example.test',
            'password' => 'Password123!',
            'role' => 'admin',
        ]);
        $admin->forceFill(['email_verified_at' => now()])->save();
        $photoPath = UploadedFile::fake()->image('candidate.png')->store('profile-photos', 'local');
        $candidate = User::create([
            'name' => 'Photo Candidate',
            'email' => 'photo-candidate@example.test',
            'password' => 'Password123!',
            'role' => 'job_seeker',
            'profile_photo_path' => $photoPath,
        ]);
        $employer = User::create([
            'name' => 'No Photo Employer',
            'email' => 'no-photo-employer@example.test',
            'password' => 'Password123!',
            'role' => 'employer',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee(route('profile.photo', $candidate), false)
            ->assertSee($candidate->email)
            ->assertSee($employer->email)
            ->assertSee('No Photo Employer')
            ->assertSee('>N</span>', false);

        $this->get(route('profile.photo', $candidate))->assertOk();
    }
}
