@props(['rating' => 0, 'size' => 'h-4 w-4'])

@php
    $filledStars = (int) round(max(0, min(5, (float) $rating)));
@endphp

<div {{ $attributes->merge(['class' => 'flex items-center gap-0.5']) }}
    aria-label="{{ number_format((float) $rating, 1) }} out of 5 stars">
    @for ($star = 1; $star <= 5; $star++)
        <svg class="{{ $size }} {{ $star <= $filledStars ? 'text-amber-500' : 'text-gray-200' }}"
            fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
            <path d="M9.05 2.93c.3-.92 1.6-.92 1.9 0l1.28 3.95a1 1 0 00.95.69h4.15c.97 0 1.37 1.24.59 1.81l-3.36 2.44a1 1 0 00-.36 1.12l1.28 3.95c.3.92-.75 1.69-1.54 1.12l-3.35-2.44a1 1 0 00-1.18 0l-3.35 2.44c-.79.57-1.84-.2-1.54-1.12l1.28-3.95a1 1 0 00-.36-1.12L2.08 9.38c-.78-.57-.38-1.81.6-1.81h4.14a1 1 0 00.95-.69l1.28-3.95z" />
        </svg>
    @endfor
</div>
