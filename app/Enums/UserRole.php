<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Editor = 'editor';

    /**
     * Canonical RBAC permission catalog following "resource.action" naming.
     *
     * @return array<string, array{name: string, description: string}>
     */
    public static function allPermissionDefinitions(): array
    {
        return [
            'dashboard.view' => [
                'name' => 'Xem bảng điều khiển',
                'description' => 'Truy cập trang tổng quan KPI và thống kê sản phẩm mới.',
            ],
            'categories.view' => [
                'name' => 'Xem danh mục',
                'description' => 'Xem danh sách và chi tiết danh mục sản phẩm.',
            ],
            'categories.create' => [
                'name' => 'Thêm danh mục',
                'description' => 'Tạo mới danh mục và cấu hình mẫu thông số kỹ thuật.',
            ],
            'categories.update' => [
                'name' => 'Cập nhật danh mục',
                'description' => 'Chỉnh sửa thông tin và mẫu thông số của danh mục.',
            ],
            'categories.toggle_visibility' => [
                'name' => 'Ẩn/hiện danh mục',
                'description' => 'Thay đổi trạng thái hiển thị công khai của danh mục.',
            ],
            'categories.delete' => [
                'name' => 'Xóa danh mục',
                'description' => 'Xóa danh mục không còn sản phẩm phụ thuộc.',
            ],
            'products.view' => [
                'name' => 'Xem sản phẩm',
                'description' => 'Xem danh sách, lọc và xem chi tiết sản phẩm trong CMS.',
            ],
            'products.create' => [
                'name' => 'Thêm sản phẩm',
                'description' => 'Tạo mới sản phẩm kèm hình ảnh và thông số kỹ thuật.',
            ],
            'products.update' => [
                'name' => 'Cập nhật sản phẩm',
                'description' => 'Chỉnh sửa thông tin, album ảnh và thông số sản phẩm.',
            ],
            'products.toggle_feature' => [
                'name' => 'Ghim sản phẩm nổi bật',
                'description' => 'Bật/tắt ghim sản phẩm nổi bật hiển thị trên trang chủ.',
            ],
            'products.delete' => [
                'name' => 'Xóa sản phẩm',
                'description' => 'Xóa vĩnh viễn sản phẩm và dữ liệu hình ảnh liên quan.',
            ],
            'profile.manage' => [
                'name' => 'Quản lý tài khoản cá nhân',
                'description' => 'Cập nhật hồ sơ, đổi mật khẩu và quản lý phiên đăng nhập cá nhân.',
            ],
            'users.manage' => [
                'name' => 'Quản lý người dùng CMS',
                'description' => 'Xem danh sách, tạo tài khoản CMS và phân công vai trò quản trị.',
            ],
            'roles.manage' => [
                'name' => 'Cấu hình quyền RBAC',
                'description' => 'Điều chỉnh danh sách quyền cho vai trò và xem nhật ký phân quyền.',
            ],
        ];
    }

    /**
     * Return all permission codes defined in the RBAC system.
     *
     * @return list<string>
     */
    public static function allPermissionCodes(): array
    {
        return array_keys(self::allPermissionDefinitions());
    }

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
     * Get a short Vietnamese description for the role.
     */
    public function description(): string
    {
        return match ($this) {
            self::Admin => 'Toàn quyền quản trị danh mục, sản phẩm, hiển thị và cấu hình CMS.',
            self::Editor => 'Biên tập nội dung sản phẩm, ghim nổi bật và chỉnh sửa thông tin danh mục hiện có.',
        };
    }

    /**
     * Resolve the explicit RBAC permission codes granted to this role (Least Privilege).
     *
     * @return list<string>
     */
    public function permissionCodes(): array
    {
        return match ($this) {
            self::Admin => self::allPermissionCodes(),
            self::Editor => [
                'dashboard.view',
                'categories.view',
                'categories.update',
                'products.view',
                'products.create',
                'products.update',
                'products.toggle_feature',
                'profile.manage',
            ],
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
                ['label' => 'Người dùng & RBAC', 'scope' => 'Toàn quyền'],
                ['label' => 'Chỉnh sửa tài khoản', 'scope' => 'Chỉ tài khoản của bạn'],
            ],
            self::Editor => [
                ['label' => 'Quản lý danh mục', 'scope' => 'Xem & chỉnh sửa'],
                ['label' => 'Quản lý sản phẩm', 'scope' => 'Thêm, sửa & ghim'],
                ['label' => 'Người dùng & RBAC', 'scope' => 'Không có quyền'],
                ['label' => 'Chỉnh sửa tài khoản', 'scope' => 'Chỉ tài khoản của bạn'],
            ],
        };
    }
}
