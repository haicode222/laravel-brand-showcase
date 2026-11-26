@props([
    'active' => false,
    'url',
    'key' => 'is_featured',
    'label' => 'Chuyển trạng thái',
])

<button
    type="button"
    role="switch"
    aria-checked="{{ $active ? 'true' : 'false' }}"
    aria-label="{{ $label }}"
    data-ajax-toggle
    data-url="{{ $url }}"
    data-key="{{ $key }}"
    data-active="{{ $active ? '1' : '0' }}"
    {{ $attributes->merge([
        'class' => 'relative inline-flex h-6 w-11 shrink-0 cursor-pointer items-center rounded-full transition-colors duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#B08D57] ' . ($active ? 'bg-[#B08D57]' : 'bg-[#D8D4CD]'),
    ]) }}
>
    <span
        data-toggle-knob
        class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow-xs transition-transform duration-200 {{ $active ? 'translate-x-5' : 'translate-x-0.5' }}"
    ></span>
</button>
