<x-app-layout>

    <div class="min-h-screen bg-gray-50 py-10">

        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">

            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-800">
                    Add Product
                </h1>

                <p class="mt-2 text-gray-500">
                    Enter product details below.
                </p>
            </div>

            <!-- Form Card -->
            <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm sm:p-8">

                <form data-ajax action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">

                    @csrf

                    @include('products._form', ['product' => null])

                    <!-- Buttons -->
                    <div class="mt-8 flex items-center justify-end gap-3 border-t border-gray-100 pt-6">

                        <x-secondary-button :href="route('products.index')">
                            Cancel
                        </x-secondary-button>

                        <x-primary-button>
                            Save Product
                        </x-primary-button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</x-app-layout>

