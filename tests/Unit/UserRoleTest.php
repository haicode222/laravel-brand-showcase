<?php

namespace Tests\Unit;

use App\Enums\UserRole;
use PHPUnit\Framework\TestCase;

class UserRoleTest extends TestCase
{
    public function test_user_role_returns_expected_labels_and_permissions(): void
    {
        $this->assertSame('Quản trị viên', UserRole::Admin->label());
        $this->assertSame('Biên tập viên', UserRole::Editor->label());

        $adminPermissions = UserRole::Admin->permissions();
        $editorPermissions = UserRole::Editor->permissions();

        $this->assertCount(4, $adminPermissions);
        $this->assertCount(4, $editorPermissions);
        $this->assertSame('Toàn quyền', $adminPermissions[0]['scope']);
        $this->assertSame('Người dùng & RBAC', $adminPermissions[2]['label']);
        $this->assertSame('Toàn quyền', $adminPermissions[2]['scope']);
        $this->assertSame('Không có quyền', $editorPermissions[2]['scope']);
    }

    public function test_editor_role_follows_least_privilege_compared_to_admin(): void
    {
        $adminCodes = UserRole::Admin->permissionCodes();
        $editorCodes = UserRole::Editor->permissionCodes();

        $this->assertSame(UserRole::allPermissionCodes(), $adminCodes);
        $this->assertContains('users.manage', $adminCodes);
        $this->assertContains('roles.manage', $adminCodes);
        $this->assertContains('products.create', $editorCodes);
        $this->assertContains('products.update', $editorCodes);
        $this->assertContains('products.toggle_feature', $editorCodes);
        $this->assertContains('categories.update', $editorCodes);

        $this->assertNotContains('categories.create', $editorCodes);
        $this->assertNotContains('categories.toggle_visibility', $editorCodes);
        $this->assertNotContains('categories.delete', $editorCodes);
        $this->assertNotContains('products.delete', $editorCodes);
        $this->assertNotContains('users.manage', $editorCodes);
        $this->assertNotContains('roles.manage', $editorCodes);
    }
}
