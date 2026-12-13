<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Category;
use App\Models\Product;
use App\Models\RbacAuditLog;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class RbacAccessManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_access_management_console_while_editor_is_denied(): void
    {
        $this->seed(RbacSeeder::class);

        $admin = User::factory()->create();
        $editor = User::factory()->editor()->create();

        $this->actingAs($admin)
            ->get(route('admin.access.index'))
            ->assertOk()
            ->assertSee('Tài khoản quản trị & Biên tập', false)
            ->assertSee('Tạo tài khoản CMS mới')
            ->assertSee('Nhật ký thay đổi phân quyền')
            ->assertSee('Phân quyền');

        $this->actingAs($editor)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee(route('admin.access.index'), false);

        $this->actingAs($editor)
            ->get(route('admin.access.index'))
            ->assertForbidden();
    }

    public function test_admin_can_create_cms_user_update_role_and_is_prevented_from_self_demotion(): void
    {
        $this->seed(RbacSeeder::class);

        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->post(route('admin.access.users.store'), [
                'name' => 'Biên tập viên Mới',
                'email' => 'new-editor@hvl99.vn',
                'phone' => '0909888777',
                'role' => UserRole::Editor->value,
                'password' => 'Hvl99Cms2026',
            ])
            ->assertRedirect(route('admin.access.index'));

        $createdUser = User::query()->where('email', 'new-editor@hvl99.vn')->firstOrFail();
        $this->assertTrue($createdUser->hasRole(UserRole::Editor));
        $this->assertTrue(Hash::check('Hvl99Cms2026', $createdUser->password));
        $this->assertDatabaseHas('rbac_audit_logs', [
            'actor_id' => $admin->id,
            'target_user_id' => $createdUser->id,
            'action' => 'user.created',
        ]);

        // Promote user from Editor to Admin
        $this->actingAs($admin)
            ->patch(route('admin.access.users.role', $createdUser), [
                'role' => UserRole::Admin->value,
            ])
            ->assertRedirect(route('admin.access.index'));

        $this->assertTrue($createdUser->fresh()->hasRole(UserRole::Admin));
        $this->assertDatabaseHas('rbac_audit_logs', [
            'actor_id' => $admin->id,
            'target_user_id' => $createdUser->id,
            'action' => 'user.role_updated',
        ]);

        // Admin cannot self-demote via Web or API
        $this->actingAs($admin)
            ->patch(route('admin.access.users.role', $admin), [
                'role' => UserRole::Editor->value,
            ])
            ->assertRedirect(route('admin.access.index'))
            ->assertSessionHas('error');

        $this->assertTrue($admin->fresh()->hasRole(UserRole::Admin));
    }

    public function test_admin_can_dynamically_update_editor_permissions_and_changes_take_effect_immediately(): void
    {
        $this->seed(RbacSeeder::class);

        $admin = User::factory()->create();
        $editor = User::factory()->editor()->create();
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);
        $editorRole = Role::query()->where('name', UserRole::Editor->value)->firstOrFail();

        // Initially Editor cannot delete products
        Sanctum::actingAs($editor);
        $this->deleteJson("/api/v1/admin/products/{$product->id}")->assertForbidden();

        // Admin grants products.delete to Editor dynamically via Web
        $newEditorPermissions = array_merge(UserRole::Editor->permissionCodes(), ['products.delete']);

        $this->actingAs($admin)
            ->put(route('admin.access.roles.permissions', $editorRole), [
                'permissions' => $newEditorPermissions,
            ])
            ->assertRedirect(route('admin.access.index'));

        $this->assertDatabaseHas('rbac_audit_logs', [
            'actor_id' => $admin->id,
            'role_id' => $editorRole->id,
            'action' => 'role.permissions_updated',
        ]);

        // Reload Editor to clear in-memory cached permissions and verify immediate access
        $freshEditor = $editor->fresh();
        $this->assertTrue($freshEditor->hasPermission('products.delete'));

        Sanctum::actingAs($freshEditor);
        $this->deleteJson("/api/v1/admin/products/{$product->id}")
            ->assertOk()
            ->assertJsonPath('success', true);
    }

    public function test_access_management_api_enforces_permissions_and_exposes_audit_logs(): void
    {
        $this->seed(RbacSeeder::class);

        $admin = User::factory()->create();
        $editor = User::factory()->editor()->create();
        $adminRole = Role::query()->where('name', UserRole::Admin->value)->firstOrFail();

        // Editor is blocked on all Access Control API endpoints
        Sanctum::actingAs($editor);
        $this->getJson('/api/v1/admin/access/users')->assertForbidden();
        $this->getJson('/api/v1/admin/access/roles')->assertForbidden();
        $this->getJson('/api/v1/admin/access/audit-logs')->assertForbidden();
        $this->postJson('/api/v1/admin/access/users', [])->assertForbidden();

        // Admin can manage users, roles, and read audit logs via API
        Sanctum::actingAs($admin);

        $this->getJson('/api/v1/admin/access/users')
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->postJson('/api/v1/admin/access/users', [
            'name' => 'API Created Editor',
            'email' => 'api-editor@hvl99.vn',
            'role' => UserRole::Editor->value,
            'password' => 'ApiEditor2026',
        ])
            ->assertCreated()
            ->assertJsonPath('data.email', 'api-editor@hvl99.vn')
            ->assertJsonPath('data.role', UserRole::Editor->value);

        // Self-demotion via API returns 422 Unprocessable Entity
        $this->patchJson("/api/v1/admin/access/users/{$admin->id}/role", [
            'role' => UserRole::Editor->value,
        ])->assertUnprocessable();

        // Admin core governance permissions remain locked even if request omits them
        $this->putJson("/api/v1/admin/access/roles/{$adminRole->id}/permissions", [
            'permissions' => ['products.view'],
        ])->assertOk();

        $freshAdmin = $admin->fresh();
        $this->assertTrue($freshAdmin->hasPermission('users.manage'));
        $this->assertTrue($freshAdmin->hasPermission('roles.manage'));
        $this->assertTrue($freshAdmin->hasPermission('dashboard.view'));
        $this->assertTrue($freshAdmin->hasPermission('profile.manage'));

        $this->getJson('/api/v1/admin/access/roles')
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->getJson('/api/v1/admin/access/audit-logs')
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->assertGreaterThanOrEqual(2, RbacAuditLog::query()->count());
    }
}
