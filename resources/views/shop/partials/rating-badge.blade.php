@if ($reviewCount > 0)
    <a href="#reviews" class="inline-flex w-fit items-center gap-2.5 rounded-full bg-white px-3 py-1.5 shadow-sm ring-1 ring-gray-100 transition hover:ring-amber-200">
        <x-star-rating :rating="$averageRating" size="h-4 w-4" />
        <span class="text-sm font-semibold text-gray-800">{{ number_format($averageRating, 1) }}</span>
        <span class="text-xs font-medium text-gray-400">
            {{ $reviewCount }} {{ \Illuminate\Support\Str::plural('review', $reviewCount) }}
        </span>
    </a>
@else
    <a href="#reviews" class="inline-flex w-fit items-center gap-2 text-sm text-gray-400 hover:text-amber-700">
        <x-star-rating :rating="0" size="h-4 w-4" />
        No reviews yet — be the first
    </a>
@endif
