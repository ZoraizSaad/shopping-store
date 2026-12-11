<x-app-layout>

    <div class="min-h-screen bg-gray-50 py-10">

        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.18em] text-amber-700">My account</p>
                    <h1 class="mt-2 text-3xl font-bold tracking-tight text-gray-900">Edit profile</h1>
                    <p class="mt-2 text-sm text-gray-500">Update your personal information and delivery details.</p>
                </div>

                <x-secondary-button :href="route('profile.show')">
                    Back to profile
                </x-secondary-button>
            </div>

            <x-flash-message />

            <div class="overflow-hidden rounded-3xl border border-gray-100 bg-white shadow-sm">
                <div class="border-b border-gray-100 bg-gradient-to-r from-amber-50/70 via-white to-white px-6 py-5 sm:px-8">
                    <div class="flex items-center gap-4">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-500 text-lg font-bold text-white shadow-sm">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-900">{{ $user->name }}</p>
                            <p class="text-xs text-gray-500">{{ $user->email }}</p>
                        </div>
                    </div>
                </div>

                <form method="POST" action="{{ route('profile.update') }}" class="p-6 sm:p-8">
                    @csrf
                    @method('PATCH')

                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <x-input-label for="name" :value="__('Name')" />
                            <x-text-input id="name" name="name" type="text" class="mt-2 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="email" :value="__('Email')" />
                            <x-text-input id="email" name="email" type="email" class="mt-2 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="phone" :value="__('Phone Number')" />
                            <x-text-input id="phone" name="phone" type="tel" class="mt-2 block w-full" :value="old('phone', $user->phone)" required autocomplete="tel" />
                            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                        </div>

                        <div class="sm:col-span-2">
                            <x-input-label for="address" :value="__('Address')" />
                            <x-text-input id="address" name="address" type="text" class="mt-2 block w-full" :value="old('address', $user->address)" required autocomplete="street-address" />
                            <x-input-error :messages="$errors->get('address')" class="mt-2" />
                        </div>
                    </div>

                    <div class="mt-8 flex items-center justify-end gap-3 border-t border-gray-100 pt-6">
                        <x-secondary-button :href="route('profile.show')">
                            Cancel
                        </x-secondary-button>

                        <x-primary-button>
                            Save Changes
                        </x-primary-button>
                    </div>

                </form>
            </div>

        </div>

    </div>

</x-app-layout>
