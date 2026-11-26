<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'HVL99 — Showroom Sản Phẩm Thương Hiệu')</title>
    <link rel="icon" type="image/png" href="{{ asset('image/brand/logo.png') }}">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="{{ asset('assets/js/wishlist.js') }}" defer></script>
</head>
<body class="flex min-h-screen flex-col bg-white text-[#111111] antialiased">
    @php
        $catalogUrl = \Illuminate\Support\Facades\Route::has('client.products.index')
            ? route('client.products.index')
            : url('/products');
        $searchAction = \Illuminate\Support\Facades\Route::has('client.products.search')
            ? route('client.products.search')
            : url('/search');
        $wishlistUrl = \Illuminate\Support\Facades\Route::has('client.wishlist.index')
            ? route('client.wishlist.index')
            : url('/wishlist');
        $aboutUrl = \Illuminate\Support\Facades\Route::has('client.about')
            ? route('client.about')
            : url('/about');
    @endphp

    {{-- Top Navigation Bar --}}
    <header class="sticky top-0 z-40 border-b border-[#E4E1DC] bg-white/95 backdrop-blur-xs">
        <div class="mx-auto flex h-[72px] max-w-[1440px] items-center justify-between px-5 sm:px-10 lg:px-20">
            {{-- Brand Wordmark --}}
            <a href="{{ route('client.home') }}" class="flex items-center gap-3">
                <img
                    src="{{ asset('image/brand/logo.png') }}"
                    alt="HVL99 Logo"
                    class="h-8 w-8 shrink-0 object-cover"
                >
                <span class="text-base font-semibold tracking-[0.28em] text-[#111111]">HVL99</span>
            </a>

            {{-- Center Navigation Links --}}
            <nav aria-label="Điều hướng chính" class="hidden items-center gap-10 text-sm md:flex">
                <a
                    href="{{ $catalogUrl }}"
                    class="transition-colors hover:text-[#B08D57] {{ request()->routeIs('client.products.*') ? 'font-medium text-[#B08D57]' : 'text-[#111111]' }}"
                >
                    Bộ sưu tập
                </a>
                <button
                    type="button"
                    data-toggle-header-search
                    class="transition-colors hover:text-[#B08D57] {{ request()->routeIs('client.products.search') ? 'font-medium text-[#B08D57]' : 'text-[#111111]' }}"
                >
                    Tìm kiếm sản phẩm
                </button>
                <a
                    href="{{ $aboutUrl }}"
                    class="transition-colors hover:text-[#B08D57] {{ request()->routeIs('client.about') ? 'font-medium text-[#B08D57]' : 'text-[#111111]' }}"
                >
                    Tìm hiểu về HVL99
                </a>
            </nav>

            {{-- Right Utilities --}}
            <div class="flex items-center gap-5 text-sm">
                <button
                    type="button"
                    data-toggle-header-search
                    aria-label="Mở thanh tìm kiếm sản phẩm"
                    class="inline-flex h-9 w-9 items-center justify-center text-[#111111] transition-colors hover:text-[#B08D57]"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                    </svg>
                </button>

                <a
                    href="{{ $wishlistUrl }}"
                    class="inline-flex items-center gap-2 text-[#111111] transition-colors hover:text-[#B08D57]"
                >
                    <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
                    </svg>
                    <span>Yêu thích (<span data-wishlist-count>0</span>)</span>
                </a>

                <button
                    type="button"
                    id="client-mobile-menu-toggle"
                    aria-label="Mở menu điều hướng"
                    class="inline-flex h-9 w-9 items-center justify-center border border-[#E4E1DC] text-[#111111] md:hidden"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Expandable Global Search Bar --}}
        <div id="client-header-search-bar" class="hidden border-t border-[#E4E1DC] bg-[#F6F4F0]">
            <div class="mx-auto max-w-[1440px] px-5 py-4 sm:px-10 lg:px-20">
                <form method="GET" action="{{ $searchAction }}" class="flex items-center gap-3">
                    <div class="relative flex-1">
                        <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-[#9A968E]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                        </svg>
                        <input
                            id="client-header-search-input"
                            type="search"
                            name="search"
                            value="{{ request('search', request('keyword')) }}"
                            placeholder="Nhập tên sản phẩm hoặc mã tham chiếu (VD: KS-AU001)..."
                            class="h-11 w-full border border-[#E4E1DC] bg-white pl-10 pr-4 text-sm text-[#111111] placeholder-[#9A968E] focus:border-[#B08D57] focus:outline-none"
                        >
                    </div>
                    <button
                        type="submit"
                        class="h-11 shrink-0 bg-[#B08D57] px-6 text-sm font-medium text-white transition-colors hover:bg-[#9B7A47]"
                    >
                        Tìm kiếm
                    </button>
                </form>
            </div>
        </div>

        {{-- Mobile Navigation Drawer --}}
        <div id="client-mobile-menu" class="hidden border-t border-[#E4E1DC] bg-white md:hidden">
            <nav class="flex flex-col divide-y divide-[#E4E1DC] px-5 py-2 text-sm">
                <a href="{{ $catalogUrl }}" class="py-3 font-medium text-[#111111]">Bộ sưu tập</a>
                <a href="{{ $searchAction }}" class="py-3 text-[#111111]">Tìm kiếm sản phẩm</a>
                <a href="{{ $aboutUrl }}" class="py-3 text-[#111111]">Tìm hiểu về HVL99</a>
                <a href="{{ $wishlistUrl }}" class="py-3 text-[#111111]">
                    Danh sách yêu thích (<span data-wishlist-count>0</span>)
                </a>
            </nav>
        </div>
    </header>

    {{-- Main Page Body --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Dark Brand Footer (#0E0F12) --}}
    <footer class="bg-[#0E0F12] text-white">
        <div class="mx-auto max-w-[1440px] px-5 py-16 sm:px-10 lg:px-20">
            <div class="grid grid-cols-1 gap-10 md:grid-cols-12">
                <div class="md:col-span-5">
                    <a href="{{ route('client.home') }}" class="inline-flex items-center gap-3">
                        <img
                            src="{{ asset('image/brand/logo.png') }}"
                            alt="HVL99 Logo"
                            class="h-8 w-8 object-cover"
                        >
                        <span class="text-base font-semibold tracking-[0.28em] text-white">HVL99</span>
                    </a>
                    <p class="mt-4 max-w-sm text-sm leading-relaxed text-[#9A968E]">
                        Showroom trực tuyến giới thiệu quần áo, trang sức, đồng hồ và phụ kiện thời trang của thương hiệu.
                    </p>
                </div>

                <div class="md:col-span-3">
                    <h3 class="text-xs font-semibold uppercase tracking-[0.18em] text-[#9A968E]">Danh mục</h3>
                    <ul class="mt-4 space-y-2.5 text-sm text-white/85">
                        @forelse ($navCategories as $footerCategory)
                            @php
                                $catLink = \Illuminate\Support\Facades\Route::has('client.products.category')
                                    ? route('client.products.category', $footerCategory->slug)
                                    : url('/category/'.$footerCategory->slug);
                            @endphp
                            <li>
                                <a href="{{ $catLink }}" class="transition-colors hover:text-[#B08D57]">
                                    {{ $footerCategory->name }}
                                </a>
                            </li>
                        @empty
                            <li><a href="{{ $catalogUrl }}" class="hover:text-[#B08D57]">Tất cả sản phẩm</a></li>
                        @endforelse
                    </ul>
                </div>

                <div class="md:col-span-2">
                    <h3 class="text-xs font-semibold uppercase tracking-[0.18em] text-[#9A968E]">Tìm hiểu</h3>
                    <ul class="mt-4 space-y-2.5 text-sm text-white/85">
                        <li><a href="{{ $aboutUrl }}#lich-su" class="transition-colors hover:text-[#B08D57]">Lịch sử</a></li>
                        <li><a href="{{ $aboutUrl }}#nghe-thu-cong" class="transition-colors hover:text-[#B08D57]">Nghề thủ công</a></li>
                        <li><a href="{{ $aboutUrl }}#cong-nghe" class="transition-colors hover:text-[#B08D57]">Công nghệ</a></li>
                        <li><a href="{{ $aboutUrl }}" class="transition-colors hover:text-[#B08D57]">Về HVL99</a></li>
                    </ul>
                </div>

                <div class="md:col-span-2">
                    <h3 class="text-xs font-semibold uppercase tracking-[0.18em] text-[#9A968E]">Hỗ trợ</h3>
                    <ul class="mt-4 space-y-2.5 text-sm text-white/85">
                        <li><a href="{{ $wishlistUrl }}" class="transition-colors hover:text-[#B08D57]">Danh sách yêu thích</a></li>
                        <li><a href="{{ $catalogUrl }}" class="transition-colors hover:text-[#B08D57]">Tra cứu sản phẩm</a></li>
                        <li><a href="{{ route('admin.login') }}" class="transition-colors hover:text-[#B08D57]">Quản trị CMS</a></li>
                    </ul>
                </div>
            </div>

            <div class="mt-12 border-t border-white/10 pt-6 text-xs text-[#73706A]">
                © {{ date('Y') }} HVL99. Website giới thiệu sản phẩm — không hỗ trợ đặt hàng và thanh toán trực tuyến.
            </div>
        </div>
    </footer>

    {{-- Client Toast Container --}}
    <div id="client-toast-container" class="pointer-events-none fixed bottom-6 right-6 z-50 flex w-full max-w-sm flex-col gap-2"></div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const searchBar = document.getElementById('client-header-search-bar');
            const searchInput = document.getElementById('client-header-search-input');
            document.querySelectorAll('[data-toggle-header-search]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    if (!searchBar) {
                        return;
                    }
                    const wasHidden = searchBar.classList.contains('hidden');
                    searchBar.classList.toggle('hidden', !wasHidden);
                    if (wasHidden) {
                        searchInput?.focus();
                    }
                });
            });

            const mobileToggle = document.getElementById('client-mobile-menu-toggle');
            const mobileMenu = document.getElementById('client-mobile-menu');
            mobileToggle?.addEventListener('click', () => {
                mobileMenu?.classList.toggle('hidden');
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
