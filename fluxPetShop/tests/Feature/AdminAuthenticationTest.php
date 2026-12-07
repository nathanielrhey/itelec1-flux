<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_sign_in_view_dashboard_and_sign_out(): void
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('secure-admin-password'),
            'role' => 'Admin',
        ]);

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Admin Login');

        $this->post(route('login.store'), [
            'email' => 'admin@example.com',
            'password' => 'secure-admin-password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
        $this->get(route('admin.dashboard'))->assertOk();

        $this->post(route('logout'))
            ->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_non_admin_account_cannot_sign_in_to_admin_panel(): void
    {
        User::create([
            'name' => 'Staff User',
            'email' => 'staff@example.com',
            'password' => Hash::make('secure-staff-password'),
            'role' => 'Staff',
        ]);

        $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => 'staff@example.com',
                'password' => 'secure-staff-password',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_admin_seeder_creates_account_from_private_configuration(): void
    {
        config([
            'admin.name' => 'Private Admin',
            'admin.email' => 'private-admin@example.com',
            'admin.password' => 'unique-private-password',
        ]);

        $this->seed(AdminUserSeeder::class);

        $admin = User::where('email', 'private-admin@example.com')->firstOrFail();
        $this->assertSame('Admin', $admin->role);
        $this->assertTrue(Hash::check('unique-private-password', $admin->password));
    }
}
