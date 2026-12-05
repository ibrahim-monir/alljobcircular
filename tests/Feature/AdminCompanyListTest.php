<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminCompanyListTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_sees_all_companies_and_can_filter(): void
    {
        $admin = $this->user('admin');
        $employer = $this->user('employer');
        Company::create(['name' => 'DC Office Feni', 'type' => 'government', 'created_by' => $admin->id]);
        Company::create(['name' => 'Acme Traders', 'type' => 'private', 'phone' => '01712345678', 'user_id' => $employer->id, 'created_by' => $employer->id]);

        $this->actingAs($admin)->get(route('admin.companies.index'))
            ->assertOk()->assertSee('DC Office Feni')->assertSee('Acme Traders')->assertSee($employer->name);

        $this->actingAs($admin)->get(route('admin.companies.index', ['type' => 'government']))
            ->assertOk()->assertSee('DC Office Feni')->assertDontSee('Acme Traders');

        $this->actingAs($admin)->get(route('admin.companies.index', ['q' => 'Acme']))
            ->assertOk()->assertSee('Acme Traders')->assertDontSee('DC Office Feni');
    }

    public function test_non_admin_cannot_open_company_list(): void
    {
        $this->actingAs($this->user('employer'))->get(route('admin.companies.index'))->assertForbidden();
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
