<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCategoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_categories_index_lists_categories_with_search_and_product_counts(): void
    {
        $admin = User::factory()->create();
        $watchCategory = Category::factory()->create([
            'name' => 'Đồng hồ',
            'slug' => 'dong-ho',
            'spec_templates' => ['Bộ máy', 'Chống nước'],
        ]);
        $bagCategory = Category::factory()->create([
            'name' => 'Túi xách',
            'slug' => 'tui-xach',
        ]);
        Product::factory()->count(2)->create(['category_id' => $watchCategory->id]);

        $response = $this->actingAs($admin)
            ->get(route('admin.categories.index', ['search' => 'Đồng hồ']));

        $response->assertOk()
            ->assertSee('Đồng hồ')
            ->assertSee('Bộ máy · Chống nước')
            ->assertDontSee($bagCategory->name);
    }

    public function test_admin_can_create_category_with_auto_slug_and_spec_templates(): void
    {
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)->post(route('admin.categories.store'), [
            'name' => 'Đồng hồ cao cấp',
            'slug' => '',
            'description' => 'Bộ sưu tập đồng hồ Thụy Sĩ.',
            'is_visible' => '1',
            'spec_templates' => ['Bộ máy', 'Kích thước vỏ', 'Bộ máy'],
        ]);

        $response->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('success', 'Thêm danh mục thành công.');

        $category = Category::query()->where('name', 'Đồng hồ cao cấp')->first();
        $this->assertNotNull($category);
        $this->assertSame('dong-ho-cao-cap', $category->slug);
        $this->assertTrue($category->is_visible);
        $this->assertSame(['Bộ máy', 'Kích thước vỏ'], $category->spec_templates);
    }

    public function test_creating_duplicate_category_name_generates_unique_slug_automatically(): void
    {
        $admin = User::factory()->create();
        Category::factory()->create(['name' => 'Đồng hồ', 'slug' => 'dong-ho']);

        $this->actingAs($admin)->post(route('admin.categories.store'), [
            'name' => 'Đồng hồ',
            'slug' => '',
            'is_visible' => '1',
        ])->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', ['slug' => 'dong-ho-2']);
    }

    public function test_create_category_validates_required_name_and_unique_explicit_slug(): void
    {
        $admin = User::factory()->create();
        Category::factory()->create(['slug' => 'existing-slug']);

        $response = $this->actingAs($admin)
            ->from(route('admin.categories.index'))
            ->post(route('admin.categories.store'), [
                'name' => '',
                'slug' => 'existing-slug',
            ]);

        $response->assertRedirect(route('admin.categories.index'))
            ->assertSessionHasErrors(['name', 'slug']);
        $this->assertSame('Vui lòng nhập tên danh mục.', session('errors')->first('name'));
        $this->assertSame('Slug danh mục này đã tồn tại trong hệ thống.', session('errors')->first('slug'));
    }

    public function test_admin_can_update_category(): void
    {
        $admin = User::factory()->create();
        $category = Category::factory()->create([
            'name' => 'Trang sức',
            'slug' => 'trang-suc',
            'is_visible' => true,
        ]);

        $response = $this->actingAs($admin)->put(route('admin.categories.update', $category), [
            'name' => 'Trang sức Vàng 18K',
            'slug' => 'trang-suc-vang-18k',
            'description' => 'Mô tả cập nhật.',
            'spec_templates' => ['Chất liệu', 'Trọng lượng'],
        ]);

        $response->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('success', 'Cập nhật danh mục thành công.');

        $category->refresh();
        $this->assertSame('Trang sức Vàng 18K', $category->name);
        $this->assertSame('trang-suc-vang-18k', $category->slug);
        $this->assertFalse($category->is_visible);
        $this->assertSame(['Chất liệu', 'Trọng lượng'], $category->spec_templates);
    }

    public function test_admin_can_toggle_category_visibility_via_json(): void
    {
        $admin = User::factory()->create();
        $category = Category::factory()->create(['is_visible' => true]);

        $response = $this->actingAs($admin)
            ->patchJson(route('admin.categories.toggle-visibility', $category));

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'is_visible' => false,
            ]);

        $this->assertFalse($category->fresh()->is_visible);
    }

    public function test_admin_can_delete_empty_category(): void
    {
        $admin = User::factory()->create();
        $category = Category::factory()->create(['name' => 'Quà tặng']);

        $response = $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $category));

        $response->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('success', 'Xóa danh mục thành công.');
        $this->assertModelMissing($category);
    }

    public function test_cannot_delete_category_with_products_under_restrict_constraint(): void
    {
        $admin = User::factory()->create();
        $category = Category::factory()->create(['name' => 'Đồng hồ']);
        Product::factory()->create(['category_id' => $category->id]);

        $htmlResponse = $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $category));

        $htmlResponse->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('error');
        $this->assertModelExists($category);

        $jsonResponse = $this->actingAs($admin)
            ->deleteJson(route('admin.categories.destroy', $category));

        $jsonResponse->assertUnprocessable()
            ->assertJson([
                'success' => false,
                'products_count' => 1,
            ]);
        $this->assertModelExists($category);
    }

    public function test_categories_index_escapes_xss_in_category_name(): void
    {
        $admin = User::factory()->create();
        Category::factory()->create([
            'name' => '<script>alert("xss")</script>',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.categories.index'));

        $response->assertOk()
            ->assertDontSee('<script>alert("xss")</script>', false)
            ->assertSee('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;', false);
    }
}
