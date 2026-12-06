<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\AdminBackupManager;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminBackupTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_open_the_private_backup_management_page(): void
    {
        $admin = $this->user('admin');

        $this->actingAs($admin)
            ->get(route('admin.backups.index'))
            ->assertOk()
            ->assertSee(__('Backup & Restore'))
            ->assertSee(__('Create a full backup'))
            ->assertSee(__('No backups have been created yet.'));
    }

    public function test_backup_management_is_admin_only(): void
    {
        $employer = $this->user('employer');

        $this->actingAs($employer)
            ->get(route('admin.backups.index'))
            ->assertForbidden();
    }

    public function test_restore_requires_the_exact_confirmation_phrase(): void
    {
        $admin = $this->user('admin');
        $filename = Str::uuid().'.zip';

        $this->actingAs($admin)
            ->post(route('admin.backups.restore', $filename), ['confirmation' => 'yes'])
            ->assertSessionHasErrors('confirmation');
    }

    public function test_admin_can_request_restore_after_typed_confirmation(): void
    {
        $admin = $this->user('admin');
        $filename = Str::uuid().'.zip';
        $this->mock(AdminBackupManager::class)
            ->shouldReceive('restore')
            ->once()
            ->with($filename)
            ->andReturn('safety-backup.zip');

        $this->actingAs($admin)
            ->post(route('admin.backups.restore', $filename), ['confirmation' => 'RESTORE'])
            ->assertSessionHas('success', 'Backup restored. Safety backup created: safety-backup.zip');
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
}
