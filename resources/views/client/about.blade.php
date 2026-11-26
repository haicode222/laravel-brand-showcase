@extends('layouts.client')

@section('title', 'Câu chuyện của HVL99 — Showroom Thương Hiệu')

@section('content')
    @php
        $catalogUrl = \Illuminate\Support\Facades\Route::has('client.products.index')
            ? route('client.products.index')
            : url('/products');
    @endphp

    {{-- Dark Hero Banner --}}
    <section class="bg-[#0E0F12] py-20 text-center text-white">
        <div class="mx-auto max-w-[1440px] px-5 sm:px-10 lg:px-20">
            <p class="text-[11px] font-semibold uppercase tracking-[0.25em] text-[#B08D57]">
                VỀ HVL99
            </p>
            <h1 class="mt-3 text-4xl font-bold tracking-tight text-white sm:text-5xl">
                Câu chuyện của HVL99
            </h1>
            <p class="mx-auto mt-4 max-w-xl text-sm leading-relaxed text-[#9A968E] sm:text-base">
                Hơn một thế kỷ theo đuổi sự tinh tế — từ đường kim mũi chỉ, nghề kim hoàn thủ công đến những bộ máy đồng hồ chính xác.
            </p>
        </div>
    </section>

    {{-- Origin Story --}}
    <section class="bg-white py-16">
        <div class="mx-auto grid max-w-[1440px] grid-cols-1 items-center gap-12 px-5 sm:px-10 lg:grid-cols-12 lg:px-20">
            <div class="lg:col-span-6">
                <div class="grid aspect-square grid-cols-2 items-center gap-6 border border-[#E4E1DC] bg-[#F6F4F0] p-8">
                    <img src="{{ asset('image/seed/watch-aurora.svg') }}" alt="Đồng hồ cơ khí HVL99" class="h-full w-full object-contain">
                    <img src="{{ asset('image/seed/bag-heritage.svg') }}" alt="Túi xách da thủ công HVL99" class="h-full w-full object-contain">
                </div>
            </div>

            <div class="lg:col-span-6">
                <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-[#B08D57]">
                    KHỞI NGUỒN
                </p>
                <h2 class="mt-2.5 text-2xl font-bold leading-snug tracking-tight text-[#111111] sm:text-3xl">
                    Từ một xưởng nhỏ đến thương hiệu của sự tinh tế
                </h2>
                <p class="mt-4 text-sm leading-relaxed text-[#4A4742]">
                    HVL99 bắt đầu từ một xưởng chế tác nhỏ năm 1925, nơi những người thợ tin rằng một món đồ đẹp phải bền theo năm tháng. Từ chiếc đồng hồ cơ đầu tiên, thương hiệu dần mở rộng sang quần áo may đo, trang sức và phụ kiện thời trang.
                </p>
                <p class="mt-4 text-sm leading-relaxed text-[#4A4742]">
                    Hôm nay, mỗi sản phẩm HVL99 vẫn được tuyển chọn chất liệu, hoàn thiện thủ công và kiểm định kỹ lưỡng trước khi đến tay khách hàng.
                </p>
            </div>
        </div>
    </section>

    {{-- Brand Stats Band --}}
    <section class="border-y border-[#E4E1DC]/70 bg-[#F6F4F0] py-12">
        <div class="mx-auto grid max-w-[1440px] grid-cols-2 gap-8 px-5 text-center sm:px-10 lg:grid-cols-4 lg:px-20">
            <div>
                <p class="text-3xl font-bold text-[#B08D57]">1925</p>
                <p class="mt-1.5 text-xs text-[#6B6862]">Năm thành lập</p>
            </div>
            <div>
                <p class="text-3xl font-bold text-[#B08D57]">{{ $categories->count() }}</p>
                <p class="mt-1.5 text-xs text-[#6B6862]">Danh mục sản phẩm</p>
            </div>
            <div>
                <p class="text-3xl font-bold text-[#B08D57]">300+</p>
                <p class="mt-1.5 text-xs text-[#6B6862]">Nghệ nhân và thợ thủ công</p>
            </div>
            <div>
                <p class="text-3xl font-bold text-[#B08D57]">40+</p>
                <p class="mt-1.5 text-xs text-[#6B6862]">Quốc gia phân phối</p>
            </div>
        </div>
    </section>

    {{-- Core Values / Craftsmanship --}}
    <section id="nghe-thu-cong" class="bg-white py-16">
        <div class="mx-auto max-w-[1440px] px-5 sm:px-10 lg:px-20">
            <h2 class="text-2xl font-bold tracking-tight text-[#111111]">Giá trị cốt lõi</h2>

            <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-3">
                <div class="border border-[#E4E1DC] bg-white p-7">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-[#F6F4F0] text-[#B08D57]">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z"/>
                        </svg>
                    </div>
                    <h3 class="mt-5 text-base font-semibold text-[#111111]">Nghề thủ công</h3>
                    <p class="mt-2 text-sm leading-relaxed text-[#6B6862]">
                        Mỗi chi tiết đều được hoàn thiện bởi bàn tay nghệ nhân giàu kinh nghiệm.
                    </p>
                </div>

                <div class="border border-[#E4E1DC] bg-white p-7">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-[#F6F4F0] text-[#B08D57]">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7.5 4.5v9L12 21l-7.5-4.5v-9L12 3z"/>
                        </svg>
                    </div>
                    <h3 class="mt-5 text-base font-semibold text-[#111111]">Chất liệu tuyển chọn</h3>
                    <p class="mt-2 text-sm leading-relaxed text-[#6B6862]">
                        Vàng, bạc, len, da và thép được lựa chọn khắt khe từ nguồn cung uy tín.
                    </p>
                </div>

                <div id="cong-nghe" class="border border-[#E4E1DC] bg-white p-7">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-[#F6F4F0] text-[#B08D57]">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="mt-5 text-base font-semibold text-[#111111]">Bền vững &amp; Chính xác</h3>
                    <p class="mt-2 text-sm leading-relaxed text-[#6B6862]">
                        Kết hợp kỹ thuật cơ khí chuẩn xác để tạo nên những tạo tác dùng lâu và hạn chế tác động môi trường.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Heritage Timeline --}}
    <section id="lich-su" class="border-y border-[#E4E1DC]/70 bg-[#F6F4F0] py-16">
        <div class="mx-auto max-w-[1440px] px-5 sm:px-10 lg:px-20">
            <h2 class="text-2xl font-bold tracking-tight text-[#111111]">Chặng đường phát triển</h2>

            <div class="mt-10 grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-4">
                <div class="border-t border-[#D8D4CD] pt-5">
                    <p class="text-2xl font-bold text-[#B08D57]">1925</p>
                    <h3 class="mt-3 text-sm font-semibold text-[#111111]">Xưởng đầu tiên</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-[#6B6862]">
                        Ra mắt những chiếc đồng hồ cơ đầu tiên tại xưởng nhỏ.
                    </p>
                </div>

                <div class="border-t border-[#D8D4CD] pt-5">
                    <p class="text-2xl font-bold text-[#B08D57]">1965</p>
                    <h3 class="mt-3 text-sm font-semibold text-[#111111]">Dòng Heritage</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-[#6B6862]">
                        Giới thiệu dòng đồng hồ biểu tượng, nền tảng của thương hiệu.
                    </p>
                </div>

                <div class="border-t border-[#D8D4CD] pt-5">
                    <p class="text-2xl font-bold text-[#B08D57]">1998</p>
                    <h3 class="mt-3 text-sm font-semibold text-[#111111]">Mở rộng danh mục</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-[#6B6862]">
                        Thêm quần áo, trang sức và phụ kiện thời trang.
                    </p>
                </div>

                <div class="border-t border-[#D8D4CD] pt-5">
                    <p class="text-2xl font-bold text-[#B08D57]">2026</p>
                    <h3 class="mt-3 text-sm font-semibold text-[#111111]">Showroom trực tuyến</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-[#6B6862]">
                        Ra mắt website giới thiệu toàn bộ bộ sưu tập.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Four Categories Showcase --}}
    <section class="bg-white py-16">
        <div class="mx-auto max-w-[1440px] px-5 sm:px-10 lg:px-20">
            <h2 class="text-2xl font-bold tracking-tight text-[#111111]">Bốn danh mục, một phong cách</h2>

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
                        <p class="mt-3.5 text-sm font-semibold text-[#111111] group-hover:text-[#B08D57]">
                            {{ $category->name }}
                        </p>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Bottom Dark CTA --}}
    <section class="bg-[#0E0F12] py-16 text-center text-white">
        <div class="mx-auto max-w-[1440px] px-5 sm:px-10 lg:px-20">
            <h2 class="text-2xl font-bold tracking-tight text-white">Khám phá bộ sưu tập HVL99</h2>
            <a
                href="{{ $catalogUrl }}"
                class="mt-6 inline-flex h-11 items-center justify-center bg-[#B08D57] px-7 text-sm font-medium text-white transition-colors hover:bg-[#9B7A47]"
            >
                Xem tất cả sản phẩm
            </a>
        </div>
    </section>
@endsection
