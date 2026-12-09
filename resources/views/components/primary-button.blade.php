@props(['href' => null])

@php
$classes = 'inline-flex items-center justify-center gap-2 rounded-lg bg-gradient-to-b from-amber-400 to-amber-500 px-6 py-2.5 text-sm font-semibold tracking-wide text-white ring-1 ring-inset ring-amber-600/40 shadow-sm transition duration-200 ease-out hover:from-amber-500 hover:to-amber-600 hover:shadow-md hover:shadow-amber-500/20 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2 active:from-amber-600 active:to-amber-600 disabled:cursor-not-allowed disabled:opacity-60';
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button {{ $attributes->merge(['type' => 'submit', 'class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
