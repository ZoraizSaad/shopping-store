<x-app-layout>

    <div class="min-h-screen bg-gray-50 py-10">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <x-page-header
                :title="'Hi, '.$user->name"
                subtitle="Welcome to your profile page."
            />

            <x-flash-message />

            <x-card>

                <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between">

                    <h2 class="text-lg font-semibold text-gray-800">
                        Profile Details
                    </h2>

                    <x-secondary-button :href="route('profile.edit')">
                        Edit Profile
                    </x-secondary-button>

                </div>

                <div class="px-6 py-6">

                    <div class="flex items-center gap-4">

                        <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full bg-amber-500 text-2xl font-bold text-gray-900">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>

                        <div>

                            <p class="text-lg font-semibold text-gray-800">
                                {{ $user->name }}
                            </p>

                            <p class="text-sm text-gray-500">
                                {{ $user->email }}
                            </p>

                        </div>

                    </div>

                    <dl class="mt-8 grid grid-cols-1 sm:grid-cols-2 gap-4">

                        <div class="rounded-xl border border-gray-100 bg-gray-50 px-4 py-3">

                            <dt class="text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Phone
                            </dt>

                            <dd class="mt-1 text-sm font-medium text-gray-800">
                                {{ $user->phone ?? '—' }}
                            </dd>

                        </div>

                        <div class="rounded-xl border border-gray-100 bg-gray-50 px-4 py-3">

                            <dt class="text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Address
                            </dt>

                            <dd class="mt-1 text-sm font-medium text-gray-800">
                                {{ $user->address ?? '—' }}
                            </dd>

                        </div>

                        <div class="rounded-xl border border-gray-100 bg-gray-50 px-4 py-3">

                            <dt class="text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Role
                            </dt>

                            <dd class="mt-2">
                                <x-role-badge :role="$user->role" />
                            </dd>

                        </div>

                        <div class="rounded-xl border border-gray-100 bg-gray-50 px-4 py-3">

                            <dt class="text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Joined
                            </dt>

                            <dd class="mt-1 text-sm font-medium text-gray-800">
                                {{ $user->created_at->format('M d, Y') }}
                            </dd>

                        </div>

                    </dl>

                </div>

            </x-card>

        </div>

    </div>

</x-app-layout>
