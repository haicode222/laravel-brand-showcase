@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Phân trang" class="flex items-center gap-1.5">
        @if (! $paginator->onFirstPage())
            <a
                href="{{ $paginator->previousPageUrl() }}"
                rel="prev"
                aria-label="Trang trước"
                class="inline-flex h-9 w-9 items-center justify-center border border-[#E4E1DC] bg-white text-sm text-[#111111] transition-colors hover:border-[#111111]"
            >
                ←
            </a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="inline-flex h-9 w-9 items-center justify-center text-sm text-[#6B6862]">
                    {{ $element }}
                </span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page === $paginator->currentPage())
                        <span
                            aria-current="page"
                            class="inline-flex h-9 w-9 items-center justify-center bg-[#111111] text-sm font-medium text-white"
                        >
                            {{ $page }}
                        </span>
                    @else
                        <a
                            href="{{ $url }}"
                            class="inline-flex h-9 w-9 items-center justify-center border border-[#E4E1DC] bg-white text-sm text-[#111111] transition-colors hover:border-[#111111]"
                        >
                            {{ $page }}
                        </a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a
                href="{{ $paginator->nextPageUrl() }}"
                rel="next"
                aria-label="Trang sau"
                class="inline-flex h-9 w-9 items-center justify-center border border-[#E4E1DC] bg-white text-sm text-[#111111] transition-colors hover:border-[#111111]"
            >
                →
            </a>
        @endif
    </nav>
@endif
