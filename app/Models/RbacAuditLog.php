<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['actor_id', 'target_user_id', 'role_id', 'action', 'details', 'ip_address', 'created_at'])]
class RbacAuditLog extends Model
{
    public $timestamps = false;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'details' => 'array',
            'created_at' => 'datetime',
        ];
    }

    /**
     * Admin who performed the RBAC change.
     *
     * @return BelongsTo<User, $this>
     */
    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }

    /**
     * User affected by the RBAC change, if applicable.
     *
     * @return BelongsTo<User, $this>
     */
    public function targetUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'target_user_id');
    }

    /**
     * Role affected by the RBAC change, if applicable.
     *
     * @return BelongsTo<Role, $this>
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Human-readable Vietnamese description of the audit action.
     */
    public function actionLabel(): string
    {
        return match ($this->action) {
            'user.created' => 'Tạo tài khoản CMS mới',
            'user.role_updated' => 'Thay đổi vai trò người dùng',
            'role.permissions_updated' => 'Cập nhật quyền hạn vai trò',
            default => $this->action,
        };
    }
}
