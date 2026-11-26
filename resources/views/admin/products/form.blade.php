@extends('layouts.admin')

@php
    $isEdit = $product !== null;
    $pageTitle = $isEdit ? 'Chỉnh sửa sản phẩm' : 'Thêm sản phẩm mới';

    $defaultCategoryId = old('category_id', $product?->category_id ?? $categories->first()?->id);
    $defaultCategory = $categories->firstWhere('id', (int) $defaultCategoryId);

    $specRows = old('specifications');
    if (! is_array($specRows)) {
        if ($isEdit && $product->specifications->isNotEmpty()) {
            $specRows = $product->specifications->map(fn ($s) => [
                'spec_key' => $s->spec_key,
                'spec_value' => $s->spec_value,
            ])->all();
        } elseif (! $isEdit && $defaultCategory && is_array($defaultCategory->spec_templates) && count($defaultCategory->spec_templates) > 0) {
            $specRows = collect($defaultCategory->spec_templates)->map(fn ($key) => [
                'spec_key' => $key,
                'spec_value' => '',
            ])->all();
        } else {
            $specRows = [['spec_key' => '', 'spec_value' => '']];
        }
    }

    $priceValue = old('price');
    if ($priceValue === null && $isEdit) {
        $floatPrice = (float) $product->price;
        $priceValue = $floatPrice == floor($floatPrice)
            ? number_format($floatPrice, 0, ',', '.')
            : (string) $product->price;
    }
@endphp

@section('title', "{$pageTitle} — HVL99 CMS")
@section('page_title', $pageTitle)

