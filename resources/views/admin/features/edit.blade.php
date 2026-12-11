<x-app-layout>

    <div class="min-h-screen bg-gray-50 py-10">

        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">

            <div class="mb-8">
                <a href="{{ route('dashboard') }}"
                    class="inline-flex items-center gap-1.5 text-sm font-semibold text-amber-700 hover:text-amber-800">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 12H5m6 6l-6-6 6-6" />
                    </svg>
                    Back to dashboard
                </a>

                <div class="mt-4 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800">Homepage feature cards</h1>
                        <p class="mt-2 text-gray-500">
                            Edit the three trust cards shown below the homepage hero. Changes go live immediately after saving.
                        </p>
                    </div>

                    <x-secondary-button :href="route('home')" target="_blank" rel="noopener">
                        Preview homepage
                    </x-secondary-button>
                </div>
            </div>

            <x-flash-message />

            <form action="{{ route('admin.features.update') }}" method="POST" data-ajax-save>

                @csrf
                @method('PATCH')

                <div class="space-y-6">

                    @foreach ($features as $feature)
                        @php
                            $key = 'features.'.$feature->id;
                            $selectedIcon = old($key.'.icon', $feature->icon);
                        @endphp

                        <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm sm:p-8"
                            x-data="{
                                title: @js(old($key.'.title', $feature->title)),
                                description: @js(old($key.'.description', $feature->description)),
                                icon: @js($selectedIcon),
                            }">

                            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                                <div class="flex items-center gap-4">
                                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-100 text-amber-600">
                                        <span x-show="icon === 'truck'"><x-feature-icon icon="truck" /></span>
                                        <span x-show="icon === 'shield'"><x-feature-icon icon="shield" /></span>
                                        <span x-show="icon === 'returns'"><x-feature-icon icon="returns" /></span>
                                    </div>

                                    <div>
                                        <h2 class="text-lg font-semibold text-gray-800">Card {{ $loop->iteration }}</h2>
                                        <p class="mt-1 text-sm text-gray-500" x-text="title || 'Feature title'"></p>
                                    </div>
                                </div>

                                <input type="hidden" name="features[{{ $feature->id }}][id]"
                                    value="{{ $feature->id }}">
                            </div>

                            <div class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2">
                                <div>
                                    <x-input-label for="features_{{ $feature->id }}_title" value="Title *" />
                                    <x-text-input id="features_{{ $feature->id }}_title"
                                        name="features[{{ $feature->id }}][title]" type="text"
                                        class="mt-2 block w-full" :value="old($key.'.title', $feature->title)"
                                        maxlength="80" required x-model="title" />
                                    <x-input-error :messages="$errors->get($key.'.title')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="features_{{ $feature->id }}_icon" value="Icon *" />
                                    <select id="features_{{ $feature->id }}_icon"
                                        name="features[{{ $feature->id }}][icon]"
                                        x-model="icon"
                                        class="mt-2 block w-full rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-900 shadow-sm focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500">
                                        @foreach (['truck' => 'Delivery truck', 'shield' => 'Shield / security', 'returns' => 'Returns / refresh'] as $value => $label)
                                            <option value="{{ $value }}" @selected($selectedIcon === $value)>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get($key.'.icon')" class="mt-2" />
                                </div>
                            </div>

                            <div class="mt-6">
                                <x-input-label for="features_{{ $feature->id }}_description" value="Description *" />
                                <x-textarea id="features_{{ $feature->id }}_description"
                                    name="features[{{ $feature->id }}][description]" rows="3" class="mt-2 block w-full"
                                    maxlength="200" required x-model="description">{{ old($key.'.description', $feature->description) }}</x-textarea>
                                <x-input-error :messages="$errors->get($key.'.description')" class="mt-2" />
                            </div>

                            <div class="mt-5 rounded-xl bg-gray-50 p-4">
                                <p class="text-[11px] font-semibold uppercase tracking-wide text-gray-400">Preview</p>
                                <p class="mt-2 text-sm font-semibold text-gray-800" x-text="title || 'Feature title'"></p>
                                <p class="mt-1 text-sm text-gray-500" x-text="description || 'Feature description'"></p>
                            </div>

                        </div>
                    @endforeach

                </div>

                <div class="mt-8 flex items-center justify-end gap-3 border-t border-gray-200 pt-6">
                    <x-secondary-button :href="route('dashboard')">Cancel</x-secondary-button>
                    <x-primary-button>Save feature cards</x-primary-button>
                </div>

            </form>

        </div>

    </div>

</x-app-layout>
