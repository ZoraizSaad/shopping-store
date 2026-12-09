<x-app-layout>

    <div class="min-h-screen bg-gray-50 py-10">

        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Header -->
            <x-page-header
                title="Edit Profile"
                subtitle="Update your account details."
            />

            <x-card class="p-6 sm:p-8">

                <form method="POST" action="{{ route('profile.update') }}">

                    @csrf
                    @method('PATCH')

                    <!-- Name -->
                    <div class="mb-6">

                        <x-input-label for="name" :value="__('Name')" />

                        <x-text-input id="name" name="name" type="text" class="mt-2 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />

                        <x-input-error :messages="$errors->get('name')" class="mt-2" />

                    </div>

                    <!-- Email -->
                    <div class="mb-6">

                        <x-input-label for="email" :value="__('Email')" />

                        <x-text-input id="email" name="email" type="email" class="mt-2 block w-full" :value="old('email', $user->email)" required autocomplete="username" />

                        <x-input-error :messages="$errors->get('email')" class="mt-2" />

                    </div>

                    <!-- Phone -->
                    <div class="mb-6">

                        <x-input-label for="phone" :value="__('Phone Number')" />

                        <x-text-input id="phone" name="phone" type="tel" class="mt-2 block w-full" :value="old('phone', $user->phone)" required autocomplete="tel" />

                        <x-input-error :messages="$errors->get('phone')" class="mt-2" />

                    </div>

                    <!-- Address -->
                    <div class="mb-6">

                        <x-input-label for="address" :value="__('Address')" />

                        <x-text-input id="address" name="address" type="text" class="mt-2 block w-full" :value="old('address', $user->address)" required autocomplete="street-address" />

                        <x-input-error :messages="$errors->get('address')" class="mt-2" />

                    </div>

                    <div class="flex items-center justify-end gap-3">

                        <x-secondary-button :href="route('profile.show')">
                            Cancel
                        </x-secondary-button>

                        <x-primary-button>
                            Save Changes
                        </x-primary-button>

                    </div>

                </form>

            </x-card>

        </div>

    </div>

</x-app-layout>
