<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_lists_only_visible_categories_with_product_counts(): void
    {
        $visible = Category::factory()->create([
            'name' => 'Đồng hồ',
            'slug' => 'dong-ho',
            'is_visible' => true,
            'spec_templates' => ['Bộ máy', 'Chống nước'],
        ]);
        $hidden = Category::factory()->hidden()->create([
            'name' => 'Quà tặng ẩn',
            'slug' => 'qua-tang-an',
        ]);

        Product::factory()->count(3)->create(['category_id' => $visible->id]);
        Product::factory()->create(['category_id' => $hidden->id]);

        $response = $this->getJson('/api/v1/categories');

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'code' => 200,
            ])
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Đồng hồ')
            ->assertJsonPath('data.0.products_count', 3)
            ->assertJsonPath('data.0.spec_templates', ['Bộ máy', 'Chống nước']);
    }

    public function test_api_shows_visible_category_and_returns_404_for_hidden_or_missing(): void
    {
        $visible = Category::factory()->create([
            'name' => 'Trang sức',
            'slug' => 'trang-suc',
            'is_visible' => true,
        ]);
        $hidden = Category::factory()->hidden()->create([
            'slug' => 'hidden-cat',
        ]);

        $this->getJson("/api/v1/categories/{$visible->slug}")
            ->assertOk()
            ->assertJsonPath('data.slug', 'trang-suc');

        $this->getJson("/api/v1/categories/{$hidden->slug}")
            ->assertNotFound()
            ->assertJson([
                'success' => false,
                'code' => 404,
            ]);

        $this->getJson('/api/v1/categories/non-existent')
            ->assertNotFound();
    }
}
