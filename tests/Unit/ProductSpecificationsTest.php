<?php

namespace Tests\Unit;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductSpecification;
use Illuminate\Database\Eloquent\Collection;
use PHPUnit\Framework\TestCase;

class ProductSpecificationsTest extends TestCase
{
    public function test_ordered_specifications_prioritizes_category_template_order_and_appends_extra_specs(): void
    {
        // Arrange
        $category = new Category([
            'name' => 'Đồng hồ',
            'spec_templates' => ['Bộ máy', 'Kích thước vỏ', 'Chống nước'],
        ]);

        $specs = new Collection([
            new ProductSpecification(['spec_key' => 'Xuất xứ', 'spec_value' => 'Thụy Sĩ']),
            new ProductSpecification(['spec_key' => 'chống nước', 'spec_value' => '5 ATM']),
            new ProductSpecification(['spec_key' => 'Bộ máy', 'spec_value' => 'Automatic Cal. H99']),
        ]);

        $product = new Product(['name' => 'HVL99 Aurora']);
        $product->setRelation('category', $category);
        $product->setRelation('specifications', $specs);

        // Act
        $ordered = $product->orderedSpecifications();

        // Assert
        $this->assertSame([
            ['spec_key' => 'Bộ máy', 'spec_value' => 'Automatic Cal. H99'],
            ['spec_key' => 'chống nước', 'spec_value' => '5 ATM'],
            ['spec_key' => 'Xuất xứ', 'spec_value' => 'Thụy Sĩ'],
        ], $ordered);
    }

    public function test_ordered_specifications_uses_placeholder_values_when_product_has_no_specs(): void
    {
        // Arrange
        $category = new Category([
            'name' => 'Trang sức',
            'spec_templates' => ['Chất liệu', 'Đá chính'],
        ]);

        $product = new Product(['name' => 'Nhẫn Solitaire']);
        $product->setRelation('category', $category);
        $product->setRelation('specifications', new Collection);

        // Act
        $ordered = $product->orderedSpecifications();

        // Assert
        $this->assertSame([
            ['spec_key' => 'Chất liệu', 'spec_value' => 'Đang cập nhật'],
            ['spec_key' => 'Đá chính', 'spec_value' => 'Đang cập nhật'],
        ], $ordered);
    }
}
