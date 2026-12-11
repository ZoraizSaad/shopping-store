<x-guest-layout>

    <div class="mb-8">
        <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-amber-600">
            Join {{ config('app.name', 'Amber Store') }}
        </p>

        <h2 class="mt-3 text-3xl font-semibold tracking-tight text-slate-900">
            Create your account
        </h2>

        <p class="mt-2 text-sm leading-6 text-slate-500">
            Set up your details to start shopping and track your orders.
        </p>
    </div>

    <form data-ajax method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

            <div>
                <x-input-label for="name" :value="__('Full name')" class="text-slate-700" />
                <x-text-input id="name" class="mt-2 block w-full" type="text" name="name"
                    :value="old('name')" placeholder="Your name" required autofocus autocomplete="name" />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="phone" :value="__('Phone number')" class="text-slate-700" />
                <x-text-input id="phone" class="mt-2 block w-full" type="tel" name="phone"
                    :value="old('phone')" placeholder="98XXXXXXXX" required autocomplete="tel" />
                <x-input-error :messages="$errors->get('phone')" class="mt-2" />
            </div>

            <div class="sm:col-span-2">
                <x-input-label for="email" :value="__('Email address')" class="text-slate-700" />
                <x-text-input id="email" class="mt-2 block w-full" type="email" name="email"
                    :value="old('email')" placeholder="you@example.com" required autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div class="sm:col-span-2">
                <x-input-label for="address" :value="__('Delivery address')" class="text-slate-700" />
                <x-text-input id="address" class="mt-2 block w-full" type="text" name="address"
                    :value="old('address')" placeholder="Street, city" required autocomplete="street-address" />
                <x-input-error :messages="$errors->get('address')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="password" :value="__('Password')" class="text-slate-700" />

                <div x-data="{ show: false }" class="relative mt-2">
                    <x-text-input id="password" class="block w-full" type="password" name="password"
                        style="padding-right: 4.25rem"
                        x-bind:type="show ? 'text' : 'password'"
                        required autocomplete="new-password" />

                    <button type="button" @click="show = !show"
                        class="absolute inset-y-0 right-0 flex items-center px-4 text-xs font-semibold text-slate-500 transition hover:text-amber-700"
                        x-text="show ? 'Hide' : 'Show'">
                        Show
                    </button>
                </div>

                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="password_confirmation" :value="__('Confirm password')" class="text-slate-700" />
                <x-text-input id="password_confirmation" class="mt-2 block w-full" type="password"
                    name="password_confirmation" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

        </div>

        <x-primary-button class="w-full">
            {{ __('Create account') }}
        </x-primary-button>

        <p class="flex items-center justify-center gap-1.5 text-[11px] font-medium text-slate-400">
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3l7 3v5c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6l7-3z" />
            </svg>
            Your details stay private and secure
        </p>
    </form>

    <p class="mt-6 text-center text-sm text-slate-500">
        Already have an account?
        <a href="{{ route('login') }}"
            class="font-semibold text-amber-700 underline-offset-4 transition hover:text-amber-800 hover:underline">
            Sign in
        </a>
    </p>

    <div class="mt-8 border-t border-stone-200 pt-6 text-center">
        <a href="{{ route('home') }}"
            class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 transition hover:text-amber-700">
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 12H5m6 6l-6-6 6-6" />
            </svg>
            Back to store
        </a>
    </div>

</x-guest-layout>

