<x-guest-layout>

    <div class="mb-8">
        <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-amber-600">
            Welcome back
        </p>

        <h2 class="mt-3 text-3xl font-semibold tracking-tight text-slate-900">
            Sign in to your account
        </h2>

        <p class="mt-2 text-sm leading-6 text-slate-500">
            Enter your details to continue shopping your favourite finds.
        </p>
    </div>

    <x-auth-session-status class="mb-5" :status="session('status')" />

    <form data-ajax method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email address')" class="text-slate-700" />

            <x-text-input id="email" class="mt-2 block w-full" type="email" name="email"
                :value="old('email')" placeholder="you@example.com" required autofocus autocomplete="username" />

            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <div class="flex items-center justify-between gap-3">
                <x-input-label for="password" :value="__('Password')" class="text-slate-700" />

                <a href="{{ route('password.request') }}"
                    class="text-xs font-semibold text-amber-700 transition hover:text-amber-800">
                    Forgot password?
                </a>
            </div>

            <div x-data="{ show: false }" class="relative mt-2">
                <x-text-input id="password" class="block w-full" type="password" name="password"
                    style="padding-right: 4.25rem"
                    x-bind:type="show ? 'text' : 'password'"
                    required autocomplete="current-password" />

                <button type="button" @click="show = !show"
                    class="absolute inset-y-0 right-0 flex items-center px-4 text-xs font-semibold text-slate-500 transition hover:text-amber-700"
                    x-text="show ? 'Hide' : 'Show'">
                    Show
                </button>
            </div>

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <x-primary-button class="w-full">
            {{ __('Sign in') }}
        </x-primary-button>

        <p class="flex items-center justify-center gap-1.5 text-[11px] font-medium text-slate-400">
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zM7 11V7a5 5 0 0110 0v4" />
            </svg>
            Secure, encrypted sign in
        </p>
    </form>

    <p class="mt-6 text-center text-sm text-slate-500">
        New to {{ config('app.name', 'Amber Store') }}?
        <a href="{{ route('register') }}"
            class="font-semibold text-amber-700 underline-offset-4 transition hover:text-amber-800 hover:underline">
            Create an account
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

