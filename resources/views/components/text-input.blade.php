
@props(['disabled' => false])

<!-- @disabled($disabled) is a Laravel Blade directive that conditionally adds the HTML disabled attribute to an input. -->
<input
    @disabled($disabled)
    {{ $attributes->merge([
        'class' => 'w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 placeholder:text-gray-400 shadow-sm transition duration-200 ease-in-out hover:border-gray-400 focus:border-gray-900 focus:outline-none focus:ring-1 focus:ring-gray-900 disabled:cursor-not-allowed disabled:bg-gray-50 disabled:text-gray-500 disabled:opacity-70'
    ]) }}
>
