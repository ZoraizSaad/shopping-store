<div id="confirm-modal" class="fixed inset-0 z-[70] hidden" aria-hidden="true" role="dialog" aria-modal="true">
    <div data-confirm-backdrop class="absolute inset-0 bg-gray-900/40"></div>

    <div class="relative flex min-h-full items-end justify-center p-4 sm:items-center">
        <div class="w-full max-w-md rounded-2xl border border-gray-100 bg-white p-6 shadow-xl">
            <div class="flex items-start gap-4">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-red-100 text-red-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M12 9v4m0 4h.01M10.3 3.9L2.8 17a1.5 1.5 0 001.3 2.2h15.8a1.5 1.5 0 001.3-2.2L13.7 3.9a1.5 1.5 0 00-2.6 0z" />
                    </svg>
                </div>

                <div class="min-w-0 flex-1">
                    <h3 id="confirm-modal-title" class="text-lg font-semibold text-gray-900">Confirm action</h3>
                    <p id="confirm-modal-message" class="mt-2 text-sm leading-6 text-gray-600"></p>
                </div>
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <button type="button" data-confirm-cancel
                    class="inline-flex items-center justify-center rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50">
                    Cancel
                </button>

                <button type="button" data-confirm-ok
                    class="inline-flex items-center justify-center rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-red-700">
                    Confirm
                </button>
            </div>
        </div>
    </div>
</div>
