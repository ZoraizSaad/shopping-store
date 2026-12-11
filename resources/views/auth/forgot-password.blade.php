<x-guest-layout>

    <div class="mb-8">
        <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-amber-600">
            Account recovery
        </p>

        <h2 class="mt-3 text-3xl font-semibold tracking-tight text-slate-900">
            Forgot your password?
        </h2>

        <p class="mt-2 text-sm leading-6 text-slate-500">
            No problem. Enter the email address linked to your account and we'll send you a secure password reset link.
        </p>
    </div>

    <x-auth-session-status class="mb-5" :status="session('status')" />

    <form data-ajax method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email address')" class="text-slate-700" />

            <x-text-input id="email" class="mt-2 block w-full" type="email" name="email"
                :value="old('email')" placeholder="you@example.com" required autofocus autocomplete="username" />

            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <x-primary-button class="w-full">
            {{ __('Email password reset link') }}
        </x-primary-button>
    </form>

    <div class="mt-8 border-t border-stone-200 pt-6 text-center">
        <a href="{{ route('login') }}"
            class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 transition hover:text-amber-700">
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 12H5m6 6l-6-6 6-6" />
            </svg>
            Back to sign in
        </a>
    </div>

</x-guest-layout>

