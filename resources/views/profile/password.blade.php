<x-app-layout>

    <div class="min-h-screen bg-gray-50 py-10">

        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.18em] text-amber-700">My account</p>
                    <h1 class="mt-2 text-3xl font-bold tracking-tight text-gray-900">Change password</h1>
                    <p class="mt-2 text-sm text-gray-500">Choose a strong password to keep your account secure.</p>
                </div>

                <x-secondary-button :href="route('dashboard')">Back to dashboard</x-secondary-button>
            </div>

            <x-flash-message />

            @if (session('status') === 'password-updated')
                <x-alert type="success" class="mb-6">
                    Your password has been updated.
                </x-alert>
            @endif

            <div class="overflow-hidden rounded-3xl border border-gray-100 bg-white shadow-sm">
                <div class="border-b border-gray-100 bg-gradient-to-r from-amber-50/70 via-white to-white px-6 py-5 sm:px-8">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 11c1.657 0 3-1.567 3-3.5S13.657 4 12 4 9 5.567 9 7.5 10.343 11 12 11zm0 0v2m-4 4h8a2 2 0 002-2v-1a6 6 0 10-12 0v1a2 2 0 002 2z" />
                            </svg>
                        </span>
                        <div>
                            <p class="text-sm font-semibold text-gray-900">Security</p>
                            <p class="text-xs text-gray-500">Update your password regularly for better protection.</p>
                        </div>
                    </div>
                </div>

                <form method="POST" action="{{ route('password.update') }}" class="p-6 sm:p-8">
                    @csrf
                    @method('PUT')

                    <div class="space-y-6">
                        <div>
                            <x-input-label for="current_password" value="Current password" />
                            <x-text-input id="current_password" name="current_password" type="password"
                                class="mt-2 block w-full" autocomplete="current-password" required />
                            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="password" value="New password" />
                            <x-text-input id="password" name="password" type="password"
                                class="mt-2 block w-full" autocomplete="new-password" required />
                            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="password_confirmation" value="Confirm new password" />
                            <x-text-input id="password_confirmation" name="password_confirmation" type="password"
                                class="mt-2 block w-full" autocomplete="new-password" required />
                        </div>
                    </div>

                    <div class="mt-8 flex items-center justify-end gap-3 border-t border-gray-100 pt-6">
                        <x-secondary-button :href="route('profile.show')">
                            Cancel
                        </x-secondary-button>

                        <x-primary-button>
                            Update password
                        </x-primary-button>
                    </div>

                </form>
            </div>

        </div>

    </div>

</x-app-layout>
