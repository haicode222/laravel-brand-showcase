<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Seed the default admin account for the HVL99 CMS.
     */
    public function run(): void
    {
        $admin = User::query()->firstOrNew([
            'email' => 'admin@hvl99.vn',
        ]);

        $admin->fill([
            'name' => 'Hoàng Lệnh',
            'phone' => '0912 345 678',
            'password' => Hash::make('Admin@123'),
        ]);

        $admin->role = UserRole::Admin;
        $admin->email_verified_at = now();
        $admin->last_login_at = now()->subHours(2);
        $admin->password_changed_at = now()->subDays(30);
        $admin->save();
    }
}
