<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\User;
use App\Services\MediaService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_products_index_filters_by_search_reference_code_and_category(): void
    {
        $admin = User::factory()->create();
        $watchCat = Category::factory()->create(['name' => 'Đồng hồ']);
        $bagCat = Category::factory()->create(['name' => 'Phụ kiện']);

        Product::factory()->create([
            'category_id' => $watchCat->id,
            'name' => 'HVL99 Aurora Automatic 40mm',
            'reference_code' => 'KS-AU001',
        ]);
        Product::factory()->create([
            'category_id' => $bagCat->id,
            'name' => 'Túi Heritage Tote',
            'reference_code' => 'KA-TX301',
        ]);

        $byCode = $this->actingAs($admin)
            ->get(route('admin.products.index', ['search' => 'KS-AU001']));

        $byCode->assertOk()
            ->assertSee('HVL99 Aurora Automatic 40mm')
            ->assertDontSee('Túi Heritage Tote');

        $byCategory = $this->actingAs($admin)
            ->get(route('admin.products.index', ['category_id' => $bagCat->id]));

        $byCategory->assertOk()
            ->assertSee('Túi Heritage Tote')
            ->assertDontSee('HVL99 Aurora Automatic 40mm');
    }

    public function test_products_index_sorts_by_price_ascending_and_descending_and_preserves_query_across_pagination(): void
    {
        $admin = User::factory()->create();
        $category = Category::factory()->create();

        foreach (range(1, 10) as $i) {
            Product::factory()->create([
                'category_id' => $category->id,
                'name' => "Mẫu Trung Bình {$i}",
                'price' => 5000000 + ($i * 100000),
            ]);
        }

        Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Sản Phẩm Giá Rẻ Nhất',
            'price' => 500000,
        ]);

        Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Sản Phẩm Giá Cao Nhất',
            'price' => 99000000,
        ]);

        $ascPage1 = $this->actingAs($admin)
            ->get(route('admin.products.index', ['sort' => 'price_asc']));

        $ascPage1->assertOk()
            ->assertSee('Sản Phẩm Giá Rẻ Nhất')
            ->assertDontSee('Sản Phẩm Giá Cao Nhất')
            ->assertSee('sort=price_asc');

        $ascPage2 = $this->actingAs($admin)
            ->get(route('admin.products.index', ['sort' => 'price_asc', 'page' => 2]));

        $ascPage2->assertOk()
            ->assertSee('Sản Phẩm Giá Cao Nhất')
            ->assertDontSee('Sản Phẩm Giá Rẻ Nhất');

        $descPage1 = $this->actingAs($admin)
            ->get(route('admin.products.index', ['sort' => 'price_desc']));

        $descPage1->assertOk()
            ->assertSee('Sản Phẩm Giá Cao Nhất')
            ->assertDontSee('Sản Phẩm Giá Rẻ Nhất')
            ->assertSee('sort=price_desc');
    }

    public function test_product_upload_succeeds_even_when_uploaded_file_realpath_returns_false(): void
    {
        Storage::fake('public');

        $tempPath = tempnam(sys_get_temp_dir(), 'hvl99-prod-');
        $this->assertNotFalse($tempPath);

        $imageResource = imagecreatetruecolor(20, 20);
        imagepng($imageResource, $tempPath);
        imagedestroy($imageResource);

        $fileWithFalseRealPath = new class($tempPath, 'watch.png', 'image/png', UPLOAD_ERR_OK, true) extends UploadedFile
        {
            public function getRealPath(): string|false
            {
                return false;
            }
        };

        try {
            $path = app(MediaService::class)->uploadImage($fileWithFalseRealPath, 'products');

            $this->assertStringStartsWith('products/', $path);
            Storage::disk('public')->assertExists($path);
        } finally {
            @unlink($tempPath);
        }
    }

    public function test_admin_can_create_product_with_thumbnail_gallery_and_specifications(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create();
        $category = Category::factory()->create(['name' => 'Đồng hồ']);

        $thumbnail = UploadedFile::fake()->image('watch-main.jpg', 600, 600);
        $galleryOne = UploadedFile::fake()->image('watch-side.png', 600, 600);
        $galleryTwo = UploadedFile::fake()->image('watch-back.jpg', 600, 600);

        $response = $this->actingAs($admin)->post(route('admin.products.store'), [
            'category_id' => $category->id,
            'name' => 'HVL99 Aurora Automatic 40mm',
            'slug' => '',
            'reference_code' => 'ks-au001',
            'price' => '28.900.000',
            'summary' => 'Đồng hồ cơ tự động kính sapphire.',
            'description' => 'Mô tả chi tiết đồng hồ HVL99.',
            'is_featured' => '1',
            'thumbnail' => $thumbnail,
            'gallery_images' => [$galleryOne, $galleryTwo],
            'specifications' => [
                ['spec_key' => 'Bộ máy', 'spec_value' => 'Tự động Cal. KA-401'],
                ['spec_key' => 'Kích thước vỏ', 'spec_value' => '40 mm'],
                ['spec_key' => '', 'spec_value' => 'Ignored empty key'],
            ],
        ]);

        $response->assertRedirect(route('admin.products.index'))
            ->assertSessionHas('success', 'Thêm sản phẩm mới thành công.');

        $product = Product::query()->with(['images', 'specifications'])->first();
        $this->assertNotNull($product);
        $this->assertSame('hvl99-aurora-automatic-40mm', $product->slug);
        $this->assertSame('KS-AU001', $product->reference_code);
        $this->assertSame('28900000.00', $product->price);
        $this->assertTrue($product->is_featured);
        $this->assertSame($admin->id, $product->user_id);

        Storage::disk('public')->assertExists($product->thumbnail);
        $this->assertCount(2, $product->images);
        $this->assertSame(1, $product->images[0]->display_order);
        $this->assertSame(2, $product->images[1]->display_order);
        Storage::disk('public')->assertExists($product->images[0]->image_path);
        Storage::disk('public')->assertExists($product->images[1]->image_path);

        $this->assertCount(2, $product->specifications);
        $this->assertSame('Bộ máy', $product->specifications[0]->spec_key);
    }

    public function test_store_product_validates_required_fields_positive_price_and_image_type(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create();
        $category = Category::factory()->create();

        $emptyResponse = $this->actingAs($admin)
            ->from(route('admin.products.create'))
            ->post(route('admin.products.store'), []);

        $emptyResponse->assertRedirect(route('admin.products.create'))
            ->assertSessionHasErrors(['category_id', 'name', 'reference_code', 'price', 'thumbnail']);

        $invalidResponse = $this->actingAs($admin)
            ->from(route('admin.products.create'))
            ->post(route('admin.products.store'), [
                'category_id' => $category->id,
                'name' => 'Sản phẩm lỗi giá',
                'reference_code' => 'ERR-01',
                'price' => '-5000',
                'thumbnail' => UploadedFile::fake()->create('document.pdf', 100, 'application/pdf'),
            ]);

        $invalidResponse->assertRedirect(route('admin.products.create'))
            ->assertSessionHasErrors(['price', 'thumbnail']);
        $this->assertSame('Giá bán sản phẩm phải lớn hơn 0.', session('errors')->first('price'));
    }

    public function test_admin_can_update_product_replace_thumbnail_and_reorder_gallery(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create();
        $category = Category::factory()->create();
        $oldThumb = UploadedFile::fake()->image('old-thumb.jpg')->store('products', 'public');
        $imgOnePath = UploadedFile::fake()->image('g1.jpg')->store('products/gallery', 'public');
        $imgTwoPath = UploadedFile::fake()->image('g2.jpg')->store('products/gallery', 'public');
        $imgThreePath = UploadedFile::fake()->image('g3.jpg')->store('products/gallery', 'public');

        $product = Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Old Name',
            'slug' => 'old-name',
            'reference_code' => 'OLD-01',
            'thumbnail' => $oldThumb,
            'is_featured' => false,
        ]);

        $img1 = ProductImage::factory()->create([
            'product_id' => $product->id,
            'image_path' => $imgOnePath,
            'display_order' => 1,
        ]);
        $img2 = ProductImage::factory()->create([
            'product_id' => $product->id,
            'image_path' => $imgTwoPath,
            'display_order' => 2,
        ]);
        $img3 = ProductImage::factory()->create([
            'product_id' => $product->id,
            'image_path' => $imgThreePath,
            'display_order' => 3,
        ]);

        $newThumb = UploadedFile::fake()->image('new-thumb.jpg');
        $newGallery = UploadedFile::fake()->image('g4.jpg');

        $response = $this->actingAs($admin)->put(route('admin.products.update', $product), [
            'category_id' => $category->id,
            'name' => 'Updated Aurora Watch',
            'slug' => 'updated-aurora-watch',
            'reference_code' => 'NEW-01',
            'price' => '32.000.000',
            'summary' => 'Tóm tắt mới',
            'description' => 'Mô tả mới',
            'is_featured' => '1',
            'thumbnail' => $newThumb,
            'sync_gallery' => '1',
            'existing_image_ids' => [$img3->id, $img1->id], // Reordered, and $img2 removed
            'gallery_images' => [$newGallery],
            'sync_specifications' => '1',
            'specifications' => [
                ['spec_key' => 'Chất liệu', 'spec_value' => 'Titan'],
            ],
        ]);

        $response->assertRedirect(route('admin.products.index'))
            ->assertSessionHas('success', 'Cập nhật sản phẩm thành công.');

        $product->refresh()->load(['images', 'specifications']);
        $this->assertSame('Updated Aurora Watch', $product->name);
        $this->assertSame('NEW-01', $product->reference_code);
        $this->assertTrue($product->is_featured);

        Storage::disk('public')->assertMissing($oldThumb);
        Storage::disk('public')->assertExists($product->thumbnail);

        Storage::disk('public')->assertMissing($imgTwoPath);
        $this->assertModelMissing($img2);

        $this->assertCount(3, $product->images);
        $this->assertSame($img3->id, $product->images[0]->id);
        $this->assertSame(1, $product->images[0]->display_order);
        $this->assertSame($img1->id, $product->images[1]->id);
        $this->assertSame(2, $product->images[1]->display_order);
        $this->assertSame(3, $product->images[2]->display_order);

        $this->assertCount(1, $product->specifications);
        $this->assertSame('Chất liệu', $product->specifications[0]->spec_key);
    }

    public function test_admin_can_toggle_featured_status_for_homepage_pinning(): void
    {
        $admin = User::factory()->create();
        $product = Product::factory()->create(['is_featured' => false]);

        $response = $this->actingAs($admin)
            ->patchJson(route('admin.products.toggle-feature', $product));

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'is_featured' => true,
            ]);

        $this->assertTrue($product->fresh()->is_featured);
    }

    public function test_deleting_product_cascades_related_records_and_cleans_up_files(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create();
        $thumbPath = UploadedFile::fake()->image('thumb.jpg')->store('products', 'public');
        $galleryPath = UploadedFile::fake()->image('gal.jpg')->store('products/gallery', 'public');

        $product = Product::factory()->create(['thumbnail' => $thumbPath]);
        $image = ProductImage::factory()->create([
            'product_id' => $product->id,
            'image_path' => $galleryPath,
        ]);
        $spec = $product->specifications()->create([
            'spec_key' => 'Chất liệu',
            'spec_value' => 'Vàng 18K',
        ]);

        $response = $this->actingAs($admin)->delete(route('admin.products.destroy', $product));

        $response->assertRedirect(route('admin.products.index'))
            ->assertSessionHas('success', 'Xóa sản phẩm thành công.');

        $this->assertModelMissing($product);
        $this->assertModelMissing($image);
        $this->assertModelMissing($spec);
        Storage::disk('public')->assertMissing($thumbPath);
        Storage::disk('public')->assertMissing($galleryPath);
    }

    public function test_create_and_edit_product_forms_render_correctly(): void
    {
        $admin = User::factory()->create();
        $category = Category::factory()->create([
            'name' => 'Đồng hồ',
            'spec_templates' => ['Bộ máy', 'Chống nước'],
        ]);
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'HVL99 Edit Target',
        ]);
        $product->specifications()->create([
            'spec_key' => 'Bộ máy',
            'spec_value' => 'Cal. 401',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.products.create'))
            ->assertOk()
            ->assertSee('Thêm sản phẩm mới')
            ->assertSee('Bộ máy');

        $this->actingAs($admin)
            ->get(route('admin.products.edit', $product))
            ->assertOk()
            ->assertSee('Chỉnh sửa: HVL99 Edit Target')
            ->assertSee('Cal. 401');
    }

    public function test_products_index_paginates_ten_items_per_page(): void
    {
        $admin = User::factory()->create();
        $category = Category::factory()->create();
        Product::factory()->count(12)->create(['category_id' => $category->id]);

        $pageOne = $this->actingAs($admin)->get(route('admin.products.index'));
        $pageOne->assertOk()
            ->assertSee('Hiển thị 1–10 / 12 sản phẩm');

        $pageTwo = $this->actingAs($admin)->get(route('admin.products.index', ['page' => 2]));
        $pageTwo->assertOk()
            ->assertSee('Hiển thị 11–12 / 12 sản phẩm');
    }

    public function test_products_index_escapes_xss_in_product_name(): void
    {
        $admin = User::factory()->create();
        Product::factory()->create([
            'name' => '<script>alert("prod")</script>',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.products.index'));

        $response->assertOk()
            ->assertDontSee('<script>alert("prod")</script>', false)
            ->assertSee('&lt;script&gt;alert(&quot;prod&quot;)&lt;/script&gt;', false);
    }
}
