<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClientHomeTest extends TestCase
{
    use RefreshDatabase;

    public function test_root_url_renders_guest_homepage_with_featured_products_and_visible_categories(): void
    {
        $watches = Category::factory()->create([
            'name' => 'Đồng hồ',
            'slug' => 'dong-ho',
            'is_visible' => true,
        ]);
        $hiddenCategory = Category::factory()->hidden()->create([
            'name' => 'Danh mục đang ẩn',
        ]);

        $featured = Product::factory()->featured()->create([
            'category_id' => $watches->id,
            'name' => 'HVL99 Aurora Automatic 40mm',
            'reference_code' => 'KS-AU001',
        ]);
        $regular = Product::factory()->create([
            'category_id' => $watches->id,
            'name' => 'Unpinned Regular Watch',
            'is_featured' => false,
        ]);
        $hiddenProduct = Product::factory()->featured()->create([
            'category_id' => $hiddenCategory->id,
            'name' => 'Hidden Category Watch',
        ]);

        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Đồng hồ cơ khí tinh tuyển.')
            ->assertSee('Quần áo thanh lịch đương đại.')
            ->assertSee('Trang sức vàng & đá quý.')
            ->assertSee('Túi da thuộc & phụ kiện.')
            ->assertSee('absolute inset-0 h-full w-full object-cover', false)
            ->assertSee(route('client.products.index', ['categories' => [$watches->id]]))
            ->assertSee('Sản phẩm nổi bật')
            ->assertSee('Mua sắm theo danh mục')
            ->assertSee($featured->name)
            ->assertSee('Đồng hồ')
            ->assertDontSee($regular->name)
            ->assertDontSee($hiddenCategory->name)
            ->assertDontSee($hiddenProduct->name)
            ->assertDontSee('Quản trị CMS')
            ->assertDontSee(route('admin.login'));
    }

    public function test_about_page_renders_brand_story_and_visible_category_stats(): void
    {
        Category::factory()->count(3)->create(['is_visible' => true]);
        Category::factory()->hidden()->create(['name' => 'Ẩn']);

        $response = $this->get(route('client.about'));

        $response->assertOk()
            ->assertSee('Câu chuyện của HVL99')
            ->assertSee('Chặng đường phát triển')
            ->assertDontSee('Ẩn');
    }
}
