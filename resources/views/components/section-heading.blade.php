@props(['title', 'subtitle' => null, 'link' => null, 'linkLabel' => 'View all'])

<div class="mb-7 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">

    <div>
        <h2 class="text-2xl font-bold tracking-tight text-gray-900">{{ $title }}</h2>

        @if ($subtitle)
            <p class="mt-1.5 text-sm text-gray-500">{{ $subtitle }}</p>
        @endif
    </div>

    @if ($link)
        <a href="{{ $link }}"
            class="inline-flex items-center gap-1.5 text-sm font-semibold text-amber-700 hover:text-amber-800">
            {{ $linkLabel }}
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-6-6l6 6-6 6" />
            </svg>
        </a>
    @endif

</div>
