@props(['name'])

<div {{ $attributes->merge(['class' => 'flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-amber-500 text-sm font-bold text-gray-900']) }}>
    {{ strtoupper(substr($name, 0, 1)) }}
</div>
