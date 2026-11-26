@props(['product'])

@php
    $detailUrl = \Illuminate\Support\Facades\Route::has('client.products.show')
        ? route('client.products.show', $product->slug)
        : url('/products/'.$product->slug);
@endphp

<article class="group flex flex-col">
    <div class="relative aspect-square overflow-hidden border border-[#E4E1DC]/60 bg-[#F6F4F0]">
        <a href="{{ $detailUrl }}" class="block h-full w-full">
            <img
                src="{{ $product->thumbnailUrl() }}"
                alt="{{ $product->name }}"
                loading="lazy"
                class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-[1.03]"
            >
        </a>

        <button
            type="button"
            data-wishlist-btn="{{ $product->id }}"
            aria-label="Thêm {{ $product->name }} vào yêu thích"
            class="absolute right-3 top-3 inline-flex h-9 w-9 items-center justify-center rounded-full border border-[#E4E1DC] bg-white text-[#111111] transition-colors hover:border-[#B08D57]"
        >
            <svg data-heart-icon class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
            </svg>
        </button>
    </div>

    <div class="mt-3.5">
        <p class="text-[11px] uppercase tracking-wider text-[#73706A]">
            {{ $product->reference_code ?? 'HVL99' }}
        </p>
        <h3 class="mt-1 text-[15px] font-medium leading-snug text-[#111111] transition-colors group-hover:text-[#B08D57]">
            <a href="{{ $detailUrl }}">
                {{ $product->name }}
            </a>
        </h3>
        <p class="mt-1 text-sm font-semibold tabular-nums text-[#111111]">
            {{ $product->formattedPrice() }}
        </p>
    </div>
</article>
