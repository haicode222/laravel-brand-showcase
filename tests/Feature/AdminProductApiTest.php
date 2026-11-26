<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AdminProductApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_api_lists_and_filters_all_products(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $watches = Category::factory()->create(['name' => 'Đồng hồ']);
        $hiddenCat = Category::factory()->hidden()->create(['name' => 'Ẩn']);

        Product::factory()->create([
            'category_id' => $watches->id,
            'name' => 'HVL99 Aurora 40mm',
            'reference_code' => 'KS-AU001',
            'price' => 30000000,
        ]);
        Product::factory()->create([
            'category_id' => $hiddenCat->id,
            'name' => 'Hidden Category Product',
            'price' => 10000000,
        ]);

        $this->getJson('/api/v1/admin/products')
            ->assertOk()
            ->assertJsonPath('meta.total', 2);

        $this->getJson('/api/v1/admin/products?sort=price_asc')
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Hidden Category Product');

        $this->getJson('/api/v1/admin/products?sort=price_desc')
            ->assertOk()
            ->assertJsonPath('data.0.name', 'HVL99 Aurora 40mm');

        $this->getJson('/api/v1/admin/products?category_id='.$watches->id.'&search=KS-AU001')
            ->assertOk()
            ->assertJsonPath('meta.total', 1)
            ->assertJsonPath('data.0.name', 'HVL99 Aurora 40mm');
    }

    public function test_admin_api_can_create_patch_toggle_feature_and_delete_product(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create();
        Sanctum::actingAs($admin);

        $category = Category::factory()->create([
            'name' => 'Đồng hồ',
            'spec_templates' => ['Bộ máy', 'Chống nước'],
        ]);

        $thumbnail = UploadedFile::fake()->image('watch.jpg', 500, 500);
        $gallery = UploadedFile::fake()->image('watch-side.png', 500, 500);

        $createResponse = $this->post('/api/v1/admin/products', [
            'category_id' => $category->id,
            'name' => 'HVL99 Chronographe API',
            'reference_code' => 'KS-API01',
            'price' => '35.500.000',
            'summary' => 'Tóm tắt sản phẩm',
            'is_featured' => '1',
            'thumbnail' => $thumbnail,
            'gallery_images' => [$gallery],
            'specifications' => [
                ['spec_key' => 'Chống nước', 'spec_value' => '10 bar'],
                ['spec_key' => 'Bộ máy', 'spec_value' => 'Cal. HVL-775'],
            ],
        ], ['Accept' => 'application/json']);

        $createResponse->assertCreated()
            ->assertJson([
                'success' => true,
                'code' => 201,
                'data' => [
                    'name' => 'HVL99 Chronographe API',
                    'slug' => 'hvl99-chronographe-api',
                    'reference_code' => 'KS-API01',
                    'is_featured' => true,
                ],
            ])
            ->assertJsonPath('data.specifications.0.spec_key', 'Bộ máy')
            ->assertJsonPath('data.specifications.1.spec_key', 'Chống nước');

        $productId = (int) $createResponse->json('data.id');
        $product = Product::query()->with('images')->findOrFail($productId);
        $thumbPath = $product->thumbnail;
        $galleryPath = $product->images->first()->image_path;
        Storage::disk('public')->assertExists($thumbPath);
        Storage::disk('public')->assertExists($galleryPath);

        // Partial PATCH omitting is_featured preserves is_featured = true.
        $this->patchJson("/api/v1/admin/products/{$productId}", [
            'name' => 'HVL99 Chronographe API v2',
            'price' => 36000000,
        ])->assertOk()
            ->assertJsonPath('data.name', 'HVL99 Chronographe API v2')
            ->assertJsonPath('data.is_featured', true);

        $this->patchJson("/api/v1/admin/products/{$productId}/toggle-feature")
            ->assertOk()
            ->assertJsonPath('data.is_featured', false);

        $this->deleteJson("/api/v1/admin/products/{$productId}")
            ->assertOk()
            ->assertJson(['success' => true, 'code' => 200]);

        $this->assertModelMissing($product);
        Storage::disk('public')->assertMissing($thumbPath);
        Storage::disk('public')->assertMissing($galleryPath);
    }

    public function test_admin_api_returns_404_and_422_envelopes_for_missing_or_invalid_product(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->getJson('/api/v1/admin/products/999999')
            ->assertNotFound()
            ->assertJson(['success' => false, 'code' => 404]);

        $this->postJson('/api/v1/admin/products', [])
            ->assertUnprocessable()
            ->assertJson(['success' => false, 'code' => 422])
            ->assertJsonStructure(['errors' => ['category_id', 'name', 'reference_code', 'price', 'thumbnail']]);
    }
}
