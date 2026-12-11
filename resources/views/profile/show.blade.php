<x-app-layout>

    <div class="min-h-screen bg-gray-50 py-10">

        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">

            <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.18em] text-amber-700">My account</p>
                    <h1 class="mt-2 text-3xl font-bold tracking-tight text-gray-900">Profile</h1>
                    <p class="mt-2 text-sm text-gray-500">Manage your personal details and account security.</p>
                </div>

                <div class="flex flex-wrap gap-3">
                    <x-secondary-button :href="route('profile.password.edit')">
                        Change password
                    </x-secondary-button>
                    <x-primary-button :href="route('profile.edit')">
                        Edit profile
                    </x-primary-button>
                </div>
            </div>

            <x-flash-message />

            <div class="overflow-hidden rounded-3xl border border-gray-100 bg-white shadow-sm">
                <div class="relative border-b border-gray-100 bg-gradient-to-r from-amber-50 via-white to-orange-50 px-6 py-8 sm:px-8">
                    <div class="pointer-events-none absolute -right-10 -top-10 h-40 w-40 rounded-full bg-amber-200/40 blur-3xl"></div>

                    <div class="relative flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-center gap-4 sm:gap-5">
                            <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-2xl bg-amber-500 text-3xl font-bold text-white shadow-lg shadow-amber-200">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>

                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2.5">
                                    <h2 class="truncate text-2xl font-bold text-gray-900">{{ $user->name }}</h2>
                                    <x-role-badge :role="$user->role" />
                                </div>
                                <p class="mt-1 truncate text-sm text-gray-600">{{ $user->email }}</p>
                                <p class="mt-2 text-xs font-medium uppercase tracking-wider text-gray-400">
                                    Member since {{ $user->created_at->format('F Y') }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 rounded-2xl border border-amber-100 bg-white/80 px-4 py-3 backdrop-blur">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-5m5.618-3.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-900">Account active</p>
                                <p class="text-xs text-gray-500">Your profile details are kept private.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="p-6 sm:p-8">
                    <div class="mb-5 flex items-center justify-between gap-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">Personal details</h3>
                            <p class="mt-1 text-sm text-gray-500">The information used for your account and deliveries.</p>
                        </div>
                    </div>

                    <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                        <div class="rounded-2xl border border-gray-100 bg-gray-50/70 p-5 transition hover:border-amber-100 hover:bg-amber-50/30">
                            <div class="flex items-start gap-3">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white text-amber-600 shadow-sm ring-1 ring-gray-100">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                </span>
                                <div class="min-w-0">
                                    <dt class="text-xs font-semibold uppercase tracking-wider text-gray-500">Full name</dt>
                                    <dd class="mt-1.5 text-sm font-medium text-gray-900">{{ $user->name }}</dd>
                                </div>
                            </div>
                        </div>

                        <div class="rounded-2xl border border-gray-100 bg-gray-50/70 p-5 transition hover:border-amber-100 hover:bg-amber-50/30">
                            <div class="flex items-start gap-3">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white text-amber-600 shadow-sm ring-1 ring-gray-100">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </span>
                                <div class="min-w-0">
                                    <dt class="text-xs font-semibold uppercase tracking-wider text-gray-500">Email address</dt>
                                    <dd class="mt-1.5 break-words text-sm font-medium text-gray-900">{{ $user->email }}</dd>
                                </div>
                            </div>
                        </div>

                        <div class="rounded-2xl border border-gray-100 bg-gray-50/70 p-5 transition hover:border-amber-100 hover:bg-amber-50/30">
                            <div class="flex items-start gap-3">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white text-amber-600 shadow-sm ring-1 ring-gray-100">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 5a2 2 0 012-2h2.28a1 1 0 01.95.68l1.2 3.6a1 1 0 01-.5 1.2l-1.52.87a11.04 11.04 0 005.54 5.54l.87-1.52a1 1 0 011.2-.5l3.6 1.2a1 1 0 01.68.95V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                    </svg>
                                </span>
                                <div class="min-w-0">
                                    <dt class="text-xs font-semibold uppercase tracking-wider text-gray-500">Phone number</dt>
                                    <dd class="mt-1.5 text-sm font-medium {{ $user->phone ? 'text-gray-900' : 'text-gray-400' }}">
                                        {{ $user->phone ?: 'Not added yet' }}
                                    </dd>
                                </div>
                            </div>
                        </div>

                        <div class="rounded-2xl border border-gray-100 bg-gray-50/70 p-5 transition hover:border-amber-100 hover:bg-amber-50/30">
                            <div class="flex items-start gap-3">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white text-amber-600 shadow-sm ring-1 ring-gray-100">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </span>
                                <div class="min-w-0">
                                    <dt class="text-xs font-semibold uppercase tracking-wider text-gray-500">Address</dt>
                                    <dd class="mt-1.5 text-sm font-medium {{ $user->address ? 'text-gray-900' : 'text-gray-400' }}">
                                        {{ $user->address ?: 'Not added yet' }}
                                    </dd>
                                </div>
                            </div>
                        </div>

                    </dl>

                    <div class="mt-6 flex flex-col gap-3 rounded-2xl border border-gray-100 bg-white p-4 sm:flex-row sm:items-center sm:justify-between sm:p-5">
                        <div class="flex items-start gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </span>
                            <div>
                                <p class="text-sm font-semibold text-gray-900">Password & security</p>
                                <p class="mt-0.5 text-sm text-gray-500">Use a strong password to keep your account safe.</p>
                            </div>
                        </div>

                        <a href="{{ route('profile.password.edit') }}"
                            class="inline-flex items-center justify-center rounded-xl border border-amber-200 bg-amber-50 px-4 py-2.5 text-sm font-semibold text-amber-700 transition hover:bg-amber-100">
                            Change password
                        </a>
                    </div>
                </div>
            </div>

        </div>

    </div>

</x-app-layout>
