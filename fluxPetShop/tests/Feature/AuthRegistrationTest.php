<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_creates_customer_account_and_opens_storefront(): void
    {
        $this->post(route('register.store'), [
            'name' => 'New Customer',
            'email' => 'customer@example.com',
            'password' => 'customer-password',
            'password_confirmation' => 'customer-password',
            'role' => 'Admin',
        ])
            ->assertRedirect(route('home'))
            ->assertSessionHas('success');

        $customer = User::where('email', 'customer@example.com')->firstOrFail();
        $this->assertSame('Customer', $customer->role);
        $this->assertAuthenticatedAs($customer);

        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('Admin Dashboard')
            ->assertDontSee('Sales History')
            ->assertSee('My Orders');

        $this->actingAs($customer)
            ->get(route('admin.users.index'))
            ->assertForbidden();

        $this->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_logout_ends_the_authenticated_session(): void
    {
        $staff = User::create([
            'name' => 'Staff User',
            'email' => 'logout-staff@example.com',
            'password' => Hash::make('staff-password'),
            'role' => 'Staff',
        ]);

        $this->actingAs($staff)
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_seeder_only_provisions_admin_from_private_environment_configuration(): void
    {
        config([
            'admin.name' => 'Private Admin',
            'admin.email' => 'private-admin@example.com',
            'admin.password' => 'a-unique-private-password',
        ]);

        Artisan::call('db:seed', ['--class' => \Database\Seeders\DatabaseSeeder::class]);

        $admin = User::where('email', 'private-admin@example.com')->firstOrFail();
        $this->assertSame('Admin', $admin->role);
        $this->assertTrue(Hash::check('a-unique-private-password', $admin->password));
    }
}
