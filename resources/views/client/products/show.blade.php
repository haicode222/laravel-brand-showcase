@extends('layouts.client')

@section('title', "{$product->name} — HVL99")

@section('content')
    <div class="mx-auto max-w-[1440px] px-5 py-10 sm:px-10 lg:px-20">
        {{-- Breadcrumb --}}
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-[#6B6862]">
            <a href="{{ route('client.home') }}" class="hover:text-[#111111]">Trang chủ</a>
            <span>/</span>
            <a href="{{ route('client.products.index') }}" class="hover:text-[#111111]">Tất cả sản phẩm</a>
            @if ($product->category)
                <span>/</span>
                <a href="{{ route('client.products.category', $product->category->slug) }}" class="hover:text-[#111111]">
                    {{ $product->category->name }}
                </a>
            @endif
            <span>/</span>
            <span class="text-[#111111]">{{ $product->name }}</span>
        </nav>

        {{-- Product Showcase Split --}}
        <div class="mt-8 grid grid-cols-1 gap-12 lg:grid-cols-12">
            {{-- Left Column: Main Showcase Image & Switchable Gallery --}}
            <div class="lg:col-span-7">
                <div class="aspect-square w-full overflow-hidden border border-[#E4E1DC]/70 bg-[#F6F4F0]">
                    <img
                        id="detail-main-image"
                        src="{{ $galleryUrls[0] ?? $product->thumbnailUrl() }}"
                        alt="{{ $product->name }}"
                        class="h-full w-full object-cover transition-opacity duration-200"
                    >
                </div>

                @if (count($galleryUrls) > 1)
                    <div class="mt-4 grid grid-cols-4 gap-4">
                        @foreach ($galleryUrls as $index => $imageUrl)
                            <button
                                type="button"
                                data-gallery-thumb="{{ $imageUrl }}"
                                aria-label="Xem ảnh {{ $index + 1 }} của {{ $product->name }}"
                                class="aspect-square overflow-hidden border bg-[#F6F4F0] transition-all {{ $index === 0 ? 'border-[#E4E1DC] border-b-2 border-b-[#111111]' : 'border-[#E4E1DC] opacity-75 hover:opacity-100' }}"
                            >
                                <img
                                    src="{{ $imageUrl }}"
                                    alt="{{ $product->name }} — góc nhìn {{ $index + 1 }}"
                                    class="h-full w-full object-cover"
                                >
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Right Column: Details, Wishlist Action, and Category-Specific Specifications --}}
            <div class="lg:col-span-5">
                @if ($product->category)
                    <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-[#B08D57]">
                        {{ $product->category->name }}
                    </p>
                @endif

                <h1 class="mt-2 text-3xl font-bold leading-tight tracking-tight text-[#111111]">
                    {{ $product->name }}
                </h1>

                <p class="mt-2 text-xs text-[#73706A]">
                    Mã tham chiếu: <span class="font-medium text-[#111111]">{{ $product->reference_code ?? '—' }}</span>
                </p>

                <p class="mt-5 text-2xl font-bold tabular-nums text-[#111111]">
                    {{ $product->formattedPrice() }}
                </p>

                @if ($product->description || $product->summary)
                    <div class="mt-5 space-y-2 text-sm leading-relaxed text-[#4A4742]">
                        @if ($product->summary && $product->description)
                            <p class="font-medium text-[#111111]">{{ $product->summary }}</p>
                        @endif
                        <p>{{ $product->description ?: $product->summary }}</p>
                    </div>
                @endif

                {{-- Actions --}}
                <div class="mt-7 grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <button
                        type="button"
                        data-wishlist-btn="{{ $product->id }}"
                        data-wishlist-variant="detail"
                        class="inline-flex h-11 items-center justify-center gap-2 bg-[#B08D57] px-5 text-sm font-medium text-white transition-colors hover:bg-[#9B7A47]"
                    >
                        <svg data-heart-icon class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
                        </svg>
                        <span data-wishlist-label>Thêm vào yêu thích</span>
                    </button>

                    <a
                        href="{{ $product->category ? route('client.products.category', $product->category->slug) : route('client.products.index') }}"
                        class="inline-flex h-11 items-center justify-center border border-[#111111] bg-white px-5 text-sm font-medium text-[#111111] transition-colors hover:bg-[#F6F4F0]"
                    >
                        Quay lại danh sách
                    </a>
                </div>

                {{-- Catalog Notice --}}
                <div class="mt-5 border border-[#E4E1DC]/80 bg-[#F6F4F0] px-4 py-3.5 text-xs leading-relaxed text-[#6B6862]">
                    Sản phẩm chỉ trưng bày trên website. Vui lòng đến đại lý hoặc cửa hàng chính thức để trải nghiệm và mua hàng.
                </div>

                {{-- Category-Specific Technical Specifications --}}
                <div class="mt-9">
                    <div class="flex items-center justify-between gap-2 pb-3">
                        <h2 class="text-base font-semibold text-[#111111]">Thông số kỹ thuật</h2>
                        @if ($product->category)
                            <span class="border border-[#E4E1DC] bg-[#F6F4F0] px-2.5 py-0.5 text-[11px] font-medium text-[#6B6862]">
                                {{ $product->category->name }}
                            </span>
                        @endif
                    </div>

                    @if (count($specifications) === 0)
                        <p class="border-t border-[#E4E1DC] py-4 text-sm text-[#6B6862]">
                            Thông số kỹ thuật đang được cập nhật.
                        </p>
                    @else
                        <dl class="divide-y divide-[#E4E1DC] border-y border-[#E4E1DC]">
                            @foreach ($specifications as $spec)
                                <div class="grid grid-cols-12 gap-4 py-3 text-sm">
                                    <dt class="col-span-5 text-[#6B6862]">{{ $spec['spec_key'] }}</dt>
                                    <dd class="col-span-7 font-medium text-[#111111]">{{ $spec['spec_value'] }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Related Products --}}
    @if ($relatedProducts->isNotEmpty())
        <section class="mt-16 border-t border-[#E4E1DC] bg-[#F6F4F0] py-16">
            <div class="mx-auto max-w-[1440px] px-5 sm:px-10 lg:px-20">
                <h2 class="text-2xl font-bold tracking-tight text-[#111111]">Có thể bạn cũng thích</h2>

                <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($relatedProducts as $related)
                        <x-client.product-card :product="$related" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const mainImg = document.getElementById('detail-main-image');
            const thumbs = Array.from(document.querySelectorAll('[data-gallery-thumb]'));

            thumbs.forEach((btn) => {
                btn.addEventListener('click', () => {
                    const nextSrc = btn.getAttribute('data-gallery-thumb');
                    if (!mainImg || !nextSrc) {
                        return;
                    }
                    mainImg.src = nextSrc;

                    thumbs.forEach((item) => {
                        const isActive = item === btn;
                        item.classList.toggle('border-b-2', isActive);
                        item.classList.toggle('border-b-[#111111]', isActive);
                        item.classList.toggle('opacity-75', !isActive);
                    });
                });
            });
        });
    </script>
@endpush
