<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Seed realistic HVL99 catalog products backed by curated studio photography, gallery entries, and specs.
     */
    public function run(): void
    {
        $adminId = User::query()->where('email', 'admin@hvl99.vn')->value('id');
        $categories = Category::query()->get()->keyBy('slug');

        // Remove legacy placeholder SVG products replaced by real product photography
        Product::query()
            ->whereIn('slug', [
                'kinh-mat-aviator-titan',
                'day-chuyen-giot-le-bac-925',
                'ao-blazer-len-milano',
                'tui-xach-da-heritage-tote',
                'nhan-solitaire-vang-18k',
                'ao-so-mi-oxford-linen',
                'ao-khoac-trench-cashmere',
                'lac-tay-tennis-vang-trang',
                'vi-da-calfskin-bifold',
                'hvl99-chronographe-nocturne-41mm',
            ])
            ->delete();

        $products = [
            [
                'category_slug' => 'trang-suc',
                'name' => 'Bộ trang sức Ngọc Lục Bảo Royal Emerald',
                'slug' => 'bo-trang-suc-ngoc-luc-bao-royal-emerald',
                'reference_code' => 'KJ-EM201',
                'price' => 128000000,
                'thumbnail' => 'image/products/bo-trang-suc-ngoc-luc-bao.jpg',
                'summary' => 'Bộ trang sức cao cấp kết hợp ngọc lục bảo giác cắt Emerald cùng kim cương trắng trên nền vàng trắng 18K.',
                'description' => 'Thiết kế dây chuyền hai tầng buông rủ mềm mại đồng điệu cùng nhẫn chủ và vòng tay đính đá ngọc lục bảo thiên nhiên sắc xanh sâu thẳm.',
                'is_featured' => true,
                'days_ago' => 0,
                'specs' => [
                    'Chất liệu' => 'Vàng trắng 18K (Au750)',
                    'Đá chính' => 'Ngọc lục bảo Colombia 6.8 ct & Kim cương tấm',
                    'Độ tinh khiết' => 'VVS1 · Nước E-F',
                    'Trọng lượng' => '38.5 gram (trọn bộ)',
                    'Kích thước' => 'Dây 42 cm · Nhẫn size 12',
                    'Bảo hành' => 'Kiểm định quốc tế GIA & bảo dưỡng trọn đời',
                ],
            ],
            [
                'category_slug' => 'quan-ao',
                'name' => 'Áo blazer nữ len dệt Nâu Xám',
                'slug' => 'ao-blazer-nu-len-det-nau-xam',
                'reference_code' => 'KC-BN101',
                'price' => 6850000,
                'thumbnail' => 'image/products/ao-blazer-nu-nau-xam.jpg',
                'summary' => 'Áo blazer nữ dệt len Merino Ý tông nâu xám thanh lịch với đường cắt vai mềm mại.',
                'description' => 'Phom dáng suông vừa tôn nét phóng khoáng hiện đại, dễ dàng phối cùng quần âu kem và áo sơ mi lụa cho môi trường công sở cao cấp.',
                'is_featured' => true,
                'days_ago' => 1,
                'specs' => [
                    'Chất liệu' => '100% Len Merino Ý cao cấp',
                    'Form dáng' => 'Relaxed Tailored',
                    'Kích cỡ' => 'XS / S / M / L',
                    'Màu sắc' => 'Nâu xám (Taupe)',
                    'Xuất xứ' => 'Việt Nam (Vải nhập khẩu Ý)',
                    'Bảo quản' => 'Giặt khô chuyên dụng',
                ],
            ],
            [
                'category_slug' => 'phu-kien-thoi-trang',
                'name' => 'Túi Tote da bò Đen Khóa Kim Loại',
                'slug' => 'tui-tote-da-bo-den-khoa-kim-loai',
                'reference_code' => 'KA-TT301',
                'price' => 24500000,
                'thumbnail' => 'image/products/tui-tote-da-den-khoa-kim-loai.jpg',
                'summary' => 'Túi tote da bò vân hạt màu đen sang trọng phối lót da vàng olive và khóa cài kim loại.',
                'description' => 'Cấu trúc thân túi rộng rãi đựng vừa laptop 14 inch, hoàn thiện bằng bộ khóa đai mạ vàng champagne và móc thẻ da thủ công.',
                'is_featured' => true,
                'days_ago' => 1,
                'specs' => [
                    'Chất liệu' => 'Da bò vân hạt nguyên tấm lót da cừu',
                    'Kích thước' => '36 x 27 x 14 cm',
                    'Màu sắc' => 'Đen tuyền / Nội thất vàng olive',
                    'Phụ kiện đi kèm' => 'Móc thẻ da đồng bộ, túi dustbag & thẻ bảo hành',
                    'Xuất xứ' => 'Ý',
                ],
            ],
            [
                'category_slug' => 'quan-ao',
                'name' => 'Áo blazer nữ xanh Navy phối thắt lưng',
                'slug' => 'ao-blazer-nu-xanh-navy-phoi-that-lung',
                'reference_code' => 'KC-BN102',
                'price' => 7400000,
                'thumbnail' => 'image/products/ao-blazer-xanh-navy-that-lung.jpg',
                'summary' => 'Áo blazer dáng đứng ve nhọn sắc sảo tông xanh navy đậm kèm thắt lưng da nhấn eo.',
                'description' => 'Chất vải len virgin dày dặn giữ phom vai chuẩn mực, kết hợp thắt lưng khóa kim loại tối màu giúp tôn vóc dáng trang nhã.',
                'is_featured' => true,
                'days_ago' => 2,
                'specs' => [
                    'Chất liệu' => 'Len virgin pha lụa cupro',
                    'Form dáng' => 'Belted Tailored Fit',
                    'Kích cỡ' => 'XS / S / M / L',
                    'Màu sắc' => 'Xanh navy đậm',
                    'Xuất xứ' => 'Ý',
                    'Bảo quản' => 'Giặt khô chuyên dụng, tháo rời thắt lưng',
                ],
            ],
            [
                'category_slug' => 'quan-ao',
                'name' => 'Áo vest nam kẻ caro Xanh Indigo',
                'slug' => 'ao-vest-nam-ke-caro-xanh-indigo',
                'reference_code' => 'KC-VN103',
                'price' => 8900000,
                'thumbnail' => 'image/products/ao-vest-nam-ke-ca-ro-xanh.jpg',
                'summary' => 'Áo vest may đo nam họa tiết caro xanh indigo nổi bật trên nền ghi xám thanh lịch.',
                'description' => 'Thiết kế hai khuy cổ điển với túi ngực cân họa tiết thủ công, mang lại diện mạo lịch lãm cho các buổi gặp gỡ quan trọng.',
                'is_featured' => true,
                'days_ago' => 3,
                'specs' => [
                    'Chất liệu' => 'Wool Super 120s thoáng khí',
                    'Form dáng' => 'Modern Slim Fit',
                    'Kích cỡ' => 'S / M / L / XL',
                    'Màu sắc' => 'Ghi sáng kẻ caro xanh indigo',
                    'Xuất xứ' => 'Việt Nam (May đo bán thủ công)',
                    'Bảo quản' => 'Giặt khô chuyên dụng, treo bằng móc gỗ',
                ],
            ],
            [
                'category_slug' => 'trang-suc',
                'name' => 'Bộ dây chuyền & khuyên tai Kim Cương Halo',
                'slug' => 'bo-day-chuyen-va-khuyen-tai-kim-cuong-halo',
                'reference_code' => 'KJ-HL202',
                'price' => 42500000,
                'thumbnail' => 'image/products/bo-day-chuyen-va-khuyen-tai-kim-cuong.jpg',
                'summary' => 'Bộ dây chuyền và bông tai đính viên chủ Cushion bao quanh bởi viền Halo bắt sáng tối đa.',
                'description' => 'Gia công trên nền vàng trắng 18K phủ rhodium với kỹ thuật nạm chấu siêu nhỏ tạo hiệu ứng phản quang rực rỡ.',
                'is_featured' => true,
                'days_ago' => 4,
                'specs' => [
                    'Chất liệu' => 'Vàng trắng 18K phủ Rhodium',
                    'Đá chính' => 'Kim cương giác cắt Cushion 1.2 ct & viền Halo',
                    'Độ tinh khiết' => 'VVS2 · Nước F',
                    'Trọng lượng' => '9.6 gram',
                    'Kích thước' => 'Dây 40 cm + 5 cm nấc chỉnh',
                    'Bảo hành' => 'Làm sáng & kiểm tra chấu trọn đời',
                ],
            ],
            [
                'category_slug' => 'trang-suc',
                'name' => 'Nhẫn nam Kim Cương Bạch Kim Signet',
                'slug' => 'nhan-nam-kim-cuong-bach-kim-signet',
                'reference_code' => 'KJ-NN204',
                'price' => 64000000,
                'thumbnail' => 'image/products/nhan-kim-cuong-nam.avif',
                'summary' => 'Nhẫn nam bản vuông mạnh mẽ chế tác từ bạch kim Pt950 nạm kín dải kim cương Pavé.',
                'description' => 'Phom nhẫn kiến trúc khối vuông uy nghi kết hợp viên chủ cắt Round nổi bật cùng họa tiết lồng tổ ong thoáng khí bên trong.',
                'is_featured' => true,
                'days_ago' => 5,
                'specs' => [
                    'Chất liệu' => 'Bạch kim Platinum Pt950',
                    'Đá chính' => 'Kim cương chủ 1.05 ct & 34 viên tấm Pavé',
                    'Độ tinh khiết' => 'VVS1 · Nước E',
                    'Trọng lượng' => '13.4 gram',
                    'Kích thước' => 'Size 17 - 22',
                    'Bảo hành' => 'Kiểm định GIA & thu đổi theo chính sách HVL99',
                ],
            ],
            [
                'category_slug' => 'phu-kien-thoi-trang',
                'name' => 'Túi xách công sở da Box Đen Cổ Điển',
                'slug' => 'tui-xach-cong-so-da-box-den-co-dien',
                'reference_code' => 'KA-TD302',
                'price' => 29800000,
                'thumbnail' => 'image/products/tui-xach-da-den.jpg',
                'summary' => 'Túi xách da bê Box Calf đen cấu trúc hộp mềm mại kèm ngăn khóa phụ và lót da màu kem.',
                'description' => 'Thiết kế tối giản vượt thời gian với tay cầm bo tròn chắc chắn, khóa kéo mượt mà và khoang chứa phân chia khoa học.',
                'is_featured' => true,
                'days_ago' => 6,
                'specs' => [
                    'Chất liệu' => 'Da bê Box Calf mịn kết hợp lót da màu kem',
                    'Kích thước' => '34 x 25 x 12 cm',
                    'Màu sắc' => 'Đen cổ điển / Nội thất kem',
                    'Phụ kiện đi kèm' => 'Dây đeo chéo tháo rời & túi bảo quản cotton',
                    'Xuất xứ' => 'Tây Ban Nha',
                ],
            ],
            [
                'category_slug' => 'phu-kien-thoi-trang',
                'name' => 'Túi xách Bowling da Đỏ Ruby',
                'slug' => 'tui-xach-bowling-da-do-ruby',
                'reference_code' => 'KA-TB303',
                'price' => 21900000,
                'thumbnail' => 'image/products/tui-xach-da-do.jpg',
                'summary' => 'Túi xách dáng bowling bo tròn tông đỏ ruby nổi bật với quai cầm tay mảnh mai.',
                'description' => 'Điểm nhấn sắc đỏ quyến rũ trên nền da lộn và da thuộc thảo mộc mịn màng, phù hợp phối cùng trang phục sáng màu.',
                'is_featured' => false,
                'days_ago' => 7,
                'specs' => [
                    'Chất liệu' => 'Da bê lộn & da thuộc thảo mộc cao cấp',
                    'Kích thước' => '30 x 21 x 13 cm',
                    'Màu sắc' => 'Đỏ Ruby',
                    'Phụ kiện đi kèm' => 'Khóa đôi mạ vàng & túi vải dustbag HVL99',
                    'Xuất xứ' => 'Ý',
                ],
            ],
            [
                'category_slug' => 'trang-suc',
                'name' => 'Bộ vòng cổ & lắc tay Kim Cương Gala',
                'slug' => 'bo-vong-co-va-lac-tay-kim-cuong-gala',
                'reference_code' => 'KJ-GL206',
                'price' => 185000000,
                'thumbnail' => 'image/products/vong-co-va-lac-tay-kim-cuong.jpg',
                'summary' => 'Tuyệt tác Haute Joaillerie đính kết hàng trăm viên kim cương giọt lệ ôm sát xương quai xanh.',
                'description' => 'Cấu trúc khớp nối mềm mại uốn lượn theo chuyển động cơ thể đi kèm lắc tay bản lớn đồng bộ dành cho dạ tiệc.',
                'is_featured' => false,
                'days_ago' => 8,
                'specs' => [
                    'Chất liệu' => 'Vàng trắng 18K chế tác Haute Joaillerie',
                    'Đá chính' => 'Kim cương Pear & Marquise tổng 14.5 ct',
                    'Độ tinh khiết' => 'VVS1 · Nước D-E',
                    'Trọng lượng' => '62.0 gram',
                    'Kích thước' => 'Vòng cổ 39 cm · Lắc tay 16.5 cm',
                    'Bảo hành' => 'Bảo dưỡng VIP trọn đời tại boutique',
                ],
            ],
            [
                'category_slug' => 'trang-suc',
                'name' => 'Nhẫn nữ Kim Cương Solitaire Pavé',
                'slug' => 'nhan-nu-kim-cuong-solitaire-pave',
                'reference_code' => 'KJ-NU205',
                'price' => 48900000,
                'thumbnail' => 'image/products/nhan-kim-cuong-nu.avif',
                'summary' => 'Nhẫn nữ Solitaire đính viên chủ nâng cao trên 4 chấu cùng dải kim cương tấm dọc thân nhẫn.',
                'description' => 'Tỷ lệ thanh thoát giúp ngón tay thon dài, kết hợp kỹ thuật nạm đá hai hàng tinh xảo phản chiếu ánh sáng rực rỡ.',
                'is_featured' => false,
                'days_ago' => 9,
                'specs' => [
                    'Chất liệu' => 'Vàng trắng 18K (Au750)',
                    'Đá chính' => 'Kim cương tự nhiên 0.85 ct (Round Brilliant)',
                    'Độ tinh khiết' => 'IF · Nước D',
                    'Trọng lượng' => '3.8 gram',
                    'Kích thước' => 'Size 9 - 15',
                    'Bảo hành' => 'Kiểm định GIA & đánh bóng miễn phí trọn đời',
                ],
            ],
            [
                'category_slug' => 'quan-ao',
                'name' => 'Đầm dạ hội lụa satin Xanh Olive',
                'slug' => 'dam-da-hoi-lua-satin-xanh-olive',
                'reference_code' => 'KC-DL105',
                'price' => 11500000,
                'thumbnail' => 'image/products/vay-lua-xanh-olive.jpg',
                'summary' => 'Đầm dạ hội dáng dài từ lụa tơ tằm xanh olive với kỹ thuật xếp nếp vạt chéo uyển chuyển.',
                'description' => 'Chất lụa satin tự nhiên tạo độ rủ mềm theo từng bước di chuyển, kết hợp dải khăn lụa quấn cổ đậm tính thời trang cao cấp.',
                'is_featured' => false,
                'days_ago' => 10,
                'specs' => [
                    'Chất liệu' => '100% Lụa tơ tằm Satin Mulberry',
                    'Form dáng' => 'Draped Maxi Silhouette',
                    'Kích cỡ' => 'XS / S / M',
                    'Màu sắc' => 'Xanh olive ánh satin',
                    'Xuất xứ' => 'Pháp',
                    'Bảo quản' => 'Giặt tay nhẹ hoặc giặt khô, ủi hơi ở nhiệt độ thấp',
                ],
            ],
            [
                'category_slug' => 'quan-ao',
                'name' => 'Áo vest nam kẻ sọc Nâu Espresso',
                'slug' => 'ao-vest-nam-ke-soc-nau-espresso',
                'reference_code' => 'KC-VN104',
                'price' => 9200000,
                'thumbnail' => 'image/products/ao-vest-nam-ke-nau.jpg',
                'summary' => 'Vest nam cổ điển họa tiết kẻ ô nâu espresso trầm ấm, tôn phong thái điềm đạm lịch lãm.',
                'description' => 'Dệt từ sợi len Anh cao cấp chống nhăn tự nhiên, phù hợp phối cùng quần tây nâu đậm và sơ mi kẻ sọc mảnh.',
                'is_featured' => false,
                'days_ago' => 11,
                'specs' => [
                    'Chất liệu' => '100% Len Anh dệt sọc mịn',
                    'Form dáng' => 'Classic Tailored',
                    'Kích cỡ' => 'S / M / L / XL',
                    'Màu sắc' => 'Nâu espresso kẻ mảnh',
                    'Xuất xứ' => 'Ý',
                    'Bảo quản' => 'Giặt khô chuyên nghiệp',
                ],
            ],
            [
                'category_slug' => 'trang-suc',
                'name' => 'Bộ trang sức Vàng 18K Soleil Heritage',
                'slug' => 'bo-trang-suc-vang-18k-soleil-heritage',
                'reference_code' => 'KJ-SH203',
                'price' => 26800000,
                'thumbnail' => 'image/products/bo-trang-suc-vang-18k.jpg',
                'summary' => 'Bộ dây chuyền mặt mặt trời, khuyên tai lục giác và nhẫn chạm vân búa từ vàng 18K.',
                'description' => 'Lấy cảm hứng từ ánh nắng Địa Trung Hải, mỗi chi tiết đều được hoàn thiện thủ công mang dấu ấn nghệ thuật riêng biệt.',
                'is_featured' => false,
                'days_ago' => 12,
                'specs' => [
                    'Chất liệu' => 'Vàng 18K (Au750) chạm khắc thủ công',
                    'Đá chính' => 'Kim cương tự nhiên 0.35 ct',
                    'Độ tinh khiết' => 'VS1 · Nước G',
                    'Trọng lượng' => '14.2 gram',
                    'Kích thước' => 'Dây 45 cm · Nhẫn size 11 - 15',
                    'Bảo hành' => 'Bảo hành chính hãng HVL99 5 năm',
                ],
            ],
            [
                'category_slug' => 'trang-suc',
                'name' => 'Bộ vòng tay & dây chuyền Vàng Tối Giản',
                'slug' => 'bo-vong-tay-va-day-chuyen-vang-toi-gian',
                'reference_code' => 'KJ-TG207',
                'price' => 19400000,
                'thumbnail' => 'image/products/vong-tay-va-day-chuyen-vang.jpg',
                'summary' => 'Combo vòng cổ bi vàng phối vòng tay cứng bản trơn và đính đá thanh lịch hằng ngày.',
                'description' => 'Thiết kế tối giản cho phép đeo đơn lẻ hoặc layer nhiều lớp cùng lúc, tôn nét hiện đại và tinh tế cho cổ tay.',
                'is_featured' => false,
                'days_ago' => 13,
                'specs' => [
                    'Chất liệu' => 'Vàng 18K đánh bóng gương',
                    'Đá chính' => 'Đính kết kim cương tấm 0.25 ct trên vòng mảnh',
                    'Độ tinh khiết' => 'VS1 · Nước G',
                    'Trọng lượng' => '16.5 gram',
                    'Kích thước' => 'Vòng tay đường kính 58 mm · Dây 40 cm',
                    'Bảo hành' => 'Làm mới & siết khóa miễn phí 5 năm',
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
                'is_featured' => false,
                'days_ago' => 19,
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
                'name' => 'HVL99 Meridian Dress 38mm',
                'slug' => 'hvl99-meridian-dress-38mm',
                'reference_code' => 'KS-ME014',
                'price' => 42500000,
                'thumbnail' => 'image/seed/watch-meridian.svg',
                'summary' => 'Đồng hồ dress watch vỏ mạ vàng 18K thanh mảnh 38mm với mặt số ngà.',
                'description' => 'Mặt số trắng ngà hoàn thiện chải tia cùng cọc số thanh mảnh, phối dây da bê nâu cognac thủ công.',
                'is_featured' => true,
                'days_ago' => 20,
                'specs' => [
                    'Bộ máy' => 'Tự động Cal. HVL-310 (68h trữ cót)',
                    'Kích thước vỏ' => '38 mm · Độ dày 8.6 mm',
                    'Chất liệu vỏ' => 'Thép 316L mạ vàng 18K',
                    'Chất liệu dây' => 'Da bê Ý khâu tay',
                    'Chống nước' => '5 bar (50m)',
                ],
            ],
        ];

        foreach ($products as $index => $item) {
            $category = $categories->get($item['category_slug']);

            if ($category === null) {
                continue;
            }

            $timestamp = now()->subDays($item['days_ago'])->subMinutes($index * 5);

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
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ],
            );

            $product->images()->delete();
            $product->images()->create([
                'image_path' => $item['thumbnail'],
                'display_order' => 1,
            ]);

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
