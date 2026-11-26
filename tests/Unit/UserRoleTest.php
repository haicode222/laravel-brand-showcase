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
        $this->assertCount(3, $adminPermissions);
        $this->assertSame('Toàn quyền', $adminPermissions[0]['scope']);
    }
}
