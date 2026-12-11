<x-guest-layout>

    <div class="mb-8">
        <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-amber-600">
            Choose a new password
        </p>

        <h2 class="mt-3 text-3xl font-semibold tracking-tight text-slate-900">
            Reset your password
        </h2>

        <p class="mt-2 text-sm leading-6 text-slate-500">
            Create a strong new password for your account. You'll use it the next time you sign in.
        </p>
    </div>

    <form data-ajax method="POST" action="{{ route('password.store') }}" class="space-y-5">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <x-input-label for="email" :value="__('Email address')" class="text-slate-700" />

            <x-text-input id="email" class="mt-2 block w-full" type="email" name="email"
                :value="old('email', $request->email)" required autofocus autocomplete="username" />

            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" :value="__('New password')" class="text-slate-700" />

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
            <x-input-label for="password_confirmation" :value="__('Confirm new password')" class="text-slate-700" />

            <div x-data="{ show: false }" class="relative mt-2">
                <x-text-input id="password_confirmation" class="block w-full" type="password"
                    name="password_confirmation"
                    style="padding-right: 4.25rem"
                    x-bind:type="show ? 'text' : 'password'"
                    required autocomplete="new-password" />

                <button type="button" @click="show = !show"
                    class="absolute inset-y-0 right-0 flex items-center px-4 text-xs font-semibold text-slate-500 transition hover:text-amber-700"
                    x-text="show ? 'Hide' : 'Show'">
                    Show
                </button>
            </div>

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <x-primary-button class="w-full">
            {{ __('Reset password') }}
        </x-primary-button>
    </form>

</x-guest-layout>

