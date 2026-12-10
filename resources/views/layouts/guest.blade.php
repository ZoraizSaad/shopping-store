<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'Laravel') }}</title>
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-900 antialiased">
        <div class="relative flex min-h-screen items-center justify-center overflow-hidden bg-stone-100 px-4 py-6 sm:px-6 lg:px-8">

            <div class="pointer-events-none absolute -left-32 top-0 h-96 w-96 rounded-full bg-amber-200/30 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-40 -right-20 h-96 w-96 rounded-full bg-slate-300/30 blur-3xl"></div>

            <div class="relative grid w-full max-w-5xl overflow-hidden rounded-[2rem] border border-white/70 bg-white shadow-2xl shadow-stone-300/30 lg:grid-cols-[minmax(0,1.02fr)_minmax(0,0.98fr)]">

                {{-- Brand panel --}}
                <aside class="relative hidden overflow-hidden bg-gradient-to-br from-slate-950 via-slate-900 to-stone-950 p-10 text-white lg:flex lg:flex-col lg:justify-between">

                    <div class="pointer-events-none absolute -right-20 -top-24 h-72 w-72 rounded-full border border-white/10"></div>
                    <div class="pointer-events-none absolute -right-4 top-6 h-44 w-44 rounded-full border border-amber-300/20"></div>
                    <div class="pointer-events-none absolute -bottom-28 -left-20 h-80 w-80 rounded-full bg-amber-400/10 blur-3xl"></div>
                    <div class="pointer-events-none absolute inset-x-10 top-0 h-px bg-gradient-to-r from-transparent via-amber-200/30 to-transparent"></div>

                    <a href="{{ route('home') }}" class="relative flex items-center gap-3">
                        <x-application-logo class="h-10 w-auto" />
                        <span class="text-sm font-semibold uppercase tracking-[0.22em] text-white">
                            {{ config('app.name', 'Amber Store') }}
                        </span>
                    </a>

                    <div class="relative py-10">
                        <p class="inline-flex items-center gap-2 text-[11px] font-semibold uppercase tracking-[0.24em] text-amber-300">
                            <span class="h-px w-6 bg-amber-400/70"></span>
                            Curated for you
                        </p>

                        <h1 class="mt-5 max-w-sm text-4xl font-semibold leading-[1.12] tracking-tight">
                            Thoughtful finds, delivered beautifully.
                        </h1>

                        <p class="mt-5 max-w-sm text-sm leading-7 text-slate-300">
                            Discover quality products for every part of your day — from everyday essentials to standout favourites.
                        </p>

                        <div class="mt-9 space-y-3">

                            <div class="flex items-center gap-3 text-sm text-slate-300">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-white/5 text-amber-300 ring-1 ring-white/10">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 7h11v9H3V7zm11 3h4l3 3v3h-7v-6zM7 19a2 2 0 100-4 2 2 0 000 4zm10 0a2 2 0 100-4 2 2 0 000 4z" />
                                    </svg>
                                </span>
                                Free delivery over Rs. {{ number_format($freeDeliveryThreshold) }}
                            </div>

                            <div class="flex items-center gap-3 text-sm text-slate-300">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-white/5 text-amber-300 ring-1 ring-white/10">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3l7 3v5c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6l7-3z" />
                                    </svg>
                                </span>
                                Secure checkout, every time
                            </div>

                            <div class="flex items-center gap-3 text-sm text-slate-300">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-white/5 text-amber-300 ring-1 ring-white/10">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 4v6h6M20 20v-6h-6M20 9a8 8 0 00-14-4M4 15a8 8 0 0014 4" />
                                    </svg>
                                </span>
                                Easy 7-day returns
                            </div>

                        </div>
                    </div>

                    <p class="relative text-xs text-slate-500">
                        © {{ date('Y') }} {{ config('app.name', 'Amber Store') }}. All rights reserved.
                    </p>

                </aside>

                {{-- Form panel --}}
                <div class="flex flex-col justify-center px-6 py-10 sm:px-10 lg:px-12 lg:py-14">

                    <div class="mx-auto w-full max-w-sm">

                        <a href="{{ route('home') }}" class="mb-8 inline-flex items-center gap-3 lg:hidden">
                            <x-application-logo class="h-9 w-auto" />
                            <span class="text-sm font-bold uppercase tracking-[0.2em] text-slate-900">
                                {{ config('app.name', 'Amber Store') }}
                            </span>
                        </a>

                        {{ $slot }}

                    </div>

                </div>

            </div>

        </div>
    </body>
</html>
