<x-app-layout>

    <div class="min-h-screen bg-gray-50 py-10">

        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">

            <div class="mb-8">
                <a href="{{ route('admin.delivery-cities.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-amber-700 hover:text-amber-800">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 12H5m6 6l-6-6 6-6" />
                    </svg>
                    Back to delivery fees
                </a>

                <h1 class="mt-4 text-3xl font-bold text-gray-800">Edit {{ $city->name }}</h1>
                <p class="mt-2 text-gray-500">Update this city's delivery fee or hide it from checkout.</p>
            </div>

            <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm sm:p-8">

                <form data-ajax action="{{ route('admin.delivery-cities.update', $city) }}" method="POST">

                    @csrf
                    @method('PUT')

                    @include('admin.delivery-cities._form', ['city' => $city])

                    <div class="mt-8 flex items-center justify-end gap-3 border-t border-gray-100 pt-6">
                        <x-secondary-button :href="route('admin.delivery-cities.index')">Cancel</x-secondary-button>
                        <x-primary-button>Save changes</x-primary-button>
                    </div>

                </form>

            </div>

        </div>

    </div>

</x-app-layout>

