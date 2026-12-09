@props(['disabled' => false])

<input
    type="file"
    @disabled($disabled)
    {{ $attributes->merge([
        'class' => 'block w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm transition duration-200 ease-in-out file:mr-4 file:rounded-lg file:border-0 file:bg-amber-500 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:border-gray-400 hover:file:bg-amber-600 focus:border-gray-900 focus:outline-none focus:ring-1 focus:ring-gray-900 disabled:cursor-not-allowed disabled:opacity-70'
    ]) }}
>
