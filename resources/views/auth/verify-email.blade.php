<x-guest-layout>

    <div class="mb-8">
        <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-amber-600">
            One last step
        </p>

        <h2 class="mt-3 text-3xl font-semibold tracking-tight text-slate-900">
            Verify your email
        </h2>

        <p class="mt-2 text-sm leading-6 text-slate-500">
            Thanks for joining us. We sent a verification link to your email address. Open it to confirm your account and keep it secure.
        </p>
    </div>

    @if (session('status') === 'verification-link-sent')
        <div class="mb-5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-700">
            A fresh verification link has been sent to your email address.
        </div>
    @endif

    <form data-ajax method="POST" action="{{ route('verification.send') }}">
        @csrf

        <x-primary-button class="w-full">
            {{ __('Resend verification email') }}
        </x-primary-button>
    </form>

    <form data-ajax method="POST" action="{{ route('logout') }}" class="mt-4">
        @csrf

        <button type="submit"
            class="w-full rounded-lg px-4 py-2 text-center text-xs font-semibold text-slate-500 transition hover:bg-stone-100 hover:text-slate-700">
            Log out
        </button>
    </form>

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

