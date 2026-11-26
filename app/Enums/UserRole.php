<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Editor = 'editor';

    /**
     * Get the human-readable Vietnamese label for the role.
     */
    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Quản trị viên',
            self::Editor => 'Biên tập viên',
        };
    }

    /**
     * Get the permission summary displayed on the admin profile screen.
     *
     * @return list<array{label: string, scope: string}>
     */
    public function permissions(): array
    {
        return match ($this) {
            self::Admin => [
                ['label' => 'Quản lý danh mục', 'scope' => 'Toàn quyền'],
                ['label' => 'Quản lý sản phẩm', 'scope' => 'Toàn quyền'],
                ['label' => 'Chỉnh sửa tài khoản', 'scope' => 'Chỉ tài khoản của bạn'],
            ],
            self::Editor => [
                ['label' => 'Quản lý danh mục', 'scope' => 'Xem & chỉnh sửa'],
                ['label' => 'Quản lý sản phẩm', 'scope' => 'Thêm, sửa & ghim'],
                ['label' => 'Chỉnh sửa tài khoản', 'scope' => 'Chỉ tài khoản của bạn'],
            ],
        };
    }
}
