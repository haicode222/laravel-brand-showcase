@extends('layouts.client')

@section('title', 'HVL99 — Showroom Sản Phẩm Thương Hiệu')

@section('content')
    @php
        $catalogUrl = \Illuminate\Support\Facades\Route::has('client.products.index')
            ? route('client.products.index')
            : url('/products');
        $aboutUrl = \Illuminate\Support\Facades\Route::has('client.about')
            ? route('client.about')
            : url('/about');
        $categoryIdsBySlug = $categories->pluck('id', 'slug');
        $filteredCatalogUrl = static function (string $slug, array $extra = []) use ($categoryIdsBySlug, $catalogUrl): string {
            $categoryId = $categoryIdsBySlug->get($slug);
            $params = $extra;

            if ($categoryId !== null) {
                $params['categories'] = [$categoryId];
            }

            return $params !== []
                ? route('client.products.index', $params)
                : $catalogUrl;
        };

        $slides = [
            [
                'eyebrow' => 'BỘ SƯU TẬP ĐỒNG HỒ · 2026',
                'title' => 'Đồng hồ cơ khí tinh tuyển.',
                'description' => 'Những cỗ máy Automatic chuẩn xác kết hợp mặt kính sapphire và dây da thủ công đẳng cấp HVL99.',
                'image' => asset('image/hero/hero-watches.webp'),
                'alt' => 'Bộ sưu tập đồng hồ và phụ kiện da HVL99',
                'cta_url' => $filteredCatalogUrl('dong-ho', ['featured' => 1]),
                'cta_label' => 'Khám phá đồng hồ nổi bật',
                'all_url' => $filteredCatalogUrl('dong-ho'),
            ],
            [
                'eyebrow' => 'THỜI TRANG MAY ĐO · 2026',
                'title' => 'Quần áo thanh lịch đương đại.',
                'description' => 'Áo blazer len Merino, sơ mi Oxford và phom dáng chuẩn mực từ chất liệu tự nhiên cao cấp.',
                'image' => asset('image/hero/hero-apparel.webp'),
                'alt' => 'Trang phục may đo cao cấp HVL99',
                'cta_url' => $filteredCatalogUrl('quan-ao', ['sort' => 'newest']),
                'cta_label' => 'Khám phá trang phục mới',
                'all_url' => $filteredCatalogUrl('quan-ao'),
            ],
            [
                'eyebrow' => 'NGHỆ THUẬT KIM HOÀN',
                'title' => 'Trang sức vàng & đá quý.',
                'description' => 'Nhẫn kim cương, chuỗi ngọc trai và trang sức vàng 18K được chế tác thủ công tinh xảo.',
                'image' => asset('image/hero/hero-jewelry.webp'),
                'alt' => 'Bộ sưu tập trang sức HVL99',
                'cta_url' => $filteredCatalogUrl('trang-suc', ['featured' => 1]),
                'cta_label' => 'Khám phá trang sức nổi bật',
                'all_url' => $filteredCatalogUrl('trang-suc'),
            ],
            [
                'eyebrow' => 'PHỤ KIỆN THỜI TRANG DI SẢN',
                'title' => 'Túi da thuộc & phụ kiện.',
                'description' => 'Túi xách da bò nguyên tấm, ví cầm tay và kính mát titan đồng hành trong mọi hành trình.',
                'image' => asset('image/hero/hero-accessories.webp'),
                'alt' => 'Bộ sưu tập phụ kiện da và kính mát HVL99',
                'cta_url' => $filteredCatalogUrl('phu-kien-thoi-trang', ['sort' => 'newest']),
                'cta_label' => 'Khám phá phụ kiện mới',
                'all_url' => $filteredCatalogUrl('phu-kien-thoi-trang'),
            ],
        ];
    @endphp

    {{-- Hero Editorial Slider --}}
    <section class="relative overflow-hidden bg-[#0E0F12] text-white" aria-label="Trình chiếu bộ sưu tập nổi bật">
        <div id="hero-slider" class="relative min-h-[480px] sm:min-h-[540px]">
            @foreach ($slides as $index => $slide)
                <div
                    data-hero-slide="{{ $index }}"
                    class="absolute inset-0 transition-opacity duration-700 {{ $index === 0 ? 'opacity-100 z-10' : 'opacity-0 z-0 pointer-events-none' }}"
                >
                    <img
                        src="{{ $slide['image'] }}"
                        alt="{{ $slide['alt'] }}"
                        class="absolute inset-0 h-full w-full object-cover object-right opacity-85"
                    >
                    <div class="absolute inset-0 bg-gradient-to-r from-[#0E0F12] via-[#0E0F12]/85 to-[#0E0F12]/20"></div>

                    <div class="relative z-10 mx-auto flex h-full max-w-[1440px] items-center px-5 py-16 sm:px-16 lg:px-20">
                        <div class="max-w-lg">
                            <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-[#B08D57]">
                                {{ $slide['eyebrow'] }}
                            </p>
                            @if ($index === 0)
                                <h1 class="mt-3 text-4xl font-bold leading-[1.12] tracking-tight text-white sm:text-5xl">
                                    {{ $slide['title'] }}
                                </h1>
                            @else
                                <h2 class="mt-3 text-4xl font-bold leading-[1.12] tracking-tight text-white sm:text-5xl">
                                    {{ $slide['title'] }}
                                </h2>
                            @endif
                            <p class="mt-4 text-sm leading-relaxed text-[#D0CEC8] sm:text-base">
                                {{ $slide['description'] }}
                            </p>

                            <div class="mt-8 flex flex-wrap items-center gap-3">
                                <a
                                    href="{{ $slide['cta_url'] }}"
                                    class="inline-flex h-11 items-center justify-center bg-[#B08D57] px-6 text-sm font-medium text-white transition-colors hover:bg-[#9B7A47]"
                                >
                                    {{ $slide['cta_label'] }}
                                </a>
                                <a
                                    href="{{ $slide['all_url'] }}"
                                    class="inline-flex h-11 items-center justify-center border border-white/40 px-6 text-sm font-medium text-white transition-colors hover:border-white hover:bg-white/5"
                                >
                                    Xem tất cả sản phẩm
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            {{-- Prev / Next Slider Controls --}}
            <button
                type="button"
                id="hero-prev-btn"
                aria-label="Slide trước"
                class="absolute left-4 top-1/2 z-20 hidden h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full border border-white/25 bg-[#0E0F12]/60 text-white transition-colors hover:border-white sm:inline-flex"
            >
                ‹
            </button>
            <button
                type="button"
                id="hero-next-btn"
                aria-label="Slide tiếp theo"
                class="absolute right-4 top-1/2 z-20 hidden h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full border border-white/25 bg-[#0E0F12]/60 text-white transition-colors hover:border-white sm:inline-flex"
            >
                ›
            </button>

            {{-- Slider Dots --}}
            <div class="absolute bottom-6 left-0 right-0 z-20">
                <div class="mx-auto flex max-w-[1440px] items-center gap-2 px-5 sm:px-10 lg:px-20">
                    @foreach ($slides as $index => $slide)
                        <button
                            type="button"
                            data-hero-dot="{{ $index }}"
                            aria-label="Chuyển tới slide {{ $index + 1 }}"
                            class="h-[3px] transition-all {{ $index === 0 ? 'w-7 bg-[#B08D57]' : 'w-4 bg-white/30 hover:bg-white/60' }}"
                        ></button>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Featured Products Section --}}
    <section id="featured-products" class="bg-white py-16">
        <div class="mx-auto max-w-[1440px] px-5 sm:px-10 lg:px-20">
            <div class="flex items-end justify-between gap-4">
                <h2 class="text-2xl font-bold tracking-tight text-[#111111]">Sản phẩm nổi bật</h2>
                <a
                    href="{{ $catalogUrl }}"
                    class="text-sm font-medium text-[#111111] transition-colors hover:text-[#B08D57]"
                >
                    Xem tất cả sản phẩm →
                </a>
            </div>

            @if ($featuredProducts->isEmpty())
                <div class="mt-8 border border-[#E4E1DC] bg-[#F6F4F0] px-6 py-12 text-center text-sm text-[#6B6862]">
                    Hiện chưa có sản phẩm nổi bật nào được ghim lên trang chủ.
                </div>
            @else
                <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($featuredProducts as $product)
                        <x-client.product-card :product="$product" />
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- Quick Category Pills --}}
    <section class="border-y border-[#E4E1DC]/70 bg-[#F6F4F0] py-12">
        <div class="mx-auto max-w-[1440px] px-5 sm:px-10 lg:px-20">
            <h2 class="text-xl font-bold tracking-tight text-[#111111]">Phân loại</h2>
            <div class="mt-5 flex flex-wrap items-center gap-3">
                @foreach ($categories as $category)
                    @php
                        $catUrl = \Illuminate\Support\Facades\Route::has('client.products.category')
                            ? route('client.products.category', $category->slug)
                            : url('/category/'.$category->slug);
                    @endphp
                    <a
                        href="{{ $catUrl }}"
                        class="inline-flex items-center rounded-full border border-[#E4E1DC] bg-white px-5 py-2 text-sm text-[#111111] transition-colors hover:border-[#111111]"
                    >
                        {{ $category->name }}
                    </a>
                @endforeach

                <a
                    href="{{ $catalogUrl }}?sort=newest"
                    class="inline-flex items-center rounded-full border border-[#E4E1DC] bg-white px-5 py-2 text-sm text-[#111111] transition-colors hover:border-[#111111]"
                >
                    Sản phẩm mới
                </a>
                <a
                    href="{{ $catalogUrl }}?featured=1"
                    class="inline-flex items-center rounded-full border border-[#E4E1DC] bg-white px-5 py-2 text-sm text-[#111111] transition-colors hover:border-[#111111]"
                >
                    Tuyển chọn tiêu biểu
                </a>
                <a
                    href="{{ $catalogUrl }}?sort=price_asc"
                    class="inline-flex items-center rounded-full border border-[#E4E1DC] bg-white px-5 py-2 text-sm text-[#111111] transition-colors hover:border-[#111111]"
                >
                    Giá từ thấp đến cao
                </a>
            </div>
        </div>
    </section>

    {{-- Browse by Category Cards --}}
    <section class="bg-white py-16">
        <div class="mx-auto max-w-[1440px] px-5 sm:px-10 lg:px-20">
            <h2 class="text-2xl font-bold tracking-tight text-[#111111]">Mua sắm theo danh mục</h2>

            <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($categories as $category)
                    @php
                        $catUrl = \Illuminate\Support\Facades\Route::has('client.products.category')
                            ? route('client.products.category', $category->slug)
                            : url('/category/'.$category->slug);
                    @endphp
                    <a href="{{ $catUrl }}" class="group flex flex-col">
                        <div class="aspect-square overflow-hidden border border-[#E4E1DC]/60 bg-[#F6F4F0]">
                            <img
                                src="{{ $categoryCovers[$category->id] ?? asset('image/seed/watch-aurora.svg') }}"
                                alt="{{ $category->name }}"
                                loading="lazy"
                                class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-[1.03]"
                            >
                        </div>
                        <h3 class="mt-4 text-base font-semibold text-[#111111] transition-colors group-hover:text-[#B08D57]">
                            {{ $category->name }}
                        </h3>
                        <p class="mt-1 text-sm text-[#6B6862]">
                            Xem danh mục →
                        </p>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Brand Heritage Teaser --}}
    <section class="bg-[#F6F4F0] py-16">
        <div class="mx-auto grid max-w-[1440px] grid-cols-1 items-center gap-12 px-5 sm:px-10 lg:grid-cols-12 lg:px-20">
            <div class="lg:col-span-6">
                <div class="aspect-[4/3] overflow-hidden border border-[#E4E1DC] bg-white">
                    <img
                        src="{{ asset('image/seed/watch-meridian.svg') }}"
                        alt="Nghệ thuật chế tác đồng hồ HVL99"
                        class="h-full w-full object-cover"
                    >
                </div>
            </div>

            <div class="lg:col-span-6">
                <h2 class="text-2xl font-bold tracking-tight text-[#111111] sm:text-3xl">
                    Tìm hiểu về HVL99
                </h2>
                <p class="mt-3 text-sm leading-relaxed text-[#6B6862]">
                    Hơn một thế kỷ theo đuổi sự tinh tế — từ đường kim mũi chỉ, nghề kim hoàn thủ công đến những bộ máy đồng hồ chính xác.
                </p>

                <div class="mt-7 divide-y divide-[#E4E1DC] border-y border-[#E4E1DC]">
                    <a href="{{ $aboutUrl }}#lich-su" class="group flex items-center justify-between py-4 text-sm">
                        <span class="flex items-center gap-5">
                            <span class="text-xs font-medium text-[#9A968E]">01</span>
                            <span class="font-medium text-[#111111] group-hover:text-[#B08D57]">Lịch sử</span>
                        </span>
                        <span class="text-[#6B6862] transition-transform group-hover:translate-x-1">→</span>
                    </a>
                    <a href="{{ $aboutUrl }}#nghe-thu-cong" class="group flex items-center justify-between py-4 text-sm">
                        <span class="flex items-center gap-5">
                            <span class="text-xs font-medium text-[#9A968E]">02</span>
                            <span class="font-medium text-[#111111] group-hover:text-[#B08D57]">Nghề thủ công</span>
                        </span>
                        <span class="text-[#6B6862] transition-transform group-hover:translate-x-1">→</span>
                    </a>
                    <a href="{{ $aboutUrl }}#cong-nghe" class="group flex items-center justify-between py-4 text-sm">
                        <span class="flex items-center gap-5">
                            <span class="text-xs font-medium text-[#9A968E]">03</span>
                            <span class="font-medium text-[#111111] group-hover:text-[#B08D57]">Công nghệ</span>
                        </span>
                        <span class="text-[#6B6862] transition-transform group-hover:translate-x-1">→</span>
                    </a>
                </div>

                <a
                    href="{{ $aboutUrl }}"
                    class="mt-7 inline-flex h-10 items-center justify-center border border-[#111111] bg-white px-6 text-sm font-medium text-[#111111] transition-colors hover:bg-[#111111] hover:text-white"
                >
                    Tìm hiểu thêm
                </a>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const slides = Array.from(document.querySelectorAll('[data-hero-slide]'));
            const dots = Array.from(document.querySelectorAll('[data-hero-dot]'));
            const prevBtn = document.getElementById('hero-prev-btn');
            const nextBtn = document.getElementById('hero-next-btn');

            if (slides.length <= 1) {
                return;
            }

            let activeIndex = 0;

            const renderSlide = (nextIndex) => {
                activeIndex = (nextIndex + slides.length) % slides.length;

                slides.forEach((slide, idx) => {
                    const isActive = idx === activeIndex;
                    slide.classList.toggle('opacity-100', isActive);
                    slide.classList.toggle('z-10', isActive);
                    slide.classList.toggle('opacity-0', !isActive);
                    slide.classList.toggle('z-0', !isActive);
                    slide.classList.toggle('pointer-events-none', !isActive);
                });

                dots.forEach((dot, idx) => {
                    const isActive = idx === activeIndex;
                    dot.classList.toggle('w-7', isActive);
                    dot.classList.toggle('bg-[#B08D57]', isActive);
                    dot.classList.toggle('w-4', !isActive);
                    dot.classList.toggle('bg-white/30', !isActive);
                });
            };

            prevBtn?.addEventListener('click', () => renderSlide(activeIndex - 1));
            nextBtn?.addEventListener('click', () => renderSlide(activeIndex + 1));
            dots.forEach((dot) => {
                dot.addEventListener('click', () => {
                    renderSlide(Number(dot.getAttribute('data-hero-dot') || 0));
                });
            });

            window.setInterval(() => renderSlide(activeIndex + 1), 6500);
        });
    </script>
@endpush
