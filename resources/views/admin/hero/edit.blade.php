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
                        <h1 class="text-3xl font-bold text-gray-800">Homepage hero</h1>
                        <p class="mt-2 text-gray-500">
                            Edit the first section customers see on the storefront. Changes go live immediately after saving.
                        </p>
                    </div>

                    <x-secondary-button :href="route('home')" target="_blank" rel="noopener">
                        Preview homepage
                    </x-secondary-button>
                </div>
            </div>

            <x-flash-message />

            <form action="{{ route('admin.hero.update') }}" method="POST" enctype="multipart/form-data" data-ajax-save
                x-data="{
                    badge: @js(old('hero_badge', $hero['badge'])),
                    title: @js(old('hero_title', $hero['title'])),
                    accent: @js(old('hero_title_accent', $hero['title_accent'])),
                    description: @js(old('hero_description', $hero['description'])),
                    primaryLabel: @js(old('hero_primary_label', $hero['primary_label'])),
                    secondaryLabel: @js(old('hero_secondary_label', $hero['secondary_label'])),
                    trust1: @js(old('hero_trust_1', $hero['trust_1'])),
                    trust2: @js(old('hero_trust_2', $hero['trust_2'])),
                    imageUrl: @js($hero['image_url']),
                    previewImage(event) {
                        const file = event.target.files?.[0];
                        if (file) this.imageUrl = URL.createObjectURL(file);
                    }
                }">

                @csrf
                @method('PATCH')

                <div class="space-y-6">

                    <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
                        <div class="border-b border-gray-100 px-6 py-4">
                            <p class="text-sm font-semibold text-gray-800">Live preview</p>
                            <p class="mt-1 text-xs text-gray-500">Updates as you type.</p>
                        </div>
                        <div class="relative min-h-[14rem] bg-gray-900">
                            <img :src="imageUrl" alt="" class="absolute inset-0 h-full w-full object-cover opacity-55">
                            <div class="relative px-6 py-10 sm:px-10">
                                <p class="inline-flex rounded-full bg-white/15 px-3 py-1 text-[11px] font-semibold uppercase tracking-wider text-amber-200" x-text="badge || 'Badge'"></p>
                                <h2 class="mt-4 text-3xl font-bold tracking-tight text-white">
                                    <span x-text="title || 'Headline'"></span>
                                    <span class="mt-1 block text-amber-300" x-text="accent"></span>
                                </h2>
                                <p class="mt-3 max-w-xl text-sm leading-6 text-gray-200" x-text="description"></p>
                                <div class="mt-5 flex flex-wrap gap-3">
                                    <span class="inline-flex rounded-lg bg-amber-500 px-4 py-2 text-sm font-semibold text-white" x-text="primaryLabel || 'Primary'"></span>
                                    <span class="inline-flex rounded-lg border border-white/30 px-4 py-2 text-sm font-semibold text-white" x-text="secondaryLabel || 'Secondary'"></span>
                                </div>
                                <div class="mt-4 flex flex-wrap gap-x-4 gap-y-1 text-xs text-gray-200">
                                    <span x-show="trust1" x-text="trust1"></span>
                                    <span x-show="trust2" x-text="trust2"></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Content --}}
                    <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm sm:p-8">
                        <div class="mb-6">
                            <h2 class="text-lg font-semibold text-gray-800">Hero content</h2>
                            <p class="mt-1 text-sm text-gray-500">The badge, headline, and supporting copy.</p>
                        </div>

                        <div class="space-y-6">
                            <div>
                                <x-input-label for="hero_badge" value="Badge text *" />
                                <x-text-input id="hero_badge" name="hero_badge" type="text" class="mt-2 block w-full"
                                    :value="old('hero_badge', $hero['badge'])" maxlength="100" required x-model="badge" />
                                <p class="mt-2 text-xs text-gray-500">Small label above the headline. Maximum 100 characters.</p>
                                <x-input-error :messages="$errors->get('hero_badge')" class="mt-2" />
                            </div>

                            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                                <div>
                                    <x-input-label for="hero_title" value="Headline *" />
                                    <x-text-input id="hero_title" name="hero_title" type="text" class="mt-2 block w-full"
                                        :value="old('hero_title', $hero['title'])" maxlength="120" required x-model="title" />
                                    <x-input-error :messages="$errors->get('hero_title')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="hero_title_accent" value="Headline accent line" />
                                    <x-text-input id="hero_title_accent" name="hero_title_accent" type="text"
                                        class="mt-2 block w-full"
                                        :value="old('hero_title_accent', $hero['title_accent'])" maxlength="120" x-model="accent" />
                                    <p class="mt-2 text-xs text-gray-500">Displayed below the headline in amber.</p>
                                    <x-input-error :messages="$errors->get('hero_title_accent')" class="mt-2" />
                                </div>
                            </div>

                            <div>
                                <x-input-label for="hero_description" value="Description" />
                                <x-textarea id="hero_description" name="hero_description" rows="4" class="mt-2 block w-full"
                                    maxlength="500" x-model="description">{{ old('hero_description', $hero['description']) }}</x-textarea>
                                <p class="mt-2 text-xs text-gray-500">Leave blank to hide the description. Maximum 500 characters.</p>
                                <x-input-error :messages="$errors->get('hero_description')" class="mt-2" />
                            </div>
                        </div>
                    </div>

                    {{-- Buttons --}}
                    <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm sm:p-8">
                        <div class="mb-6">
                            <h2 class="text-lg font-semibold text-gray-800">Call-to-action buttons</h2>
                            <p class="mt-1 text-sm text-gray-500">Control the primary button and the secondary button labels.</p>
                        </div>

                        <div class="space-y-6">
                            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                                <div>
                                    <x-input-label for="hero_primary_label" value="Primary button label *" />
                                    <x-text-input id="hero_primary_label" name="hero_primary_label" type="text"
                                        class="mt-2 block w-full"
                                        :value="old('hero_primary_label', $hero['primary_label'])" maxlength="40" required x-model="primaryLabel" />
                                    <x-input-error :messages="$errors->get('hero_primary_label')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="hero_primary_url" value="Primary button link *" />
                                    <x-text-input id="hero_primary_url" name="hero_primary_url" type="text"
                                        class="mt-2 block w-full"
                                        :value="old('hero_primary_url', $hero['primary_url'])" maxlength="2048" required />
                                    <p class="mt-2 text-xs text-gray-500">Use a path like /shop or a full https:// URL.</p>
                                    <x-input-error :messages="$errors->get('hero_primary_url')" class="mt-2" />
                                </div>
                            </div>

                            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                                <div>
                                    <x-input-label for="hero_secondary_label" value="Secondary button label (guests) *" />
                                    <x-text-input id="hero_secondary_label" name="hero_secondary_label" type="text"
                                        class="mt-2 block w-full"
                                        :value="old('hero_secondary_label', $hero['secondary_label'])" maxlength="60" required x-model="secondaryLabel" />
                                    <p class="mt-2 text-xs text-gray-500">This button links to the registration page.</p>
                                    <x-input-error :messages="$errors->get('hero_secondary_label')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="hero_secondary_auth_label" value="Secondary button label (signed in) *" />
                                    <x-text-input id="hero_secondary_auth_label" name="hero_secondary_auth_label" type="text"
                                        class="mt-2 block w-full"
                                        :value="old('hero_secondary_auth_label', $hero['secondary_auth_label'])" maxlength="60" required />
                                    <p class="mt-2 text-xs text-gray-500">This button links to the dashboard.</p>
                                    <x-input-error :messages="$errors->get('hero_secondary_auth_label')" class="mt-2" />
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Trust row --}}
                    <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm sm:p-8">
                        <div class="mb-6">
                            <h2 class="text-lg font-semibold text-gray-800">Trust row</h2>
                            <p class="mt-1 text-sm text-gray-500">
                                The free-delivery message stays automatic. These two extra items follow it.
                            </p>
                        </div>

                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                            <div>
                                <x-input-label for="hero_trust_1" value="Trust item 1" />
                                <x-text-input id="hero_trust_1" name="hero_trust_1" type="text" class="mt-2 block w-full"
                                    :value="old('hero_trust_1', $hero['trust_1'])" maxlength="60" x-model="trust1" />
                                <p class="mt-2 text-xs text-gray-500">Leave blank to hide this item.</p>
                                <x-input-error :messages="$errors->get('hero_trust_1')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="hero_trust_2" value="Trust item 2" />
                                <x-text-input id="hero_trust_2" name="hero_trust_2" type="text" class="mt-2 block w-full"
                                    :value="old('hero_trust_2', $hero['trust_2'])" maxlength="60" x-model="trust2" />
                                <p class="mt-2 text-xs text-gray-500">Leave blank to hide this item.</p>
                                <x-input-error :messages="$errors->get('hero_trust_2')" class="mt-2" />
                            </div>
                        </div>
                    </div>

                    {{-- Image --}}
                    <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm sm:p-8">
                        <div class="mb-6">
                            <h2 class="text-lg font-semibold text-gray-800">Background image</h2>
                            <p class="mt-1 text-sm text-gray-500">
                                Upload a wide landscape image. If no custom image is set, the default storefront photo is used.
                            </p>
                        </div>

                        <div class="overflow-hidden rounded-xl border border-gray-200 bg-gray-50">
                            <img src="{{ $hero['image_url'] }}" alt="Homepage hero preview"
                                class="h-52 w-full object-cover" onerror="this.style.display='none';">
                        </div>

                        <div class="mt-5">
                            <x-input-label for="hero_image" value="Replace image" />
                            <x-file-input id="hero_image" name="hero_image" accept="image/jpeg,image/png,image/webp"
                                class="mt-2 block w-full" x-on:change="previewImage($event)" />
                            <p class="mt-2 text-xs text-gray-500">JPG, PNG, or WebP. Maximum 4 MB.</p>
                            <x-input-error :messages="$errors->get('hero_image')" class="mt-2" />
                        </div>

                        @if ($hero['has_custom_image'])
                            <div class="mt-5 rounded-xl border border-gray-200 bg-gray-50 p-4">
                                <input type="hidden" name="remove_hero_image" value="0">

                                <label class="flex items-center gap-3 text-sm font-medium text-gray-700">
                                    <input type="checkbox" name="remove_hero_image" value="1"
                                        @checked((bool) old('remove_hero_image'))
                                        class="h-4 w-4 rounded border-gray-300 text-amber-600 focus:ring-amber-500">
                                    Remove the custom image and restore the default background
                                </label>

                                <x-input-error :messages="$errors->get('remove_hero_image')" class="mt-2" />
                            </div>
                        @endif
                    </div>

                </div>

                <div class="mt-8 flex items-center justify-end gap-3 border-t border-gray-200 pt-6">
                    <x-secondary-button :href="route('dashboard')">Cancel</x-secondary-button>
                    <x-primary-button>Save hero</x-primary-button>
                </div>

            </form>

        </div>

    </div>

</x-app-layout>