@section('content')
    {{-- Breadcrumb --}}
    <nav aria-label="Breadcrumb" class="mb-5 flex items-center gap-2 text-sm text-[#6B6862]">
        <a href="{{ route('admin.products.index') }}" class="hover:text-[#111111]">Sản phẩm</a>
        <span>/</span>
        <span class="text-[#111111]">
            {{ $isEdit ? "Chỉnh sửa: {$product->name}" : 'Thêm sản phẩm mới' }}
        </span>
    </nav>

    @if ($errors->any())
        <div class="mb-6 border border-[#C0392B]/40 bg-[#FCECEA] px-5 py-4 text-sm text-[#C0392B]">
            <p class="font-medium">Vui lòng kiểm tra lại thông tin nhập liệu:</p>
            <ul class="mt-1.5 list-inside list-disc space-y-0.5 text-xs">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        id="product-editor-form"
        data-is-edit="{{ $isEdit ? '1' : '0' }}"
        method="POST"
        action="{{ $isEdit ? route('admin.products.update', $product) : route('admin.products.store') }}"
        enctype="multipart/form-data"
    >
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif
        <input type="hidden" name="sync_gallery" value="1">
        <input type="hidden" name="sync_specifications" value="1">

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            {{-- Left Column: Basic Info + Technical Specifications --}}
            <div class="space-y-6 lg:col-span-8">
                {{-- Basic Info Card --}}
                <section class="border border-[#E4E1DC] bg-white p-6">
                    <h2 class="text-base font-semibold text-[#111111]">Thông tin cơ bản</h2>

                    <div class="mt-5 space-y-5">
                        <div>
                            <label for="product-name-input" class="block text-sm font-medium text-[#111111]">
                                Tên sản phẩm *
                            </label>
                            <input
                                id="product-name-input"
                                type="text"
                                name="name"
                                value="{{ old('name', $product?->name) }}"
                                required
                                placeholder="Ví dụ: HVL99 Aurora Automatic 40mm"
                                class="mt-2 h-11 w-full border border-[#E4E1DC] bg-white px-3.5 text-sm text-[#111111] placeholder-[#9A968E] focus:border-[#B08D57] focus:outline-none"
                            >
                            @error('name')
                                <p class="mt-1 text-xs text-[#C0392B]">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <div>
                                <label for="product-slug-input" class="block text-sm font-medium text-[#111111]">
                                    Slug (tự động tạo)
                                </label>
                                <input
                                    id="product-slug-input"
                                    type="text"
                                    name="slug"
                                    value="{{ old('slug', $product?->slug) }}"
                                    placeholder="hvl99-aurora-automatic-40mm"
                                    class="mt-2 h-11 w-full border border-[#E4E1DC] bg-[#F6F4F0] px-3.5 text-sm text-[#111111] placeholder-[#9A968E] focus:border-[#B08D57] focus:bg-white focus:outline-none"
                                >
                                @error('slug')
                                    <p class="mt-1 text-xs text-[#C0392B]">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="product-reference-input" class="block text-sm font-medium text-[#111111]">
                                    Mã tham chiếu *
                                </label>
                                <input
                                    id="product-reference-input"
                                    type="text"
                                    name="reference_code"
                                    value="{{ old('reference_code', $product?->reference_code) }}"
                                    required
                                    placeholder="KS-AU001"
                                    class="mt-2 h-11 w-full border border-[#E4E1DC] bg-white px-3.5 text-sm uppercase text-[#111111] placeholder-[#9A968E] focus:border-[#B08D57] focus:outline-none"
                                >
                                @error('reference_code')
                                    <p class="mt-1 text-xs text-[#C0392B]">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <div>
                                <label for="product-category-select" class="block text-sm font-medium text-[#111111]">
                                    Danh mục *
                                </label>
                                <select
                                    id="product-category-select"
                                    name="category_id"
                                    required
                                    class="mt-2 h-11 w-full border border-[#E4E1DC] bg-white px-3.5 text-sm text-[#111111] focus:border-[#B08D57] focus:outline-none"
                                >
                                    @if ($categories->isEmpty())
                                        <option value="">Chưa có danh mục nào</option>
                                    @else
                                        @foreach ($categories as $category)
                                            <option
                                                value="{{ $category->id }}"
                                                data-templates='@json($category->spec_templates ?? [])'
                                                @selected((int) $defaultCategoryId === $category->id)
                                            >
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                                @error('category_id')
                                    <p class="mt-1 text-xs text-[#C0392B]">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="product-price-input" class="block text-sm font-medium text-[#111111]">
                                    Giá (₫) *
                                </label>
                                <input
                                    id="product-price-input"
                                    type="text"
                                    name="price"
                                    value="{{ $priceValue }}"
                                    required
                                    inputmode="numeric"
                                    placeholder="28.900.000"
                                    class="mt-2 h-11 w-full border border-[#E4E1DC] bg-white px-3.5 text-sm tabular-nums text-[#111111] placeholder-[#9A968E] focus:border-[#B08D57] focus:outline-none"
                                >
                                @error('price')
                                    <p class="mt-1 text-xs text-[#C0392B]">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="product-summary-input" class="block text-sm font-medium text-[#111111]">
                                Tóm tắt ngắn
                            </label>
                            <input
                                id="product-summary-input"
                                type="text"
                                name="summary"
                                value="{{ old('summary', $product?->summary) }}"
                                maxlength="500"
                                placeholder="Điểm nhấn ngắn gọn hiển thị dưới tên sản phẩm..."
                                class="mt-2 h-11 w-full border border-[#E4E1DC] bg-white px-3.5 text-sm text-[#111111] placeholder-[#9A968E] focus:border-[#B08D57] focus:outline-none"
                            >
                            @error('summary')
                                <p class="mt-1 text-xs text-[#C0392B]">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="product-description-input" class="block text-sm font-medium text-[#111111]">
                                Mô tả chi tiết
                            </label>
                            <textarea
                                id="product-description-input"
                                name="description"
                                rows="4"
                                placeholder="Câu chuyện chế tác, chất liệu nổi bật và chi tiết hoàn thiện của sản phẩm..."
                                class="mt-2 w-full border border-[#E4E1DC] bg-white p-3.5 text-sm leading-relaxed text-[#111111] placeholder-[#9A968E] focus:border-[#B08D57] focus:outline-none"
                            >{{ old('description', $product?->description) }}</textarea>
                            @error('description')
                                <p class="mt-1 text-xs text-[#C0392B]">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </section>

                {{-- Technical Specifications Card --}}
                <section class="border border-[#E4E1DC] bg-white p-6">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h2 class="text-base font-semibold text-[#111111]">Thông số kỹ thuật</h2>
                        <button
                            id="product-apply-template-btn"
                            type="button"
                            class="border border-[#E4E1DC] bg-[#F6F4F0] px-3 py-1.5 text-xs font-medium text-[#111111] transition-colors hover:border-[#B08D57]"
                        >
                            Áp dụng mẫu danh mục
                        </button>
                    </div>
                    <p class="mt-1.5 text-xs leading-relaxed text-[#73706A]">
                        Mẫu thông số tự thay đổi theo danh mục — Đồng hồ: Bộ máy, Kích thước vỏ... · Quần áo: Chất liệu, Kích cỡ... · Trang sức: Đá chính, Trọng lượng... · Phụ kiện: Chất liệu, Kích thước...
                    </p>

                    <div id="product-specs-list" class="mt-5 space-y-3">
                        @foreach ($specRows as $idx => $spec)
                            <div data-spec-row class="grid grid-cols-1 gap-3 sm:grid-cols-12 sm:items-center">
                                <div class="sm:col-span-4">
                                    <input
                                        type="text"
                                        name="specifications[{{ $idx }}][spec_key]"
                                        value="{{ $spec['spec_key'] ?? '' }}"
                                        data-spec-key
                                        placeholder="Tên thông số"
                                        class="w-full border border-[#E4E1DC] bg-white px-3.5 py-2.5 text-sm text-[#111111] placeholder-[#9A968E] focus:border-[#B08D57] focus:outline-none"
                                    >
                                </div>
                                <div class="sm:col-span-7">
                                    <input
                                        type="text"
                                        name="specifications[{{ $idx }}][spec_value]"
                                        value="{{ $spec['spec_value'] ?? '' }}"
                                        data-spec-value
                                        placeholder="Giá trị thông số"
                                        class="w-full border border-[#E4E1DC] bg-white px-3.5 py-2.5 text-sm text-[#111111] placeholder-[#9A968E] focus:border-[#B08D57] focus:outline-none"
                                    >
                                </div>
                                <div class="flex justify-end sm:col-span-1">
                                    <button
                                        type="button"
                                        data-remove-spec
                                        title="Xóa thông số"
                                        class="inline-flex h-9 w-9 items-center justify-center border border-transparent text-[#6B6862] hover:border-[#E4E1DC] hover:text-[#C0392B]"
                                    >
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <button
                        id="product-add-spec-btn"
                        type="button"
                        class="mt-4 inline-flex items-center gap-2 border border-[#111111] bg-white px-4 py-2 text-sm font-medium text-[#111111] transition-colors hover:bg-[#F6F4F0]"
                    >
                        <span>+</span>
                        <span>Thêm thông số</span>
                    </button>
                </section>
            </div>

            {{-- Right Column: Thumbnail, Gallery Album, Featured Display --}}
            <div class="space-y-6 lg:col-span-4">
                {{-- Thumbnail Card --}}
                <section class="border border-[#E4E1DC] bg-white p-6">
                    <h2 class="text-base font-semibold text-[#111111]">
                        Ảnh đại diện {{ $isEdit ? '' : '*' }}
                    </h2>

                    <div class="mt-4 aspect-square w-full overflow-hidden border border-[#E4E1DC] bg-[#F6F4F0]">
                        @if ($isEdit)
                            <img
                                id="product-thumbnail-preview"
                                src="{{ $product->thumbnailUrl() }}"
                                alt="{{ $product->name }}"
                                class="h-full w-full object-cover"
                            >
                            <div id="product-thumbnail-placeholder" class="hidden h-full w-full flex-col items-center justify-center gap-2 text-xs text-[#9A968E]">
                                <span>Chưa chọn ảnh đại diện</span>
                            </div>
                        @else
                            <img
                                id="product-thumbnail-preview"
                                src=""
                                alt="Xem trước ảnh đại diện"
                                class="hidden h-full w-full object-cover"
                            >
                            <div id="product-thumbnail-placeholder" class="flex h-full w-full flex-col items-center justify-center gap-2 p-4 text-center text-xs text-[#9A968E]">
                                <svg class="h-8 w-8 text-[#B5B0A8]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/>
                                </svg>
                                <span>Tải lên ảnh đại diện sản phẩm (JPG, PNG, WEBP · Tối đa 4MB)</span>
                            </div>
                        @endif
                    </div>

                    <label
                        for="product-thumbnail-input"
                        class="mt-4 flex h-10 w-full cursor-pointer items-center justify-center gap-2 border border-[#111111] bg-white text-sm font-medium text-[#111111] transition-colors hover:bg-[#F6F4F0]"
                    >
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/>
                        </svg>
                        <span>{{ $isEdit ? 'Thay ảnh đại diện' : 'Chọn ảnh đại diện' }}</span>
                    </label>
                    <input
                        id="product-thumbnail-input"
                        type="file"
                        name="thumbnail"
                        accept="image/jpeg,image/png,image/webp"
                        class="sr-only"
                    >
                    @error('thumbnail')
                        <p class="mt-2 text-xs text-[#C0392B]">{{ $message }}</p>
                    @enderror
                </section>

                {{-- Gallery Album Card --}}
                <section class="border border-[#E4E1DC] bg-white p-6">
                    <h2 class="text-base font-semibold text-[#111111]">Album ảnh chi tiết</h2>

                    <div id="product-gallery-grid" class="mt-4 grid grid-cols-3 gap-3">
                        @if ($isEdit)
                            @foreach ($product->images as $index => $image)
                                <div
                                    data-gallery-card
                                    draggable="true"
                                    class="group relative aspect-square cursor-move border border-[#E4E1DC] bg-[#F6F4F0]"
                                >
                                    <input type="hidden" name="existing_image_ids[]" value="{{ $image->id }}">
                                    <img
                                        src="{{ $image->imageUrl() }}"
                                        alt="Ảnh chi tiết {{ $index + 1 }}"
                                        class="h-full w-full object-cover"
                                    >
                                    <span
                                        data-order-badge
                                        class="absolute left-1.5 top-1.5 inline-flex h-5 min-w-5 items-center justify-center bg-[#111111] px-1 text-[11px] font-semibold text-white"
                                    >
                                        {{ $index + 1 }}
                                    </span>
                                    <button
                                        type="button"
                                        data-remove-gallery-card
                                        aria-label="Xóa ảnh khỏi album"
                                        class="absolute right-1.5 top-1.5 inline-flex h-5 w-5 items-center justify-center bg-[#111111]/80 text-xs text-white transition-colors hover:bg-[#C0392B]"
                                    >
                                        ×
                                    </button>
                                </div>
                            @endforeach
                        @endif
                    </div>

                    <p class="mt-3 text-xs text-[#73706A]">
                        Kéo để sắp xếp thứ tự hiển thị (display_order).
                    </p>

                    <label
                        for="product-gallery-input"
                        class="mt-3 flex h-10 w-full cursor-pointer items-center justify-center gap-2 border border-[#111111] bg-white text-sm font-medium text-[#111111] transition-colors hover:bg-[#F6F4F0]"
                    >
                        <span>+</span>
                        <span>Thêm ảnh</span>
                    </label>
                    <input
                        id="product-gallery-input"
                        type="file"
                        name="gallery_images[]"
                        multiple
                        accept="image/jpeg,image/png,image/webp"
                        class="sr-only"
                    >
                    @error('gallery_images.*')
                        <p class="mt-2 text-xs text-[#C0392B]">{{ $message }}</p>
                    @enderror
                </section>

                {{-- Display / Pin to Homepage Card --}}
                <section class="border border-[#E4E1DC] bg-white p-6">
                    <h2 class="text-base font-semibold text-[#111111]">Hiển thị</h2>

                    <div class="mt-4 flex items-center justify-between gap-4">
                        <span class="text-sm text-[#111111]">Ghim sản phẩm nổi bật ra trang chủ</span>
                        <label class="relative inline-flex cursor-pointer items-center">
                            <input
                                id="product-featured-input"
                                type="checkbox"
                                name="is_featured"
                                value="1"
                                @checked(old('is_featured', $product?->is_featured ?? false))
                                class="sr-only"
                            >
                            <span
                                id="product-featured-track"
                                class="relative inline-flex h-6 w-11 items-center rounded-full bg-[#D8D4CD] transition-colors"
                            >
                                <span
                                    id="product-featured-knob"
                                    class="inline-block h-5 w-5 translate-x-0.5 rounded-full bg-white shadow-xs transition-transform"
                                ></span>
                            </span>
                        </label>
                    </div>
                </section>

                {{-- Form Actions --}}
                <div class="flex items-center justify-end gap-3">
                    <a
                        href="{{ route('admin.products.index') }}"
                        class="inline-flex h-11 items-center justify-center border border-[#111111] bg-white px-6 text-sm font-medium text-[#111111] transition-colors hover:bg-[#F6F4F0]"
                    >
                        Hủy
                    </a>
                    <button
                        type="submit"
                        class="inline-flex h-11 items-center justify-center bg-[#B08D57] px-6 text-sm font-medium text-white transition-colors hover:bg-[#9B7A47]"
                    >
                        Lưu sản phẩm
                    </button>
                </div>
            </div>
        </div>
    </form>
@endsection
