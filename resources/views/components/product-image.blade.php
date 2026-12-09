@props(['product', 'class' => 'h-full w-full object-cover'])

@php
    $src = $product->imageUrl();
@endphp

@if ($src)
    <img
        src="{{ $src }}"
        alt="{{ $product->name }}"
        loading="lazy"
        {{ $attributes->merge(['class' => $class]) }}
        onerror="this.onerror=null;this.src='{{ asset('images/placeholder-product.svg') }}';"
    >
@else
    <div {{ $attributes->merge(['class' => 'flex items-center justify-center bg-gradient-to-br from-amber-50 to-amber-100 text-amber-300']) }}>
        <svg class="h-14 w-14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.3"
                d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
        </svg>
    </div>
@endif
