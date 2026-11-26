@extends('layouts.admin')

@section('title', 'Bảng điều khiển — HVL99 CMS')
@section('page_title', 'Bảng điều khiển')

@section('content')
    {{-- KPI Summary Cards --}}
    <section class="grid grid-cols-1 gap-6 md:grid-cols-3">
        <div class="border border-[#E4E1DC] bg-white p-6">
            <p class="text-sm text-[#6B6862]">Tổng sản phẩm</p>
            <p class="mt-2.5 text-4xl font-bold tracking-tight text-[#111111]">
                {{ $stats['total_products'] }}
            </p>
            <p class="mt-2 text-xs text-[#73706A]">
                +{{ $stats['products_this_week'] }} trong tuần này
            </p>
        </div>

        <div class="border border-[#E4E1DC] bg-white p-6">
            <p class="text-sm text-[#6B6862]">Tổng danh mục</p>
            <p class="mt-2.5 text-4xl font-bold tracking-tight text-[#111111]">
                {{ $stats['total_categories'] }}
            </p>
            <p class="mt-2 text-xs text-[#73706A]">
                {{ $stats['hidden_categories'] }} danh mục đang ẩn
            </p>
        </div>

        <div class="border border-[#E4E1DC] bg-white p-6">
            <p class="text-sm text-[#6B6862]">Sản phẩm nổi bật</p>
            <p class="mt-2.5 text-4xl font-bold tracking-tight text-[#111111]">
                {{ $stats['featured_products'] }}
            </p>
            <p class="mt-2 text-xs text-[#73706A]">
                Đang ghim ở trang chủ
            </p>
        </div>
    </section>

    {{-- Recently Added Products --}}
    <section class="mt-8 border border-[#E4E1DC] bg-white">
        <div class="flex items-center justify-between border-b border-[#E4E1DC] px-6 py-4">
            <h2 class="text-base font-semibold text-[#111111]">Sản phẩm mới thêm gần đây</h2>
            <a
                href="{{ route('admin.products.index') }}"
                class="text-sm font-medium text-[#111111] transition-colors hover:text-[#B08D57]"
            >
                Xem tất cả →
            </a>
        </div>

        @if ($stats['recent_products']->isEmpty())
            <div class="px-6 py-12 text-center">
                <p class="text-sm text-[#6B6862]">Chưa có sản phẩm nào trong hệ thống.</p>
                <a
                    href="{{ route('admin.products.create') }}"
                    class="mt-4 inline-flex items-center bg-[#B08D57] px-5 py-2.5 text-sm font-medium text-white transition-colors hover:bg-[#9B7A47]"
                >
                    + Thêm sản phẩm đầu tiên
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[640px] border-collapse text-left">
                    <thead>
                        <tr class="border-b border-[#E4E1DC] bg-[#F9F8F5] text-[11px] font-semibold uppercase tracking-wider text-[#6B6862]">
                            <th class="px-6 py-3.5">Sản phẩm</th>
                            <th class="px-6 py-3.5">Danh mục</th>
                            <th class="px-6 py-3.5">Giá</th>
                            <th class="px-6 py-3.5">Ngày thêm</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E4E1DC] text-sm">
                        @foreach ($stats['recent_products'] as $product)
                            <tr class="transition-colors hover:bg-[#FAF9F6]">
                                <td class="px-6 py-4">
                                    <a href="{{ route('admin.products.edit', $product) }}" class="flex items-center gap-3.5">
                                        <div class="h-11 w-11 shrink-0 overflow-hidden border border-[#E4E1DC] bg-[#F6F4F0]">
                                            <img
                                                src="{{ $product->thumbnailUrl() }}"
                                                alt="{{ $product->name }}"
                                                class="h-full w-full object-cover"
                                            >
                                        </div>
                                        <div>
                                            <p class="font-medium text-[#111111] hover:text-[#B08D57]">{{ $product->name }}</p>
                                            <p class="mt-0.5 text-xs text-[#73706A]">{{ $product->reference_code ?? '—' }}</p>
                                        </div>
                                    </a>
                                </td>
                                <td class="px-6 py-4 text-[#111111]">
                                    {{ $product->category?->name ?? '—' }}
                                </td>
                                <td class="px-6 py-4 font-medium tabular-nums text-[#111111]">
                                    {{ $product->formattedPrice() }}
                                </td>
                                <td class="px-6 py-4 tabular-nums text-[#6B6862]">
                                    {{ $product->created_at?->format('d/m/Y') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
