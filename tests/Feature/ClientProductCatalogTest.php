<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClientProductCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_paginates_twelve_products_per_page_and_hides_hidden_categories(): void
    {
        $visible = Category::factory()->create(['name' => 'Đồng hồ', 'is_visible' => true]);
        $hidden = Category::factory()->hidden()->create(['name' => 'Danh mục ẩn']);

        Product::factory()->count(14)->create(['category_id' => $visible->id]);
        Product::factory()->create(['category_id' => $hidden->id, 'name' => 'Secret Product']);

        $pageOne = $this->get(route('client.products.index'));
        $pageOne->assertOk()
            ->assertSee('Hiển thị 1–12 / 14 sản phẩm')
            ->assertDontSee('Secret Product')
            ->assertDontSee('Danh mục ẩn');

        $pageTwo = $this->get(route('client.products.index', ['page' => 2]));
        $pageTwo->assertOk()
            ->assertSee('Hiển thị 13–14 / 14 sản phẩm');
    }

    public function test_category_route_filters_products_and_returns_404_for_hidden_category(): void
    {
        $watches = Category::factory()->create(['name' => 'Đồng hồ', 'slug' => 'dong-ho', 'is_visible' => true]);
        $jewelry = Category::factory()->create(['name' => 'Trang sức', 'slug' => 'trang-suc', 'is_visible' => true]);
        $hidden = Category::factory()->hidden()->create(['slug' => 'an-di']);

        Product::factory()->create(['category_id' => $watches->id, 'name' => 'Watch Alpha']);
        Product::factory()->create(['category_id' => $jewelry->id, 'name' => 'Ring Beta']);

        $this->get(route('client.products.category', 'dong-ho'))
            ->assertOk()
            ->assertSee('Watch Alpha')
            ->assertDontSee('Ring Beta');

        $this->get(route('client.products.category', $hidden->slug))
            ->assertNotFound();
    }

    public function test_search_matches_name_and_reference_code_and_warns_on_empty_query(): void
    {
        $category = Category::factory()->create(['is_visible' => true]);
        Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'HVL99 Aurora 40mm',
            'reference_code' => 'KS-AU001',
        ]);
        Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Áo blazer len Milano',
            'reference_code' => 'KC-BZ102',
        ]);

        $this->get(route('client.products.search', ['search' => 'KS-AU001']))
            ->assertOk()
            ->assertSee('HVL99 Aurora 40mm')
            ->assertDontSee('Áo blazer len Milano');

        $this->get(route('client.products.search', ['search' => '']))
            ->assertOk()
            ->assertSee('Vui lòng nhập từ khóa tìm kiếm');

        $this->get(route('client.products.search', ['search' => 'KHONG-TON-TAI']))
            ->assertOk()
            ->assertSee('Không tìm thấy sản phẩm phù hợp với từ khóa của bạn.');
    }

    public function test_catalog_filters_by_price_range_and_sorts_accurately(): void
    {
        $category = Category::factory()->create(['is_visible' => true]);

        Product::factory()->create(['category_id' => $category->id, 'name' => 'Cheap Item', 'price' => 1500000]);
        Product::factory()->create(['category_id' => $category->id, 'name' => 'Mid Item', 'price' => 12000000]);
        Product::factory()->create(['category_id' => $category->id, 'name' => 'Expensive Item', 'price' => 45000000]);

        $filtered = $this->get(route('client.products.index', [
            'min_price' => '10.000.000',
            'max_price' => '20.000.000',
        ]));

        $filtered->assertOk()
            ->assertSee('Mid Item')
            ->assertDontSee('Cheap Item')
            ->assertDontSee('Expensive Item');

        $sortedAsc = $this->get(route('client.products.index', ['sort' => 'price_asc']));
        $sortedAsc->assertOk()
            ->assertSeeInOrder(['Cheap Item', 'Mid Item', 'Expensive Item']);

        $sortedDesc = $this->get(route('client.products.index', ['sort' => 'price_desc']));
        $sortedDesc->assertOk()
            ->assertSeeInOrder(['Expensive Item', 'Mid Item', 'Cheap Item']);
    }

    public function test_product_detail_renders_category_specific_specifications_and_gallery(): void
    {
        $watchCat = Category::factory()->create([
            'name' => 'Đồng hồ',
            'slug' => 'dong-ho',
            'is_visible' => true,
            'spec_templates' => ['Bộ máy', 'Kích thước vỏ', 'Chống nước'],
        ]);
        $apparelCat = Category::factory()->create([
            'name' => 'Quần áo',
            'slug' => 'quan-ao',
            'is_visible' => true,
            'spec_templates' => ['Chất liệu', 'Form dáng', 'Bảo quản'],
        ]);

        $watch = Product::factory()->create([
            'category_id' => $watchCat->id,
            'name' => 'HVL99 Aurora Automatic 40mm',
            'slug' => 'hvl99-aurora-40mm',
        ]);
        ProductImage::factory()->create([
            'product_id' => $watch->id,
            'image_path' => 'image/seed/watch-meridian.svg',
            'display_order' => 1,
        ]);
        $watch->specifications()->createMany([
            ['spec_key' => 'Chống nước', 'spec_value' => '10 bar'],
            ['spec_key' => 'Bộ máy', 'spec_value' => 'Cal. KA-401'],
            ['spec_key' => 'Kích thước vỏ', 'spec_value' => '40 mm'],
        ]);

        $shirt = Product::factory()->create([
            'category_id' => $apparelCat->id,
            'name' => 'Áo sơ mi Oxford',
            'slug' => 'ao-so-mi-oxford',
        ]);
        $shirt->specifications()->createMany([
            ['spec_key' => 'Bảo quản', 'spec_value' => 'Giặt nhẹ'],
            ['spec_key' => 'Chất liệu', 'spec_value' => 'Cotton & Linen'],
            ['spec_key' => 'Form dáng', 'spec_value' => 'Regular'],
        ]);

        $this->get(route('client.products.show', $watch->slug))
            ->assertOk()
            ->assertSee('HVL99 Aurora Automatic 40mm')
            ->assertSee('watch-meridian.svg')
            ->assertSeeInOrder(['Bộ máy', 'Kích thước vỏ', 'Chống nước'])
            ->assertDontSee('Form dáng');

        $this->get(route('client.products.show', $shirt->slug))
            ->assertOk()
            ->assertSeeInOrder(['Chất liệu', 'Form dáng', 'Bảo quản'])
            ->assertDontSee('Bộ máy');
    }

    public function test_product_detail_returns_404_when_product_missing_or_category_hidden(): void
    {
        $hiddenCat = Category::factory()->hidden()->create();
        $hiddenProduct = Product::factory()->create([
            'category_id' => $hiddenCat->id,
            'slug' => 'hidden-product',
        ]);

        $this->get(route('client.products.show', $hiddenProduct->slug))
            ->assertNotFound();

        $this->get(route('client.products.show', 'does-not-exist'))
            ->assertNotFound();
    }

    public function test_catalog_preserves_featured_filter_in_search_and_sidebar_forms(): void
    {
        $response = $this->get(route('client.products.index', ['featured' => 1]));

        $response->assertOk()
            ->assertSee('<input type="hidden" name="featured" value="1">', false);
    }
}
