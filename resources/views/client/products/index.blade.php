@extends('layouts.client')

@php
    $pageHeading = $currentCategory?->name ?? 'Tất cả sản phẩm';
    $searchTerm = $filters['search'];
    if ($searchTerm !== '' && $currentCategory === null) {
        $pageHeading = "Kết quả cho “{$searchTerm}”";
    }

    $formAction = $currentCategory !== null
        ? route('client.products.category', $currentCategory->slug)
        : route('client.products.index');
@endphp

@section('title', "{$pageHeading} — HVL99")

@section('content')
    <div class="mx-auto max-w-[1440px] px-5 py-10 sm:px-10 lg:px-20">
        {{-- Breadcrumb --}}
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-[#6B6862]">
            <a href="{{ route('client.home') }}" class="hover:text-[#111111]">Trang chủ</a>
            <span>/</span>
            @if ($currentCategory !== null)
                <a href="{{ route('client.products.index') }}" class="hover:text-[#111111]">Tất cả sản phẩm</a>
                <span>/</span>
                <span class="text-[#111111]">{{ $currentCategory->name }}</span>
            @else
                <span class="text-[#111111]">Tất cả sản phẩm</span>
            @endif
        </nav>

        {{-- Page Title --}}
        <div class="mt-4">
            <h1 class="text-3xl font-bold tracking-tight text-[#111111] sm:text-4xl">
                {{ $pageHeading }}
            </h1>
            <p class="mt-2 text-sm text-[#6B6862]">
                @if ($currentCategory?->description)
                    {{ $currentCategory->description }}
                @else
                    Tra cứu và lọc {{ $products->total() }} sản phẩm theo danh mục, khoảng giá hoặc mã tham chiếu.
                @endif
            </p>
        </div>

        {{-- Search Bar --}}
        <form method="GET" action="{{ route('client.products.search') }}" class="mt-6 flex flex-col gap-3 sm:flex-row">
            @foreach ($filters['categories'] as $selectedId)
                <input type="hidden" name="categories[]" value="{{ $selectedId }}">
            @endforeach
            @if ($filters['min_price'] !== '')
                <input type="hidden" name="min_price" value="{{ $filters['min_price'] }}">
            @endif
            @if ($filters['max_price'] !== '')
                <input type="hidden" name="max_price" value="{{ $filters['max_price'] }}">
            @endif
            @if ($filters['featured'])
                <input type="hidden" name="featured" value="1">
            @endif
            @if ($filters['sort'] !== 'newest')
                <input type="hidden" name="sort" value="{{ $filters['sort'] }}">
            @endif

            <div class="relative flex-1">
                <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-[#9A968E]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                </svg>
                <input
                    type="search"
                    name="search"
                    value="{{ $searchTerm }}"
                    placeholder="Tìm theo tên sản phẩm hoặc mã tham chiếu (VD: KS-AU001)"
                    class="h-11 w-full border border-[#E4E1DC] bg-white pl-10 pr-4 text-sm text-[#111111] placeholder-[#9A968E] focus:border-[#B08D57] focus:outline-none"
                >
            </div>
            <button
                type="submit"
                class="h-11 shrink-0 bg-[#B08D57] px-7 text-sm font-medium text-white transition-colors hover:bg-[#9B7A47]"
            >
                Tìm kiếm
            </button>
        </form>

        @if ($emptySearchError)
            <div class="mt-4 border border-[#B08D57]/40 bg-[#F6F4F0] px-4 py-3 text-sm text-[#111111]">
                Vui lòng nhập từ khóa tìm kiếm để tra cứu nhanh theo tên hoặc mã sản phẩm.
            </div>
        @endif

        {{-- 2-Column Catalog Layout --}}
        <div class="mt-10 grid grid-cols-1 gap-10 lg:grid-cols-12">
            {{-- Left Filter Sidebar --}}
            <aside class="lg:col-span-3">
                <form id="catalog-filter-form" method="GET" action="{{ route('client.products.index') }}" class="space-y-8">
                    @if ($searchTerm !== '')
                        <input type="hidden" name="search" value="{{ $searchTerm }}">
                    @endif
                    @if ($filters['featured'])
                        <input type="hidden" name="featured" value="1">
                    @endif
                    <input id="catalog-sort-hidden" type="hidden" name="sort" value="{{ $filters['sort'] }}">

                    {{-- Categories Filter --}}
                    <div>
                        <h2 class="text-xs font-semibold uppercase tracking-[0.16em] text-[#111111]">Danh mục</h2>
                        <div class="mt-4 space-y-3">
                            @foreach ($categories as $category)
                                <label class="flex cursor-pointer items-center justify-between gap-3 text-sm">
                                    <span class="flex items-center gap-2.5 text-[#111111]">
                                        <input
                                            type="checkbox"
                                            name="categories[]"
                                            value="{{ $category->id }}"
                                            @checked(in_array($category->id, $filters['categories'], true))
                                            class="h-4 w-4 border-[#E4E1DC] accent-[#B08D57]"
                                        >
                                        <span>{{ $category->name }}</span>
                                    </span>
                                    <span class="text-xs tabular-nums text-[#9A968E]">({{ $category->products_count }})</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Price Range Filter --}}
                    <div class="border-t border-[#E4E1DC] pt-6">
                        <h2 class="text-xs font-semibold uppercase tracking-[0.16em] text-[#111111]">Khoảng giá</h2>
                        <div class="mt-4 grid grid-cols-2 gap-3">
                            <div>
                                <label for="filter-min-price" class="block text-[11px] text-[#6B6862]">Từ (₫)</label>
                                <input
                                    id="filter-min-price"
                                    type="text"
                                    name="min_price"
                                    value="{{ $filters['min_price'] }}"
                                    inputmode="numeric"
                                    placeholder="0"
                                    class="mt-1.5 h-10 w-full border border-[#E4E1DC] bg-white px-3 text-sm tabular-nums text-[#111111] placeholder-[#9A968E] focus:border-[#B08D57] focus:outline-none"
                                >
                            </div>
                            <div>
                                <label for="filter-max-price" class="block text-[11px] text-[#6B6862]">Đến (₫)</label>
                                <input
                                    id="filter-max-price"
                                    type="text"
                                    name="max_price"
                                    value="{{ $filters['max_price'] }}"
                                    inputmode="numeric"
                                    placeholder="100.000.000"
                                    class="mt-1.5 h-10 w-full border border-[#E4E1DC] bg-white px-3 text-sm tabular-nums text-[#111111] placeholder-[#9A968E] focus:border-[#B08D57] focus:outline-none"
                                >
                            </div>
                        </div>
                    </div>

                    {{-- Filter Submit & Reset --}}
                    <div class="space-y-3">
                        <button
                            type="submit"
                            class="h-11 w-full bg-[#B08D57] text-sm font-medium text-white transition-colors hover:bg-[#9B7A47]"
                        >
                            Áp dụng bộ lọc
                        </button>
                        <a
                            href="{{ route('client.products.index') }}"
                            class="block text-center text-xs text-[#6B6862] transition-colors hover:text-[#111111]"
                        >
                            Xóa tất cả bộ lọc
                        </a>
                    </div>
                </form>
            </aside>

            {{-- Right Product Grid --}}
            <section class="lg:col-span-9">
                <div class="flex flex-wrap items-center justify-between gap-4 border-b border-[#E4E1DC] pb-4">
                    <p class="text-sm text-[#6B6862]">
                        @if ($products->total() > 0)
                            Hiển thị {{ $products->firstItem() }}–{{ $products->lastItem() }} / {{ $products->total() }} sản phẩm
                        @else
                            0 sản phẩm phù hợp
                        @endif
                    </p>

                    <div class="flex items-center gap-2">
                        <label for="catalog-sort-select" class="sr-only">Sắp xếp sản phẩm</label>
                        <select
                            id="catalog-sort-select"
                            onchange="document.getElementById('catalog-sort-hidden').value = this.value; document.getElementById('catalog-filter-form').submit();"
                            class="h-10 border border-[#E4E1DC] bg-white px-3.5 text-sm text-[#111111] focus:border-[#B08D57] focus:outline-none"
                        >
                            <option value="newest" @selected($filters['sort'] === 'newest')>Sắp xếp: Mới nhất</option>
                            <option value="price_asc" @selected($filters['sort'] === 'price_asc')>Giá: Tăng dần</option>
                            <option value="price_desc" @selected($filters['sort'] === 'price_desc')>Giá: Giảm dần</option>
                        </select>
                    </div>
                </div>

                @if ($products->isEmpty())
                    <div class="mt-8 border border-[#E4E1DC] bg-[#F6F4F0] px-6 py-16 text-center">
                        <p class="text-sm text-[#6B6862]">
                            @if ($searchTerm !== '')
                                Không tìm thấy sản phẩm phù hợp với từ khóa của bạn.
                            @elseif ($currentCategory !== null && $filters['min_price'] === '' && $filters['max_price'] === '')
                                Chưa có sản phẩm nào trong danh mục này.
                            @else
                                Không có sản phẩm nào phù hợp với bộ lọc đã chọn.
                            @endif
                        </p>
                        <a
                            href="{{ route('client.products.index') }}"
                            class="mt-5 inline-flex h-10 items-center border border-[#111111] bg-white px-5 text-sm font-medium text-[#111111] hover:bg-[#111111] hover:text-white"
                        >
                            Xem tất cả sản phẩm
                        </a>
                    </div>
                @else
                    <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($products as $product)
                            <x-client.product-card :product="$product" />
                        @endforeach
                    </div>

                    @if ($products->hasPages())
                        <div class="mt-10 flex justify-center">
                            {{ $products->links('components.admin.pagination') }}
                        </div>
                    @endif
                @endif
            </section>
        </div>
    </div>
@endsection
