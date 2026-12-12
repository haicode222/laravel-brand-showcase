@extends('layouts.admin')

@section('title', 'Quản lý sản phẩm — HVL99 CMS')
@section('page_title', 'Quản lý sản phẩm')

@section('content')
    {{-- Filter & Action Toolbar --}}
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <form method="GET" action="{{ route('admin.products.index') }}" class="flex flex-1 flex-col gap-3 sm:flex-row sm:items-center">
            <div class="relative w-full sm:max-w-sm">
                <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-[#9A968E]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                </svg>
                <input
                    type="search"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Tìm theo tên hoặc mã tham chiếu..."
                    class="h-11 w-full border border-[#E4E1DC] bg-white pl-10 pr-3.5 text-sm text-[#111111] placeholder-[#9A968E] focus:border-[#B08D57] focus:outline-none"
                >
            </div>

            <select
                name="category_id"
                onchange="this.form.submit()"
                aria-label="Lọc theo danh mục"
                class="h-11 w-full border border-[#E4E1DC] bg-white px-3.5 text-sm text-[#111111] focus:border-[#B08D57] focus:outline-none sm:w-52"
            >
                <option value="">Tất cả danh mục</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected($categoryId === $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <select
                name="sort"
                onchange="this.form.submit()"
                aria-label="Sắp xếp theo giá"
                class="h-11 w-full border border-[#E4E1DC] bg-white px-3.5 text-sm text-[#111111] focus:border-[#B08D57] focus:outline-none sm:w-52"
            >
                <option value="newest" @selected($sort === 'newest')>Sắp xếp: Mới nhất</option>
                <option value="price_asc" @selected($sort === 'price_asc')>Giá: Thấp đến cao</option>
                <option value="price_desc" @selected($sort === 'price_desc')>Giá: Cao đến thấp</option>
            </select>

            @if ($search !== '' || $categoryId !== null || $sort !== 'newest')
                <a
                    href="{{ route('admin.products.index') }}"
                    class="inline-flex h-11 items-center justify-center border border-[#E4E1DC] bg-white px-4 text-sm text-[#6B6862] hover:border-[#111111] hover:text-[#111111]"
                >
                    Xóa lọc
                </a>
            @endif
        </form>

        @if (auth()->user()?->hasPermission('products.create'))
            <a
                href="{{ route('admin.products.create') }}"
                class="inline-flex h-11 shrink-0 items-center justify-center gap-2 bg-[#B08D57] px-5 text-sm font-medium text-white transition-colors hover:bg-[#9B7A47]"
            >
                <span>+</span>
                <span>Thêm sản phẩm</span>
            </a>
        @endif
    </div>

    {{-- Products Table --}}
    <div class="mt-6 border border-[#E4E1DC] bg-white">
        @if ($products->isEmpty())
            <div class="px-6 py-14 text-center">
                <p class="text-sm text-[#6B6862]">
                    {{ $search !== '' || $categoryId !== null || $sort !== 'newest' ? 'Không có sản phẩm nào phù hợp với điều kiện lọc.' : 'Chưa có sản phẩm nào trong hệ thống.' }}
                </p>
                @if ($search === '' && $categoryId === null && auth()->user()?->hasPermission('products.create'))
                    <a
                        href="{{ route('admin.products.create') }}"
                        class="mt-4 inline-flex items-center bg-[#B08D57] px-5 py-2.5 text-sm font-medium text-white transition-colors hover:bg-[#9B7A47]"
                    >
                        + Thêm sản phẩm mới
                    </a>
                @endif
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[780px] border-collapse text-left">
                    <thead>
                        <tr class="border-b border-[#E4E1DC] bg-[#F9F8F5] text-[11px] font-semibold uppercase tracking-wider text-[#6B6862]">
                            <th class="px-6 py-3.5">Sản phẩm</th>
                            <th class="px-6 py-3.5">Danh mục</th>
                            <th class="px-6 py-3.5">Giá</th>
                            <th class="px-6 py-3.5">Nổi bật</th>
                            <th class="px-6 py-3.5 text-right">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E4E1DC] text-sm">
                        @foreach ($products as $product)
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
                                <td class="px-6 py-4">
                                    @if (auth()->user()?->hasPermission('products.toggle_feature'))
                                        <x-admin.toggle-switch
                                            :active="$product->is_featured"
                                            :url="route('admin.products.toggle-feature', $product)"
                                            key="is_featured"
                                            label="Ghim sản phẩm {{ $product->name }} ra trang chủ"
                                        />
                                    @else
                                        <span class="inline-flex items-center border border-[#E4E1DC] bg-[#F9F8F5] px-2.5 py-0.5 text-xs font-medium text-[#6B6862]">
                                            {{ $product->is_featured ? 'Nổi bật' : 'Thường' }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        @if (auth()->user()?->hasPermission('products.update'))
                                            <a
                                                href="{{ route('admin.products.edit', $product) }}"
                                                aria-label="Chỉnh sửa sản phẩm {{ $product->name }}"
                                                class="inline-flex h-8 w-8 items-center justify-center text-[#111111] transition-colors hover:bg-[#F6F4F0] hover:text-[#B08D57]"
                                            >
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125"/>
                                                </svg>
                                            </a>
                                        @endif

                                        @if (auth()->user()?->hasPermission('products.delete'))
                                            <button
                                                type="button"
                                                data-open-delete-modal
                                                data-action="{{ route('admin.products.destroy', $product) }}"
                                                data-item-name="{{ $product->name }}"
                                                data-products-count="0"
                                                data-title="Xóa sản phẩm “{{ $product->name }}”?"
                                                data-description="Sản phẩm cùng toàn bộ hình ảnh album và thông số kỹ thuật liên quan sẽ bị xóa vĩnh viễn. Thao tác này không thể hoàn tác."
                                                data-confirm-label="Xóa sản phẩm"
                                                aria-label="Xóa sản phẩm {{ $product->name }}"
                                                class="inline-flex h-8 w-8 items-center justify-center text-[#C0392B] transition-colors hover:bg-[#F6F4F0]"
                                            >
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- Pagination Bar --}}
    @if ($products->total() > 0)
        <div class="mt-5 flex flex-col items-center justify-between gap-4 sm:flex-row">
            <p class="text-sm text-[#6B6862]">
                Hiển thị {{ $products->firstItem() }}–{{ $products->lastItem() }} / {{ $products->total() }} sản phẩm
            </p>
            {{ $products->links('components.admin.pagination') }}
        </div>
    @endif
@endsection
