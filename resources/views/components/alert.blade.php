@props(['type' => 'success'])

@php
    $styles = [
        'success' => 'bg-green-100 text-green-700',
        'error' => 'bg-red-100 text-red-700',
        'warning' => 'bg-amber-100 text-amber-700',
        'info' => 'bg-blue-100 text-blue-700',
    ];
@endphp

<div {{ $attributes->merge(['class' => 'mb-6 rounded-lg p-4 '.($styles[$type] ?? $styles['info'])]) }} role="alert">
    {{ $slot }}
</div>
