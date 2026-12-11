<div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">

    <h2 class="text-sm font-bold uppercase tracking-wide text-gray-900">Write a review</h2>

    @if ($userReview)

        <div class="mt-4 rounded-xl bg-green-50 p-4">
            <p class="text-sm font-semibold text-green-800">Thanks for your review!</p>
            <p class="mt-1 text-xs text-green-700">
                You reviewed this product on {{ $userReview->created_at->format('d M Y') }}.
            </p>
        </div>

    @elseif ($canReview)

        <p class="mt-2 text-xs text-gray-500">
            Your order {{ $eligibleOrder->order_number }} was delivered. Share your experience with other shoppers.
        </p>

        <form action="{{ route('reviews.store', $product) }}" method="POST" data-review-form class="mt-4 space-y-4">

            @csrf

            <div>
                <label for="rating" class="block text-xs font-semibold uppercase tracking-wide text-gray-500">Rating</label>
                <select id="rating" name="rating" required
                    class="mt-1.5 block w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-900 focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500">
                    @for ($rating = 5; $rating >= 1; $rating--)
                        <option value="{{ $rating }}" @selected((string) old('rating', 5) === (string) $rating)>
                            {{ $rating }} {{ \Illuminate\Support\Str::plural('star', $rating) }}
                        </option>
                    @endfor
                </select>
                <x-input-error :messages="$errors->get('rating')" class="mt-2" />
            </div>

            <div>
                <label for="title" class="block text-xs font-semibold uppercase tracking-wide text-gray-500">Title (optional)</label>
                <input id="title" name="title" type="text" maxlength="120" value="{{ old('title') }}"
                    placeholder="Summarise your experience"
                    class="mt-1.5 block w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-900 focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500">
                <x-input-error :messages="$errors->get('title')" class="mt-2" />
            </div>

            <div>
                <label for="comment" class="block text-xs font-semibold uppercase tracking-wide text-gray-500">Review</label>
                <textarea id="comment" name="comment" rows="4" required minlength="5" maxlength="2000"
                    placeholder="What did you like about this product?"
                    class="mt-1.5 block w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-900 focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500">{{ old('comment') }}</textarea>
                <x-input-error :messages="$errors->get('comment')" class="mt-2" />
            </div>

            <x-primary-button class="w-full">Submit review</x-primary-button>

        </form>

    @elseif (auth()->check())

        <div class="mt-4 rounded-xl bg-gray-50 p-4">
            <p class="text-sm font-semibold text-gray-700">Reviews open after delivery</p>
            <p class="mt-1 text-xs text-gray-500">
                Once an order containing this product is marked delivered, you can share a review here.
            </p>
        </div>

    @else

        <div class="mt-4">
            <p class="text-sm text-gray-500">
                Log in with the account you used to order this product to leave a review.
            </p>

            <x-primary-button :href="route('login')" class="mt-4 w-full">
                Log in to review
            </x-primary-button>
        </div>

    @endif

</div>
