@extends('layouts.admin')

@section('title', 'Quản lý danh mục — HVL99 CMS')
@section('page_title', 'Quản lý danh mục')

@section('content')
    {{-- Action Toolbar --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <form method="GET" action="{{ route('admin.categories.index') }}" class="flex w-full max-w-md items-center gap-2">
            <div class="relative flex-1">
                <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-[#9A968E]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                </svg>
                <input
                    type="search"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Tìm danh mục..."
                    class="h-11 w-full border border-[#E4E1DC] bg-white pl-10 pr-3.5 text-sm text-[#111111] placeholder-[#9A968E] focus:border-[#B08D57] focus:outline-none"
                >
            </div>
            @if ($search !== '')
                <a
                    href="{{ route('admin.categories.index') }}"
                    class="inline-flex h-11 items-center border border-[#E4E1DC] bg-white px-4 text-sm text-[#6B6862] hover:border-[#111111] hover:text-[#111111]"
                >
                    Xóa lọc
                </a>
            @endif
        </form>

        @if (auth()->user()?->hasPermission('categories.create'))
            <button
                type="button"
                data-open-create-category
                data-store-url="{{ route('admin.categories.store') }}"
                class="inline-flex h-11 shrink-0 items-center justify-center gap-2 bg-[#B08D57] px-5 text-sm font-medium text-white transition-colors hover:bg-[#9B7A47]"
            >
                <span>+</span>
                <span>Thêm danh mục</span>
            </button>
        @endif
    </div>

    {{-- Categories Table --}}
    <div class="mt-6 border border-[#E4E1DC] bg-white">
        @if ($categories->isEmpty())
            <div class="px-6 py-14 text-center">
                <p class="text-sm text-[#6B6862]">
                    {{ $search !== '' ? 'Không tìm thấy danh mục phù hợp với từ khóa.' : 'Chưa có danh mục sản phẩm nào được tạo.' }}
                </p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[820px] border-collapse text-left">
                    <thead>
                        <tr class="border-b border-[#E4E1DC] bg-[#F9F8F5] text-[11px] font-semibold uppercase tracking-wider text-[#6B6862]">
                            <th class="px-6 py-3.5">Tên danh mục</th>
                            <th class="px-6 py-3.5">Slug</th>
                            <th class="px-6 py-3.5">Sản phẩm</th>
                            <th class="px-6 py-3.5">Mẫu thông số</th>
                            <th class="px-6 py-3.5">Hiển thị</th>
                            <th class="px-6 py-3.5 text-right">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E4E1DC] text-sm">
                        @foreach ($categories as $category)
                            @php
                                $templates = $category->spec_templates ?? [];
                            @endphp
                            <tr class="transition-colors hover:bg-[#FAF9F6]">
                                <td class="px-6 py-4 font-medium text-[#111111]">
                                    {{ $category->name }}
                                </td>
                                <td class="px-6 py-4 text-[#6B6862]">
                                    {{ $category->slug }}
                                </td>
                                <td class="px-6 py-4 tabular-nums text-[#111111]">
                                    {{ $category->products_count }}
                                </td>
                                <td class="max-w-sm px-6 py-4 text-[13px] leading-relaxed text-[#6B6862]">
                                    @if (count($templates) > 0)
                                        {{ implode(' · ', $templates) }}
                                    @else
                                        <span class="text-[#9A968E]">Chưa có mẫu thông số</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    @if (auth()->user()?->hasPermission('categories.toggle_visibility'))
                                        <x-admin.toggle-switch
                                            :active="$category->is_visible"
                                            :url="route('admin.categories.toggle-visibility', $category)"
                                            key="is_visible"
                                            label="Ẩn hoặc hiện danh mục {{ $category->name }}"
                                        />
                                    @else
                                        <span class="inline-flex items-center border border-[#E4E1DC] bg-[#F9F8F5] px-2.5 py-0.5 text-xs font-medium text-[#6B6862]">
                                            {{ $category->is_visible ? 'Đang hiện' : 'Đang ẩn' }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        @if (auth()->user()?->hasPermission('categories.update'))
                                            <button
                                                type="button"
                                                data-open-edit-category
                                                data-id="{{ $category->id }}"
                                                data-update-url="{{ route('admin.categories.update', $category) }}"
                                                data-name="{{ $category->name }}"
                                                data-slug="{{ $category->slug }}"
                                                data-description="{{ $category->description }}"
                                                data-visible="{{ $category->is_visible ? '1' : '0' }}"
                                                data-templates='@json($templates)'
                                                aria-label="Chỉnh sửa danh mục {{ $category->name }}"
                                                class="inline-flex h-8 w-8 items-center justify-center text-[#111111] transition-colors hover:bg-[#F6F4F0] hover:text-[#B08D57]"
                                            >
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125"/>
                                                </svg>
                                            </button>
                                        @endif

                                        @if (auth()->user()?->hasPermission('categories.delete'))
                                            <button
                                                type="button"
                                                data-open-delete-modal
                                                data-action="{{ route('admin.categories.destroy', $category) }}"
                                                data-item-name="{{ $category->name }}"
                                                data-products-count="{{ $category->products_count }}"
                                                data-warn-url="{{ route('admin.products.index', ['category_id' => $category->id]) }}"
                                                data-title="Xóa danh mục “{{ $category->name }}”?"
                                                data-description="Danh mục này chưa có sản phẩm nào. Thao tác xóa không thể hoàn tác."
                                                data-confirm-label="Xóa danh mục"
                                                aria-label="Xóa danh mục {{ $category->name }}"
                                                class="inline-flex h-8 w-8 items-center justify-center transition-colors hover:bg-[#F6F4F0] {{ $category->products_count > 0 ? 'text-[#B5B0A8] hover:text-[#B08D57]' : 'text-[#C0392B]' }}"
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

    @if ($categories->hasPages())
        <div class="mt-5 flex flex-col items-center justify-between gap-4 sm:flex-row">
            <p class="text-sm text-[#6B6862]">
                Hiển thị {{ $categories->firstItem() }}–{{ $categories->lastItem() }} / {{ $categories->total() }} danh mục
            </p>
            {{ $categories->links('components.admin.pagination') }}
        </div>
    @endif

    {{-- RESTRICT Constraint Info Note --}}
    <div class="mt-6 border border-[#E4E1DC] bg-white px-5 py-4 text-sm text-[#6B6862]">
        Không thể xóa danh mục còn sản phẩm (ràng buộc RESTRICT). Hãy chuyển hoặc xóa sản phẩm trước.
    </div>

    {{-- Create / Edit Category Modal --}}
    @php
        $reopenModal = $errors->any() && in_array(old('_modal'), ['create', 'edit'], true);
        $modalAction = old('_modal') === 'edit' && old('_category_id')
            ? route('admin.categories.update', old('_category_id'))
            : route('admin.categories.store');
        $initialTemplates = old('spec_templates', []);
    @endphp
    <div
        id="category-form-modal"
        role="dialog"
        aria-modal="true"
        aria-labelledby="category-modal-title"
        data-reopen="{{ $reopenModal ? '1' : '0' }}"
        data-initial-templates='@json($initialTemplates)'
        class="fixed inset-0 z-50 hidden items-center justify-center bg-black/45 p-4"
    >
        <div class="max-h-[92vh] w-full max-w-lg overflow-y-auto border border-[#E4E1DC] bg-white p-7 shadow-2xl">
            <div class="flex items-center justify-between border-b border-[#E4E1DC] pb-4">
                <h2 id="category-modal-title" class="text-lg font-semibold text-[#111111]">
                    {{ old('_modal') === 'edit' ? 'Chỉnh sửa danh mục' : 'Thêm danh mục mới' }}
                </h2>
                <button
                    type="button"
                    data-close-category-modal
                    aria-label="Đóng cửa sổ"
                    class="text-xl leading-none text-[#6B6862] hover:text-[#111111]"
                >
                    ×
                </button>
            </div>

            <form id="category-modal-form" method="POST" action="{{ $modalAction }}" class="mt-5 space-y-4">
                @csrf
                <input id="category-method-field" type="hidden" name="_method" value="{{ old('_modal') === 'edit' ? 'PUT' : 'POST' }}">
                <input id="category-modal-type" type="hidden" name="_modal" value="{{ old('_modal', 'create') }}">
                <input id="category-modal-id" type="hidden" name="_category_id" value="{{ old('_category_id') }}">

                <div>
                    <label for="category-name-input" class="block text-sm font-medium text-[#111111]">
                        Tên danh mục *
                    </label>
                    <input
                        id="category-name-input"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        placeholder="Ví dụ: Đồng hồ"
                        class="mt-1.5 h-11 w-full border border-[#E4E1DC] bg-white px-3.5 text-sm text-[#111111] focus:border-[#B08D57] focus:outline-none"
                    >
                    @error('name')
                        <p class="mt-1 text-xs text-[#C0392B]">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="category-slug-input" class="block text-sm font-medium text-[#111111]">
                        Slug (tự động tạo)
                    </label>
                    <input
                        id="category-slug-input"
                        type="text"
                        name="slug"
                        value="{{ old('slug') }}"
                        placeholder="dong-ho"
                        class="mt-1.5 h-11 w-full border border-[#E4E1DC] bg-[#F6F4F0] px-3.5 text-sm text-[#111111] focus:border-[#B08D57] focus:bg-white focus:outline-none"
                    >
                    @error('slug')
                        <p class="mt-1 text-xs text-[#C0392B]">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="category-description-input" class="block text-sm font-medium text-[#111111]">
                        Mô tả bộ sưu tập
                    </label>
                    <textarea
                        id="category-description-input"
                        name="description"
                        rows="3"
                        placeholder="Đoạn mô tả ngắn về bộ sưu tập hoặc dòng sản phẩm..."
                        class="mt-1.5 w-full border border-[#E4E1DC] bg-white p-3.5 text-sm text-[#111111] focus:border-[#B08D57] focus:outline-none"
                    >{{ old('description') }}</textarea>
                    @error('description')
                        <p class="mt-1 text-xs text-[#C0392B]">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="category-template-input" class="block text-sm font-medium text-[#111111]">
                        Mẫu thông số kỹ thuật
                    </label>
                    <p class="mt-0.5 text-xs text-[#6B6862]">
                        Nhập tên thông số gợi ý (ví dụ: Bộ máy, Kích thước vỏ) rồi nhấn Enter hoặc Thêm.
                    </p>
                    <div class="mt-2 flex gap-2">
                        <input
                            id="category-template-input"
                            type="text"
                            placeholder="Thêm tên thông số mẫu..."
                            class="h-10 flex-1 border border-[#E4E1DC] bg-white px-3 text-sm text-[#111111] focus:border-[#B08D57] focus:outline-none"
                        >
                        <button
                            id="category-template-add-btn"
                            type="button"
                            class="h-10 border border-[#111111] bg-white px-4 text-sm font-medium text-[#111111] hover:bg-[#F6F4F0]"
                        >
                            + Thêm
                        </button>
                    </div>
                    <div id="category-template-chips" class="mt-2.5 flex flex-wrap gap-2"></div>
                </div>

                <div class="flex items-center justify-between border-t border-[#E4E1DC] pt-4">
                    <span class="text-sm font-medium text-[#111111]">Hiển thị trên website</span>
                    <label class="relative inline-flex cursor-pointer items-center">
                        <input
                            id="category-visible-input"
                            type="checkbox"
                            name="is_visible"
                            value="1"
                            @checked(old('is_visible', true))
                            class="sr-only"
                        >
                        <span
                            id="category-visible-track"
                            class="relative inline-flex h-6 w-11 items-center rounded-full bg-[#B08D57] transition-colors"
                        >
                            <span
                                id="category-visible-knob"
                                class="inline-block h-5 w-5 translate-x-5 rounded-full bg-white shadow-xs transition-transform"
                            ></span>
                        </span>
                    </label>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3">
                    <button
                        type="button"
                        data-close-category-modal
                        class="border border-[#111111] bg-white px-5 py-2.5 text-sm font-medium text-[#111111] hover:bg-[#F6F4F0]"
                    >
                        Hủy
                    </button>
                    <button
                        type="submit"
                        class="bg-[#B08D57] px-5 py-2.5 text-sm font-medium text-white hover:bg-[#9B7A47]"
                    >
                        Lưu danh mục
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
