<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Category;
use App\Models\Permission;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RbacSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class RbacAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_rbac_seeder_and_user_seeder_populate_roles_permissions_and_accounts(): void
    {
        $this->seed([RbacSeeder::class, UserSeeder::class]);

        $this->assertDatabaseHas('roles', ['name' => 'admin']);
        $this->assertDatabaseHas('roles', ['name' => 'editor']);
        $this->assertDatabaseHas('permissions', ['code' => 'products.delete']);
        $this->assertDatabaseHas('permissions', ['code' => 'categories.create']);

        $admin = User::query()->where('email', 'admin@hvl99.vn')->first();
        $editor = User::query()->where('email', 'editor@hvl99.vn')->first();

        $this->assertNotNull($admin);
        $this->assertNotNull($editor);
        $this->assertTrue($admin->hasRole(UserRole::Admin));
        $this->assertTrue($editor->hasRole(UserRole::Editor));
        $this->assertTrue($admin->hasPermission('products.delete'));
        $this->assertFalse($editor->hasPermission('products.delete'));
        $this->assertTrue($editor->hasPermission('products.create'));
    }

    public function test_editor_is_blocked_with_403_from_admin_only_web_actions_and_allowed_on_editorial_actions(): void
    {
        Storage::fake('public');
        $this->seed(RbacSeeder::class);

        $editor = User::factory()->editor()->create();
        $category = Category::factory()->create(['name' => 'Đồng hồ', 'is_visible' => true]);
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'is_featured' => false,
        ]);

        // Allowed: dashboard, categories view/update, products view/create/update/toggle-feature
        $this->actingAs($editor)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($editor)
            ->get(route('admin.categories.index'))
            ->assertOk()
            ->assertDontSee('data-open-create-category', false)
            ->assertDontSee('data-open-delete-modal', false);

        $this->actingAs($editor)
            ->put(route('admin.categories.update', $category), [
                'name' => 'Đồng hồ cao cấp',
                'slug' => '',
                'description' => 'Cập nhật bởi biên tập viên.',
                'is_visible' => '1',
            ])
            ->assertRedirect(route('admin.categories.index'));

        $this->actingAs($editor)
            ->get(route('admin.products.index'))
            ->assertOk()
            ->assertSee('Thêm sản phẩm')
            ->assertDontSee('data-open-delete-modal', false);

        $this->actingAs($editor)
            ->post(route('admin.products.store'), [
                'category_id' => $category->id,
                'name' => 'HVL99 Editor Watch',
                'reference_code' => 'ED-001',
                'price' => '15.000.000',
                'thumbnail' => UploadedFile::fake()->image('watch.jpg'),
            ])
            ->assertRedirect(route('admin.products.index'));

        $this->actingAs($editor)
            ->patch(route('admin.products.toggle-feature', $product))
            ->assertRedirect(route('admin.products.index'));

        // Forbidden (403): category create, toggle visibility, category delete, product delete
        $this->actingAs($editor)
            ->post(route('admin.categories.store'), ['name' => 'Danh mục mới'])
            ->assertForbidden()
            ->assertSee('403 · FORBIDDEN');

        $this->actingAs($editor)
            ->patch(route('admin.categories.toggle-visibility', $category))
            ->assertForbidden();

        $emptyCategory = Category::factory()->create(['name' => 'Trống']);
        $this->actingAs($editor)
            ->delete(route('admin.categories.destroy', $emptyCategory))
            ->assertForbidden();

        $this->actingAs($editor)
            ->delete(route('admin.products.destroy', $product))
            ->assertForbidden();

        $this->assertDatabaseHas('products', ['id' => $product->id]);
        $this->assertDatabaseHas('categories', ['id' => $emptyCategory->id]);
    }

    public function test_editor_is_blocked_with_403_json_on_restricted_admin_api_endpoints(): void
    {
        $this->seed(RbacSeeder::class);

        $editor = User::factory()->editor()->create();
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);

        Sanctum::actingAs($editor);

        $this->getJson('/api/v1/auth/me')
            ->assertOk()
            ->assertJsonPath('data.role', 'editor')
            ->assertJsonPath('data.permissions', $editor->permissionCodes());

        $this->getJson('/api/v1/admin/products')->assertOk();

        $this->postJson('/api/v1/admin/categories', ['name' => 'Blocked'])
            ->assertStatus(403)
            ->assertJson([
                'success' => false,
                'code' => 403,
                'message' => 'Bạn không có quyền thực hiện thao tác này.',
            ]);

        $this->patchJson("/api/v1/admin/categories/{$category->id}/toggle-visibility")
            ->assertStatus(403);

        $this->deleteJson("/api/v1/admin/products/{$product->id}")
            ->assertStatus(403);

        // Allowed for Editor via API
        $this->patchJson("/api/v1/admin/products/{$product->id}/toggle-feature")
            ->assertOk()
            ->assertJsonPath('success', true);
    }

    public function test_granting_permission_in_database_dynamically_unlocks_endpoint_for_editor(): void
    {
        $this->seed(RbacSeeder::class);

        $editor = User::factory()->editor()->create();
        $product = Product::factory()->create();

        $this->actingAs($editor)
            ->delete(route('admin.products.destroy', $product))
            ->assertForbidden();

        $editorRole = Role::query()->where('name', 'editor')->firstOrFail();
        $deletePermission = Permission::query()->where('code', 'products.delete')->firstOrFail();
        $editorRole->permissions()->attach($deletePermission->id);

        // Refresh user instance in request cycle so DB role permissions are evaluated cleanly.
        $freshEditor = $editor->fresh();
        $this->actingAs($freshEditor)
            ->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_api_rate_limiter_returns_429_json_envelope_after_threshold(): void
    {
        $clientServer = ['REMOTE_ADDR' => '203.0.113.99'];

        try {
            for ($i = 0; $i < 60; $i++) {
                $this->withServerVariables($clientServer)
                    ->getJson('/api/v1/categories')
                    ->assertOk();
            }

            $this->withServerVariables($clientServer)
                ->getJson('/api/v1/categories')
                ->assertStatus(429)
                ->assertJson([
                    'success' => false,
                    'code' => 429,
                ]);
        } finally {
            RateLimiter::clear('203.0.113.99');
            Cache::flush();
        }
    }
}
