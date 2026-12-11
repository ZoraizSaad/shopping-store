@props(['active' => false])

<a {{ $attributes->merge([
    'class' => 'flex w-full items-center gap-2.5 rounded-xl px-3 py-2.5 text-start text-sm font-medium transition duration-150 ease-in-out focus:outline-none ' .
        ($active
            ? 'bg-amber-50 text-amber-700'
            : 'text-gray-700 hover:bg-amber-50 hover:text-amber-700 focus:bg-amber-50 focus:text-amber-700')
]) }}>{{ $slot }}</a>
