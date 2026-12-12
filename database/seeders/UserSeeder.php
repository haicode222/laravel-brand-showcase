<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Seed the default admin and editor accounts for the HVL99 CMS without overwriting customized profiles.
     */
    public function run(): void
    {
        if (Role::query()->count() === 0) {
            $this->call(RbacSeeder::class);
        }

        $accounts = [
            [
                'email' => 'admin@hvl99.vn',
                'name' => 'Hoàng Lệnh',
                'phone' => '0912 345 678',
                'password' => 'Admin@123',
                'role' => UserRole::Admin,
            ],
            [
                'email' => 'editor@hvl99.vn',
                'name' => 'Biên tập viên HVL99',
                'phone' => '0987 654 321',
                'password' => 'Editor@123',
                'role' => UserRole::Editor,
            ],
        ];

        foreach ($accounts as $account) {
            $user = User::query()->firstOrNew([
                'email' => $account['email'],
            ]);

            if (! $user->exists) {
                $user->fill([
                    'name' => $account['name'],
                    'phone' => $account['phone'],
                    'password' => Hash::make($account['password']),
                ]);
                $user->email_verified_at = now();
                $user->last_login_at = now()->subHours(2);
                $user->password_changed_at = now()->subDays(30);
            }

            $user->role = $account['role'];
            $user->save();

            $user->syncRoleRecord($account['role']);
        }
    }
}
