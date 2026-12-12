<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class RbacSeeder extends Seeder
{
    /**
     * Seed RBAC roles, permissions, role-permission mappings, and sync existing user roles.
     */
    public function run(): void
    {
        $permissionIdsByCode = [];

        foreach (UserRole::allPermissionDefinitions() as $code => $definition) {
            $permission = Permission::query()->updateOrCreate(
                ['code' => $code],
                [
                    'name' => $definition['name'],
                    'description' => $definition['description'],
                ],
            );

            $permissionIdsByCode[$code] = $permission->id;
        }

        foreach (UserRole::cases() as $roleEnum) {
            $role = Role::query()->updateOrCreate(
                ['name' => $roleEnum->value],
                [
                    'label' => $roleEnum->label(),
                    'description' => $roleEnum->description(),
                ],
            );

            $permissionIds = collect($roleEnum->permissionCodes())
                ->map(fn (string $code): ?int => $permissionIdsByCode[$code] ?? null)
                ->filter()
                ->values()
                ->all();

            $role->permissions()->sync($permissionIds);
        }

        User::query()
            ->doesntHave('roles')
            ->each(function (User $user): void {
                $roleEnum = $user->role instanceof UserRole ? $user->role : UserRole::Admin;
                $user->syncRoleRecord($roleEnum);
            });
    }
}
