<?php

namespace App\Models;

use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name', 'email', 'phone', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Per-instance cache of resolved RBAC permission codes.
     *
     * @var list<string>|null
     */
    private ?array $cachedPermissionCodes = null;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password_changed_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
        ];
    }

    /**
     * Products created or managed by this user.
     *
     * @return HasMany<Product, $this>
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /**
     * RBAC roles assigned to this user through the user_roles pivot table.
     *
     * @return BelongsToMany<Role, $this>
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'user_roles');
    }

    /**
     * Resolve effective RBAC permission codes from database roles, falling back to enum defaults.
     *
     * @return list<string>
     */
    public function permissionCodes(): array
    {
        if ($this->cachedPermissionCodes !== null) {
            return $this->cachedPermissionCodes;
        }

        if ($this->exists && Schema::hasTable('user_roles')) {
            $roles = $this->roles()->with('permissions:id,code')->get();

            if ($roles->isNotEmpty()) {
                /** @var list<string> $codes */
                $codes = $roles
                    ->flatMap(fn (Role $role) => $role->permissions->pluck('code'))
                    ->filter(fn (mixed $code): bool => is_string($code) && $code !== '')
                    ->unique()
                    ->values()
                    ->all();

                $this->cachedPermissionCodes = $codes;

                return $this->cachedPermissionCodes;
            }
        }

        $roleEnum = $this->role instanceof UserRole ? $this->role : UserRole::Admin;
        $this->cachedPermissionCodes = $roleEnum->permissionCodes();

        return $this->cachedPermissionCodes;
    }

    /**
     * Determine whether the user holds a specific RBAC permission code.
     */
    public function hasPermission(string $permissionCode): bool
    {
        return in_array($permissionCode, $this->permissionCodes(), true);
    }

    /**
     * Determine whether the user holds the given role name.
     */
    public function hasRole(UserRole|string $role): bool
    {
        $targetName = $role instanceof UserRole ? $role->value : $role;

        if ($this->exists && Schema::hasTable('user_roles') && $this->roles()->exists()) {
            return $this->roles()->where('name', $targetName)->exists();
        }

        $roleEnum = $this->role instanceof UserRole ? $this->role : UserRole::Admin;

        return $roleEnum->value === $targetName;
    }

    /**
     * Synchronize the database user_roles pivot row to match the specified UserRole enum.
     */
    public function syncRoleRecord(UserRole $roleEnum): void
    {
        if (! $this->exists || ! Schema::hasTable('roles') || ! Schema::hasTable('user_roles')) {
            return;
        }

        $roleRecord = Role::query()->where('name', $roleEnum->value)->first();

        if ($roleRecord !== null) {
            $this->roles()->sync([$roleRecord->id]);
        }

        $this->flushPermissionCache();
    }

    /**
     * Clear the cached permission codes so subsequent checks re-read from storage.
     */
    public function flushPermissionCache(): void
    {
        $this->cachedPermissionCodes = null;
        $this->unsetRelation('roles');
    }

    /**
     * Get the resolved URL for the user's avatar, if present.
     */
    public function avatarUrl(): ?string
    {
        if (! $this->avatar) {
            return null;
        }

        if (Str::startsWith($this->avatar, ['http://', 'https://', '/'])) {
            return $this->avatar;
        }

        return '/storage/'.ltrim($this->avatar, '/');
    }

    /**
     * Get a single uppercase initial for avatar placeholders.
     */
    public function initial(): string
    {
        $trimmed = trim($this->name);

        if ($trimmed === '') {
            return 'A';
        }

        return Str::upper(Str::substr($trimmed, 0, 1));
    }
}
