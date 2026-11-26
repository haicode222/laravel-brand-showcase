<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Seed sample luxury HVL99 products, gallery images, and technical specifications.
     */
    public function run(): void
    {
        $adminId = User::query()->where('email', 'admin@hvl99.vn')->value('id');
        $categories = Category::query()->get()->keyBy('slug');

        $products = [
            [
                'category_slug' => 'phu-kien-thoi-trang',
                'name' => 'Kính mát Aviator Titan',
                'slug' => 'kinh-mat-aviator-titan',
                'reference_code' => 'KA-KM302',
                'price' => 4200000,
                'thumbnail' => 'image/seed/sunglasses-aviator.svg',
                'summary' => 'Kính mát gọng titan siêu nhẹ với tròng phân cực chống tia UV400.',
                'description' => 'Thiết kế dáng Aviator kinh điển trên nền hợp kim titan mạ vàng champagne, kết hợp tròng kính phân cực chống chói toàn phần.',
                'is_featured' => true,
                'gallery' => ['image/seed/sunglasses-aviator.svg', 'image/seed/bag-heritage.svg'],
                'specs' => [
                    'Chất liệu' => 'Titanium nguyên khối & tròng Polarized',
                    'Kích thước' => '58 - 14 - 145 mm',
                    'Màu sắc' => 'Đen khói / Vàng champagne',
                    'Phụ kiện đi kèm' => 'Hộp da HVL99, khăn lau microfiber',
                    'Xuất xứ' => 'Ý',
                ],
            ],
            [
                'category_slug' => 'trang-suc',
                'name' => 'Dây chuyền Giọt Lệ Bạc 925',
                'slug' => 'day-chuyen-giot-le-bac-925',
                'reference_code' => 'KJ-DC202',
                'price' => 6900000,
                'thumbnail' => 'image/seed/necklace-teardrop.svg',
                'summary' => 'Mặt dây chuyền giọt lệ chế tác từ bạc 925 phủ rhodium sáng bóng.',
                'description' => 'Đường nét thanh thoát kết hợp kỹ thuật đánh bóng gương thủ công giúp mặt dây chuyền bắt sáng tinh tế dưới mọi góc nhìn.',
                'is_featured' => true,
                'gallery' => ['image/seed/necklace-teardrop.svg', 'image/seed/ring-solitaire.svg'],
                'specs' => [
                    'Chất liệu' => 'Bạc 925 phủ Rhodium',
                    'Đá chính' => 'Thạch anh trắng tự nhiên',
                    'Độ tinh khiết' => 'S925 Standard',
                    'Trọng lượng' => '8.4 gram',
                    'Kích thước' => 'Dây 42 cm + 3 cm nấc chỉnh',
                    'Bảo hành' => 'Làm sáng trọn đời tại boutique',
                ],
            ],
            [
                'category_slug' => 'quan-ao',
                'name' => 'Áo blazer len Milano',
                'slug' => 'ao-blazer-len-milano',
                'reference_code' => 'KC-BZ102',
                'price' => 5600000,
                'thumbnail' => 'image/seed/blazer-milano.svg',
                'summary' => 'Áo blazer dệt len Merino mịn hai hàng khuy kim loại dập nổi HVL99.',
                'description' => 'Phom dáng tailored sắc nét, lớp lót lụa cupro thoáng khí cùng hàng khuy đồng mạ vàng tạo diện mạo lịch lãm.',
                'is_featured' => false,
                'gallery' => ['image/seed/blazer-milano.svg', 'image/seed/shirt-oxford.svg'],
                'specs' => [
                    'Chất liệu' => '100% Len Merino Ý',
                    'Form dáng' => 'Tailored Fit',
                    'Kích cỡ' => 'S / M / L / XL',
                    'Màu sắc' => 'Xanh navy đậm',
                    'Xuất xứ' => 'Việt Nam (Vải nhập khẩu Ý)',
                    'Bảo quản' => 'Giặt khô chuyên dụng',
                ],
            ],
            [
                'category_slug' => 'dong-ho',
                'name' => 'HVL99 Meridian Dress 38mm',
                'slug' => 'hvl99-meridian-dress-38mm',
                'reference_code' => 'KS-ME014',
                'price' => 42500000,
                'thumbnail' => 'image/seed/watch-meridian.svg',
                'summary' => 'Đồng hồ dress watch vỏ mạ vàng 18K thanh mảnh 38mm với mặt số ngà.',
                'description' => 'Mặt số trắng ngà hoàn thiện chải tia cùng cọc số thanh mảnh, phối dây da bê nâu cognac thủ công.',
                'is_featured' => true,
                'gallery' => ['image/seed/watch-meridian.svg', 'image/seed/watch-aurora.svg'],
                'specs' => [
                    'Bộ máy' => 'Tự động Cal. HVL-310 (68h trữ cót)',
                    'Kích thước vỏ' => '38 mm · Độ dày 8.6 mm',
                    'Chất liệu vỏ' => 'Thép 316L mạ vàng 18K',
                    'Chất liệu dây' => 'Da bê Ý khâu tay',
                    'Chống nước' => '5 bar (50m)',
                ],
            ],
            [
                'category_slug' => 'phu-kien-thoi-trang',
                'name' => 'Túi xách da Heritage Tote',
                'slug' => 'tui-xach-da-heritage-tote',
                'reference_code' => 'KA-TX301',
                'price' => 12800000,
                'thumbnail' => 'image/seed/bag-heritage.svg',
                'summary' => 'Túi tote da bò nguyên tấm dập vân hạt phối khóa cài vàng champagne.',
                'description' => 'Cấu trúc đứng phom bền bỉ với ngăn chứa rộng rãi và chi tiết khóa kim loại chế tác riêng cho dòng Heritage.',
                'is_featured' => true,
                'gallery' => ['image/seed/bag-heritage.svg', 'image/seed/sunglasses-aviator.svg'],
                'specs' => [
                    'Chất liệu' => 'Da bò Full-grain thuộc thảo mộc',
                    'Kích thước' => '34 x 26 x 13 cm',
                    'Màu sắc' => 'Nâu Cognac',
                    'Phụ kiện đi kèm' => 'Túi dustbag vải canvas & thẻ bảo hành',
                    'Xuất xứ' => 'Ý',
                ],
            ],
            [
                'category_slug' => 'trang-suc',
                'name' => 'Nhẫn Solitaire Vàng 18K',
                'slug' => 'nhan-solitaire-vang-18k',
                'reference_code' => 'KJ-NH201',
                'price' => 24500000,
                'thumbnail' => 'image/seed/ring-solitaire.svg',
                'summary' => 'Nhẫn Solitaire vàng 18K đính kim cương giác cắt tròn cổ điển.',
                'description' => 'Chấu giữ 6 chân tối ưu ánh sáng phản chiếu vào viên chủ, mang vẻ đẹp vượt thời gian.',
                'is_featured' => false,
                'gallery' => ['image/seed/ring-solitaire.svg', 'image/seed/necklace-teardrop.svg'],
                'specs' => [
                    'Chất liệu' => 'Vàng 18K (Au750)',
                    'Đá chính' => 'Kim cương tự nhiên 0.45 ct',
                    'Độ tinh khiết' => 'VVS1 · Nước F',
                    'Trọng lượng' => '4.2 gram',
                    'Kích thước' => 'Size 10 - 16',
                    'Bảo hành' => 'Kiểm định GIA & bảo hành trọn đời',
                ],
            ],
            [
                'category_slug' => 'quan-ao',
                'name' => 'Áo sơ mi Oxford Linen',
                'slug' => 'ao-so-mi-oxford-linen',
                'reference_code' => 'KC-SM101',
                'price' => 1890000,
                'thumbnail' => 'image/seed/shirt-oxford.svg',
                'summary' => 'Áo sơ mi pha sợi Oxford và Linen thoáng mát, đường may mũi nhỏ tinh tế.',
                'description' => 'Chất liệu dệt chéo giữ phom tốt đồng thời thoáng nhẹ cho khí hậu nhiệt đới, cúc xà cừ tự nhiên.',
                'is_featured' => true,
                'gallery' => ['image/seed/shirt-oxford.svg', 'image/seed/blazer-milano.svg'],
                'specs' => [
                    'Chất liệu' => '65% Cotton Oxford · 35% Linen',
                    'Form dáng' => 'Regular Modern',
                    'Kích cỡ' => 'S / M / L / XL',
                    'Màu sắc' => 'Xanh băng nhạt',
                    'Xuất xứ' => 'Việt Nam',
                    'Bảo quản' => 'Giặt nhẹ nước lạnh, ủi hơi nước',
                ],
            ],
            [
                'category_slug' => 'dong-ho',
                'name' => 'HVL99 Aurora Automatic 40mm',
                'slug' => 'hvl99-aurora-automatic-40mm',
                'reference_code' => 'KS-AU001',
                'price' => 28900000,
                'thumbnail' => 'image/seed/watch-aurora.svg',
                'summary' => 'Mẫu đồng hồ cơ tự động mặt số xanh navy, vỏ thép 316L và kính sapphire.',
                'description' => 'Mẫu đồng hồ cơ tự động với mặt số xanh navy, vỏ thép không gỉ đánh bóng và kính sapphire chống trầy.',
                'is_featured' => true,
                'gallery' => [
                    'image/seed/watch-aurora.svg',
                    'image/seed/watch-meridian.svg',
                    'image/seed/watch-aurora.svg',
                ],
                'specs' => [
                    'Bộ máy' => 'Tự động Cal. KA-401',
                    'Kích thước vỏ' => '40 mm',
                    'Chất liệu vỏ' => 'Thép không gỉ 316L',
                    'Chất liệu dây' => 'Da bê',
                    'Chống nước' => '10 bar',
                ],
            ],
            [
                'category_slug' => 'dong-ho',
                'name' => 'HVL99 Chronographe Nocturne 41mm',
                'slug' => 'hvl99-chronographe-nocturne-41mm',
                'reference_code' => 'KS-CH009',
                'price' => 36400000,
                'thumbnail' => 'image/seed/watch-aurora.svg',
                'summary' => 'Đồng hồ bấm giờ thể thao sang trọng với vành bezel phủ PVD đen.',
                'description' => 'Trang bị cơ chế bấm giờ chính xác 1/5 giây, mặt kính sapphire cong hai mặt phủ chống lóa.',
                'is_featured' => false,
                'gallery' => ['image/seed/watch-aurora.svg'],
                'specs' => [
                    'Bộ máy' => 'Automatic Chronograph Cal. HVL-775',
                    'Kích thước vỏ' => '41 mm',
                    'Chất liệu vỏ' => 'Thép 316L phủ PVD',
                    'Chất liệu dây' => 'Dây da cá sấu đen',
                    'Chống nước' => '10 bar',
                ],
            ],
            [
                'category_slug' => 'quan-ao',
                'name' => 'Áo khoác Trench Cashmere',
                'slug' => 'ao-khoac-trench-cashmere',
                'reference_code' => 'KC-TR108',
                'price' => 9800000,
                'thumbnail' => 'image/seed/blazer-milano.svg',
                'summary' => 'Áo măng tô dáng dài pha cashmere ấm áp và chống gió nhẹ.',
                'description' => 'Thiết kế ve áo cổ điển đi kèm đai thắt lưng cùng chất liệu, tôn dáng thanh lịch mùa thu đông.',
                'is_featured' => false,
                'gallery' => ['image/seed/blazer-milano.svg'],
                'specs' => [
                    'Chất liệu' => '80% Wool · 20% Cashmere',
                    'Form dáng' => 'Relaxed Tailored',
                    'Kích cỡ' => 'S / M / L',
                    'Màu sắc' => 'Than chì',
                    'Xuất xứ' => 'Hàn Quốc',
                    'Bảo quản' => 'Giặt khô chuyên nghiệp',
                ],
            ],
            [
                'category_slug' => 'trang-suc',
                'name' => 'Lắc tay Tennis Vàng Trắng',
                'slug' => 'lac-tay-tennis-vang-trang',
                'reference_code' => 'KJ-LT209',
                'price' => 31500000,
                'thumbnail' => 'image/seed/necklace-teardrop.svg',
                'summary' => 'Lắc tay đính dải đá baguette và round-cut liên hoàn trên nền vàng trắng 18K.',
                'description' => 'Khớp nối mềm mại ôm sát cổ tay, khóa gài ẩn an toàn hai nấc.',
                'is_featured' => true,
                'gallery' => ['image/seed/necklace-teardrop.svg'],
                'specs' => [
                    'Chất liệu' => 'Vàng trắng 18K',
                    'Đá chính' => 'Kim cương nhân tạo Moissanite 3.2 ct',
                    'Độ tinh khiết' => 'VVS1',
                    'Trọng lượng' => '11.8 gram',
                    'Kích thước' => '16.5 cm',
                    'Bảo hành' => 'Bảo hành đá và khóa 5 năm',
                ],
            ],
            [
                'category_slug' => 'phu-kien-thoi-trang',
                'name' => 'Ví da Calfskin Bifold',
                'slug' => 'vi-da-calfskin-bifold',
                'reference_code' => 'KA-VD305',
                'price' => 3900000,
                'thumbnail' => 'image/seed/bag-heritage.svg',
                'summary' => 'Ví gập đôi da bê mịn với 8 khe thẻ và logo dập nhiệt lá vàng.',
                'description' => 'Hoàn thiện cạnh sơn thủ công nhiều lớp, lót vải jacquard dệt monogram HVL99.',
                'is_featured' => false,
                'gallery' => ['image/seed/bag-heritage.svg'],
                'specs' => [
                    'Chất liệu' => 'Da bê Box Calf Pháp',
                    'Kích thước' => '11.5 x 9.2 cm',
                    'Màu sắc' => 'Nâu hạt dẻ',
                    'Phụ kiện đi kèm' => 'Hộp quà cứng & túi vải',
                    'Xuất xứ' => 'Việt Nam',
                ],
            ],
        ];

        foreach ($products as $index => $item) {
            $category = $categories->get($item['category_slug']);

            if ($category === null) {
                continue;
            }

            $product = Product::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'category_id' => $category->id,
                    'user_id' => $adminId,
                    'name' => $item['name'],
                    'reference_code' => $item['reference_code'],
                    'price' => $item['price'],
                    'thumbnail' => $item['thumbnail'],
                    'summary' => $item['summary'],
                    'description' => $item['description'],
                    'is_featured' => $item['is_featured'],
                    'created_at' => now()->subDays(max(0, 11 - $index)),
                    'updated_at' => now()->subDays(max(0, 11 - $index)),
                ],
            );

            $product->images()->delete();
            foreach ($item['gallery'] as $order => $imagePath) {
                $product->images()->create([
                    'image_path' => $imagePath,
                    'display_order' => $order + 1,
                ]);
            }

            $product->specifications()->delete();
            foreach ($item['specs'] as $specKey => $specValue) {
                $product->specifications()->create([
                    'spec_key' => $specKey,
                    'spec_value' => $specValue,
                ]);
            }
        }
    }
}
