<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use InvalidArgumentException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('admin.email');
        $password = config('admin.password');

        if (! $email && ! $password) {
            return;
        }

        if (! $email || ! $password) {
            throw new InvalidArgumentException('Set both ADMIN_EMAIL and ADMIN_PASSWORD to provision the Admin account.');
        }

        if (strlen($password) < 12) {
            throw new InvalidArgumentException('ADMIN_PASSWORD must be at least 12 characters.');
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => config('admin.name'),
                'password' => Hash::make($password),
                'role' => 'Admin',
            ]
        );
    }
}
