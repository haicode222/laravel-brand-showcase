<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AdminCategoryApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_api_lists_both_visible_and_hidden_categories_with_counts(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $visible = Category::factory()->create(['name' => 'Đồng hồ', 'is_visible' => true]);
        Category::factory()->hidden()->create(['name' => 'Quà tặng ẩn']);
        Product::factory()->count(2)->create(['category_id' => $visible->id]);

        $response = $this->getJson('/api/v1/admin/categories');

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'code' => 200,
                'meta' => ['total' => 2],
            ])
            ->assertJsonCount(2, 'data');
    }

    public function test_admin_api_can_create_partial_patch_toggle_and_delete_category(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $createResponse = $this->postJson('/api/v1/admin/categories', [
            'name' => 'Phụ kiện da',
            'description' => 'Túi và ví da cao cấp',
            'is_visible' => true,
            'spec_templates' => ['Chất liệu', 'Kích thước'],
        ]);

        $createResponse->assertCreated()
            ->assertJson([
                'success' => true,
                'code' => 201,
                'data' => [
                    'name' => 'Phụ kiện da',
                    'slug' => 'phu-kien-da',
                    'is_visible' => true,
                    'spec_templates' => ['Chất liệu', 'Kích thước'],
                ],
            ]);

        $categoryId = (int) $createResponse->json('data.id');

        // Partial PATCH omitting is_visible should preserve is_visible = true.
        $patchResponse = $this->patchJson("/api/v1/admin/categories/{$categoryId}", [
            'name' => 'Phụ kiện cao cấp',
        ]);

        $patchResponse->assertOk()
            ->assertJsonPath('data.name', 'Phụ kiện cao cấp')
            ->assertJsonPath('data.slug', 'phu-kien-cao-cap')
            ->assertJsonPath('data.is_visible', true);

        $this->patchJson("/api/v1/admin/categories/{$categoryId}/toggle-visibility")
            ->assertOk()
            ->assertJsonPath('data.is_visible', false);

        $this->deleteJson("/api/v1/admin/categories/{$categoryId}")
            ->assertOk()
            ->assertJson(['success' => true, 'code' => 200]);

        $this->assertDatabaseMissing('categories', ['id' => $categoryId]);
    }

    public function test_admin_api_blocks_deleting_category_with_products_and_returns_404_when_missing(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $category = Category::factory()->create(['name' => 'Đồng hồ']);
        Product::factory()->create(['category_id' => $category->id]);

        $this->deleteJson("/api/v1/admin/categories/{$category->id}")
            ->assertUnprocessable()
            ->assertJson([
                'success' => false,
                'code' => 422,
            ])
            ->assertJsonStructure(['errors' => ['category']]);

        $this->assertModelExists($category);

        $this->getJson('/api/v1/admin/categories/999999')
            ->assertNotFound()
            ->assertJson(['success' => false, 'code' => 404]);
    }
}
