<x-guest-layout>

    <div class="mb-8">
        <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-amber-600">
            Secure area
        </p>

        <h2 class="mt-3 text-3xl font-semibold tracking-tight text-slate-900">
            Confirm your password
        </h2>

        <p class="mt-2 text-sm leading-6 text-slate-500">
            Please confirm your password before continuing to this protected area.
        </p>
    </div>

    <form data-ajax method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="password" :value="__('Password')" class="text-slate-700" />

            <div x-data="{ show: false }" class="relative mt-2">
                <x-text-input id="password" class="block w-full" type="password" name="password"
                    style="padding-right: 4.25rem"
                    x-bind:type="show ? 'text' : 'password'"
                    required autofocus autocomplete="current-password" />

                <button type="button" @click="show = !show"
                    class="absolute inset-y-0 right-0 flex items-center px-4 text-xs font-semibold text-slate-500 transition hover:text-amber-700"
                    x-text="show ? 'Hide' : 'Show'">
                    Show
                </button>
            </div>

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <x-primary-button class="w-full">
            {{ __('Confirm and continue') }}
        </x-primary-button>
    </form>

    <div class="mt-8 border-t border-stone-200 pt-6 text-center">
        <a href="{{ route('dashboard') }}"
            class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 transition hover:text-amber-700">
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 12H5m6 6l-6-6 6-6" />
            </svg>
            Back to dashboard
        </a>
    </div>

</x-guest-layout>

