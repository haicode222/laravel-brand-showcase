@extends('layouts.client')

@section('title', 'Danh sách yêu thích — HVL99')

@section('content')
    <div class="mx-auto max-w-[1440px] px-5 py-10 sm:px-10 lg:px-20">
        {{-- Breadcrumb --}}
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-[#6B6862]">
            <a href="{{ route('client.home') }}" class="hover:text-[#111111]">Trang chủ</a>
            <span>/</span>
            <span class="text-[#111111]">Danh sách yêu thích</span>
        </nav>

        {{-- Page Title --}}
        <div class="mt-4">
            <h1 class="text-3xl font-bold tracking-tight text-[#111111] sm:text-4xl">
                Danh sách yêu thích
            </h1>
            <p class="mt-2 text-sm text-[#6B6862]">
                <span id="wishlist-subtitle-count">0</span> sản phẩm bạn đã lưu — ghi nhớ mã tham chiếu trước khi đến cửa hàng.
            </p>
        </div>

        {{-- LocalStorage Notice --}}
        <div class="mt-6 border border-[#E4E1DC]/80 bg-[#F6F4F0] px-5 py-3.5 text-sm text-[#6B6862]">
            Danh sách được lưu ngay trên trình duyệt (LocalStorage), không cần đăng nhập. Sản phẩm đã bị gỡ khỏi hệ thống sẽ tự động biến mất.
        </div>

        {{-- Loading Skeleton --}}
        <div id="wishlist-skeleton" class="mt-8 grid grid-cols-2 gap-4 sm:gap-6 md:grid-cols-3 lg:grid-cols-4">
            @for ($i = 0; $i < 4; $i++)
                <div class="animate-pulse">
                    <div class="aspect-square bg-[#F6F4F0]"></div>
                    <div class="mt-3.5 h-3 w-16 bg-[#E4E1DC]"></div>
                    <div class="mt-2 h-4 w-44 bg-[#E4E1DC]"></div>
                    <div class="mt-2 h-4 w-24 bg-[#E4E1DC]"></div>
                </div>
            @endfor
        </div>

        {{-- Hydrated Wishlist Grid --}}
        <div
            id="wishlist-grid"
            data-catalog-url="{{ route('client.products.index') }}"
            class="mt-8 hidden grid-cols-2 gap-4 sm:gap-6 md:grid-cols-3 lg:grid-cols-4 [&:not(.hidden)]:grid"
        ></div>

        {{-- Empty State --}}
        <div id="wishlist-empty" class="mt-8 hidden border border-dashed border-[#D8D4CD] bg-white px-6 py-16 text-center">
            <p class="text-base font-medium text-[#111111]">Bạn chưa lưu sản phẩm yêu thích nào.</p>
            <p class="mt-2 text-sm text-[#6B6862]">
                Nhấn vào biểu tượng trái tim trên sản phẩm bất kỳ để lưu lại tham khảo trước khi ghé thăm cửa hàng HVL99.
            </p>
            <a
                href="{{ route('client.products.index') }}"
                class="mt-6 inline-flex h-11 items-center justify-center bg-[#B08D57] px-6 text-sm font-medium text-white transition-colors hover:bg-[#9B7A47]"
            >
                Khám phá bộ sưu tập
            </a>
        </div>
    </div>
@endsection
