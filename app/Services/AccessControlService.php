<?php

namespace App\Services;

use App\Enums\UserRole;
use App\Models\Permission;
use App\Models\RbacAuditLog;
use App\Models\Role;
use App\Models\User;
use DomainException;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AccessControlService
{
    /**
     * Retrieve CMS users, RBAC roles with permissions, full permission catalog, and recent audit logs.
     *
     * @return array{
     *     users: Collection<int, User>,
     *     roles: Collection<int, Role>,
     *     permissions: Collection<int, Permission>,
     *     auditLogs: Collection<int, RbacAuditLog>
     * }
     */
    public function getOverview(): array
    {
        return [
            'users' => User::query()
                ->with('roles:id,name,label')
                ->orderBy('id')
                ->get(),
            'roles' => Role::query()
                ->with('permissions:id,code,name')
                ->withCount('users')
                ->orderBy('id')
                ->get(),
            'permissions' => Permission::query()
                ->orderBy('id')
                ->get(),
            'auditLogs' => RbacAuditLog::query()
                ->with(['actor:id,name,email', 'targetUser:id,name,email', 'role:id,name,label'])
                ->latest('id')
                ->take(15)
                ->get(),
        ];
    }

    /**
     * Create a new CMS account, assign its RBAC role, and log the action.
     *
     * @param  array{name: string, email: string, phone?: ?string, role: string, password: string}  $data
     */
    public function createUser(User $actor, array $data, ?string $ipAddress = null): User
    {
        $roleEnum = UserRole::from($data['role']);

        return DB::transaction(function () use ($actor, $data, $roleEnum, $ipAddress): User {
            $user = new User;
            $user->fill([
                'name' => trim($data['name']),
                'email' => trim($data['email']),
                'phone' => $data['phone'] ?? null,
                'password' => Hash::make($data['password']),
            ]);
            $user->role = $roleEnum;
            $user->email_verified_at = now();
            $user->save();

            $user->syncRoleRecord($roleEnum);

            $roleRecord = Role::query()->where('name', $roleEnum->value)->first();

            RbacAuditLog::create([
                'actor_id' => $actor->id,
                'target_user_id' => $user->id,
                'role_id' => $roleRecord?->id,
                'action' => 'user.created',
                'details' => [
                    'email' => $user->email,
                    'role' => $roleEnum->value,
                ],
                'ip_address' => $ipAddress,
                'created_at' => now(),
            ]);

            return $user->load('roles:id,name,label');
        });
    }

    /**
     * Update a CMS user's assigned RBAC role while preventing self-demotion from Admin.
     *
     * @throws DomainException
     */
    public function updateUserRole(User $actor, User $targetUser, UserRole $newRole, ?string $ipAddress = null): User
    {
        if ($actor->id === $targetUser->id && $newRole !== UserRole::Admin) {
            throw new DomainException('Bạn không thể tự hạ quyền Quản trị viên của chính mình.');
        }

        $previousRole = $targetUser->role instanceof UserRole ? $targetUser->role : UserRole::Admin;

        return DB::transaction(function () use ($actor, $targetUser, $previousRole, $newRole, $ipAddress): User {
            $targetUser->role = $newRole;
            $targetUser->save();
            $targetUser->syncRoleRecord($newRole);

            $roleRecord = Role::query()->where('name', $newRole->value)->first();

            RbacAuditLog::create([
                'actor_id' => $actor->id,
                'target_user_id' => $targetUser->id,
                'role_id' => $roleRecord?->id,
                'action' => 'user.role_updated',
                'details' => [
                    'email' => $targetUser->email,
                    'from' => $previousRole->value,
                    'to' => $newRole->value,
                ],
                'ip_address' => $ipAddress,
                'created_at' => now(),
            ]);

            return $targetUser->refresh()->load('roles:id,name,label');
        });
    }

    /**
     * Synchronize permissions attached to an RBAC role and record an audit log entry.
     *
     * @param  array<int, string>  $permissionCodes
     */
    public function updateRolePermissions(User $actor, Role $role, array $permissionCodes, ?string $ipAddress = null): Role
    {
        $normalized = collect($permissionCodes)
            ->map(fn (mixed $code): string => trim((string) $code))
            ->filter(fn (string $code): bool => $code !== '')
            ->values();

        if ($role->name === UserRole::Admin->value) {
            $normalized = $normalized->merge(['dashboard.view', 'profile.manage', 'users.manage', 'roles.manage']);
        }

        $targetCodes = $normalized->unique()->values()->all();
        $beforeCodes = $role->permissions()->pluck('code')->sort()->values()->all();

        return DB::transaction(function () use ($actor, $role, $targetCodes, $beforeCodes, $ipAddress): Role {
            $permissionIds = Permission::query()
                ->whereIn('code', $targetCodes)
                ->pluck('id')
                ->all();

            $role->permissions()->sync($permissionIds);
            $afterCodes = $role->permissions()->pluck('code')->sort()->values()->all();

            RbacAuditLog::create([
                'actor_id' => $actor->id,
                'target_user_id' => null,
                'role_id' => $role->id,
                'action' => 'role.permissions_updated',
                'details' => [
                    'role' => $role->name,
                    'before_count' => count($beforeCodes),
                    'after_count' => count($afterCodes),
                    'granted' => array_values(array_diff($afterCodes, $beforeCodes)),
                    'revoked' => array_values(array_diff($beforeCodes, $afterCodes)),
                ],
                'ip_address' => $ipAddress,
                'created_at' => now(),
            ]);

            return $role->refresh()->load('permissions:id,code,name')->loadCount('users');
        });
    }
}
