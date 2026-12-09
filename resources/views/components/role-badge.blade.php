@props(['role'])

@if ($role === \App\Models\User::ROLE_ADMIN)

    <span class="inline-flex items-center rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">
        Admin
    </span>

@else

    <span class="inline-flex items-center rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600">
        User
    </span>

@endif
