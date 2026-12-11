<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">

        @php
            $useSidebar = Auth::check() && (Auth::user()->isAdmin() || request()->routeIs('dashboard', 'orders.*', 'profile.*'));
        @endphp

        @if ($useSidebar)

        <div x-data="{ sidebarOpen: false }" class="min-h-screen bg-gray-100">

            @include('layouts.navigation')

            <div class="lg:pl-64">

                <!-- Mobile top bar -->
                <div class="sticky top-0 z-20 flex h-16 items-center gap-3 border-b border-gray-200 bg-white px-4 lg:hidden">

                    <button @click="sidebarOpen = true"
                        class="rounded-lg p-2 text-gray-600 hover:bg-gray-100 hover:text-gray-900"
                        aria-label="Open sidebar">

                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>

                    </button>

                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                        <x-application-logo class="h-8 w-auto" />

                        <span class="text-sm font-semibold uppercase tracking-wider text-gray-800">
                            {{ config('app.name') }}
                        </span>
                    </a>

                </div>

                <!-- Page Heading -->
                @isset($header)
                    <header class="bg-white shadow">
                        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <!-- Page Content -->
                <main>
                    {{ $slot }}
                </main>

            </div>

        </div>

        @else

        <div class="flex min-h-screen flex-col bg-gray-100">

            <x-site-navbar />

            <main class="flex-1">
                {{ $slot }}
            </main>

            <x-site-footer />

        </div>

        @endif

        <x-confirm-modal />

        <div id="toast-container"
            class="pointer-events-none fixed right-4 top-20 z-[60] flex w-full max-w-sm flex-col gap-2"
            aria-live="polite" aria-atomic="false"></div>

    </body>
</html>
