<x-app-layout>

    <div id="cart-page" class="min-h-screen bg-gray-50">

        <div class="border-b border-gray-100 bg-white">
            <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
                <nav class="flex items-center gap-2 text-xs font-medium text-gray-400">
                    <a href="{{ route('home') }}" class="hover:text-amber-600">Home</a>
                    <span>/</span>
                    <a href="{{ route('shop.index') }}" class="hover:text-amber-600">Shop</a>
                    <span>/</span>
                    <span class="text-gray-600">Cart</span>
                </nav>

                <h1 class="mt-3 text-3xl font-bold tracking-tight text-gray-900">Your cart</h1>
                <p class="mt-2 text-sm text-gray-500">Review your items before checking out.</p>
            </div>
        </div>

        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">

            <x-flash-message />

            <div id="cart-content">
                @include('cart.partials.content')
            </div>

        </div>

    </div>

</x-app-layout>
