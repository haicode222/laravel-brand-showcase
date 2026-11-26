<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_products_index_filters_searches_and_paginates_visible_products(): void
    {
        $watches = Category::factory()->create(['name' => 'Đồng hồ', 'is_visible' => true]);
        $hidden = Category::factory()->hidden()->create();

        Product::factory()->create([
            'category_id' => $watches->id,
            'name' => 'HVL99 Aurora 40mm',
            'reference_code' => 'KS-AU001',
            'price' => 28900000,
        ]);
        Product::factory()->create([
            'category_id' => $watches->id,
            'name' => 'HVL99 Meridian 38mm',
            'reference_code' => 'KS-ME014',
            'price' => 42500000,
        ]);
        Product::factory()->create([
            'category_id' => $hidden->id,
            'name' => 'Hidden Aurora Watch',
            'reference_code' => 'KS-AU999',
            'price' => 28900000,
        ]);

        $response = $this->getJson('/api/v1/products?category_id='.$watches->id.'&search=KS-AU001&price_from=20000000&price_to=35000000');

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'code' => 200,
            ])
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'HVL99 Aurora 40mm')
            ->assertJsonPath('meta.total', 1);
    }

    public function test_api_product_detail_returns_nested_images_and_category_ordered_specs(): void
    {
        $category = Category::factory()->create([
            'name' => 'Đồng hồ',
            'is_visible' => true,
            'spec_templates' => ['Bộ máy', 'Kích thước vỏ', 'Chống nước'],
        ]);

        $product = Product::factory()->create([
            'category_id' => $category->id,
            'slug' => 'aurora-40mm',
        ]);

        ProductImage::factory()->create([
            'product_id' => $product->id,
            'image_path' => 'image/seed/watch-meridian.svg',
            'display_order' => 2,
        ]);
        ProductImage::factory()->create([
            'product_id' => $product->id,
            'image_path' => 'image/seed/watch-aurora.svg',
            'display_order' => 1,
        ]);

        // Insert out of template order to confirm category-template ordering.
        $product->specifications()->createMany([
            ['spec_key' => 'Chống nước', 'spec_value' => '10 bar'],
            ['spec_key' => 'Dự trữ cót', 'spec_value' => '70 giờ'],
            ['spec_key' => 'Bộ máy', 'spec_value' => 'Cal. KA-401'],
            ['spec_key' => 'Kích thước vỏ', 'spec_value' => '40 mm'],
        ]);

        $response = $this->getJson('/api/v1/products/aurora-40mm');

        $response->assertOk()
            ->assertJsonPath('data.slug', 'aurora-40mm')
            ->assertJsonPath('data.images.0.display_order', 1)
            ->assertJsonPath('data.images.1.display_order', 2)
            ->assertJsonPath('data.specifications.0.spec_key', 'Bộ máy')
            ->assertJsonPath('data.specifications.1.spec_key', 'Kích thước vỏ')
            ->assertJsonPath('data.specifications.2.spec_key', 'Chống nước')
            ->assertJsonPath('data.specifications.3.spec_key', 'Dự trữ cót');
    }

    public function test_api_product_batch_returns_only_valid_visible_products_for_wishlist(): void
    {
        $visible = Category::factory()->create(['is_visible' => true]);
        $hidden = Category::factory()->hidden()->create();

        $first = Product::factory()->create(['category_id' => $visible->id, 'name' => 'Item One']);
        $second = Product::factory()->create(['category_id' => $visible->id, 'name' => 'Item Two']);
        $hiddenProduct = Product::factory()->create(['category_id' => $hidden->id, 'name' => 'Hidden Item']);

        $response = $this->postJson('/api/v1/products/batch', [
            'ids' => [$second->id, 999999, $hiddenProduct->id, $first->id],
        ]);

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'code' => 200,
            ])
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.id', $second->id)
            ->assertJsonPath('data.1.id', $first->id);
    }

    public function test_api_product_batch_returns_standard_422_error_envelope_for_invalid_payload(): void
    {
        $nonArray = $this->postJson('/api/v1/products/batch', [
            'ids' => 'not-an-array',
        ]);

        $nonArray->assertUnprocessable()
            ->assertJson([
                'success' => false,
                'code' => 422,
                'message' => 'Dữ liệu yêu cầu không hợp lệ',
            ])
            ->assertJsonStructure(['errors' => ['ids']]);

        $negativeId = $this->postJson('/api/v1/products/batch', [
            'ids' => [-5],
        ]);

        $negativeId->assertUnprocessable()
            ->assertJson([
                'success' => false,
                'code' => 422,
            ])
            ->assertJsonStructure(['errors' => ['ids.0']]);
    }
}
