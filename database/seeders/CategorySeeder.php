<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Seed the brand showcase product categories and specification templates.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Đồng hồ',
                'slug' => 'dong-ho',
                'description' => 'Bộ sưu tập đồng hồ cơ khí chế tác tinh xảo theo tiêu chuẩn Thụy Sĩ.',
                'is_visible' => true,
                'spec_templates' => ['Bộ máy', 'Kích thước vỏ', 'Chất liệu vỏ', 'Chất liệu dây', 'Chống nước'],
            ],
            [
                'name' => 'Quần áo',
                'slug' => 'quan-ao',
                'description' => 'Trang phục may đo cao cấp với chất liệu sợi tự nhiên và phom dáng cổ điển.',
                'is_visible' => true,
                'spec_templates' => ['Chất liệu', 'Form dáng', 'Kích cỡ', 'Màu sắc', 'Xuất xứ', 'Bảo quản'],
            ],
            [
                'name' => 'Trang sức',
                'slug' => 'trang-suc',
                'description' => 'Trang sức chế tác thủ công từ vàng 18K, bạc 925 và đá quý tuyển chọn.',
                'is_visible' => true,
                'spec_templates' => ['Chất liệu', 'Đá chính', 'Độ tinh khiết', 'Trọng lượng', 'Kích thước', 'Bảo hành'],
            ],
            [
                'name' => 'Phụ kiện thời trang',
                'slug' => 'phu-kien-thoi-trang',
                'description' => 'Túi xách da thủ công, kính mắt titan và phụ kiện hoàn thiện phong cách.',
                'is_visible' => true,
                'spec_templates' => ['Chất liệu', 'Kích thước', 'Màu sắc', 'Phụ kiện đi kèm', 'Xuất xứ'],
            ],
            [
                'name' => 'Quà tặng',
                'slug' => 'qua-tang',
                'description' => 'Bộ hộp quà tặng phiên bản giới hạn dành cho dịp đặc biệt.',
                'is_visible' => false,
                'spec_templates' => [],
            ],
        ];

        foreach ($categories as $item) {
            Category::query()->updateOrCreate(
                ['slug' => $item['slug']],
                $item,
            );
        }
    }
}
