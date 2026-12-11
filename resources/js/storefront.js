import { showToast, updateCartBadge } from './ui';

/**
 * Storefront AJAX behaviours:
 * - add to cart / buy now on the product page
 * - submit a review without reloading
 * - cart quantity, remove and clear without reloading
 * - navbar live search suggestions and mini-cart
 */

const csrfToken = () =>
    document.querySelector('meta[name="csrf-token"]')?.content ?? '';

function firstErrorMessage(payload) {
    if (!payload) {
        return null;
    }

    if (typeof payload.message === 'string' && payload.message !== '') {
        return payload.message;
    }

    if (payload.errors && typeof payload.errors === 'object') {
        const first = Object.values(payload.errors).flat()[0];

        if (typeof first === 'string') {
            return first;
        }
    }

    return null;
}

async function submitForm(form, body = null) {
    const formData = body ?? new FormData(form);

    const response = await fetch(form.action, {
        // Hidden _method inputs let Laravel treat this as PATCH/DELETE.
        method: 'POST',
        headers: {
            Accept: 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': csrfToken(),
        },
        credentials: 'same-origin',
        body: formData,
    });

    const payload = await response.json().catch(() => null);

    if (!response.ok) {
        throw new Error(
            firstErrorMessage(payload) ?? 'Something went wrong. Please try again.',
        );
    }

    return payload ?? {};
}

function setSubmitting(form, submitting) {
    form.querySelectorAll('button[type="submit"], button:not([type]), [data-qty-change]').forEach((button) => {
        if (submitting) {
            if (!button.dataset.idleHtml) {
                button.dataset.idleHtml = button.innerHTML;
            }

            button.disabled = true;
            button.classList.add('opacity-60');

            if (button.matches('button[type="submit"], button:not([type])')) {
                button.textContent = 'Please wait...';
            }
        } else {
            button.disabled = false;
            button.classList.remove('opacity-60');

            if (button.dataset.idleHtml) {
                button.innerHTML = button.dataset.idleHtml;
                delete button.dataset.idleHtml;
            }
        }
    });
}

/* --------------------------------------------------------------------------
 * Product page: add to cart / buy now
 * ------------------------------------------------------------------------ */

export function initAddToCart() {
    document.addEventListener('submit', async (event) => {
        const form = event.target.closest('form[data-add-to-cart]');

        if (!form || event.defaultPrevented) {
            return;
        }

        event.preventDefault();

        // Build the payload before disabling the buttons: a disabled submit
        // button is excluded from FormData (this would drop buy_now).
        const body = event.submitter
            ? new FormData(form, event.submitter)
            : new FormData(form);

        setSubmitting(form, true);

        let redirecting = false;

        try {
            const data = await submitForm(form, body);

            if (typeof data.cartCount === 'number') {
                updateCartBadge(data.cartCount);
            }

            showToast(data.message ?? 'Added to your cart.');

            if (data.redirect) {
                redirecting = true;
                window.location.assign(data.redirect);
            }
        } catch (error) {
            showToast(error.message, 'error');
        } finally {
            if (!redirecting) {
                setSubmitting(form, false);
            }
        }
    });
}

/* --------------------------------------------------------------------------
 * Product page: submit review
 * ------------------------------------------------------------------------ */

export function initReviewForm() {
    document.addEventListener('submit', async (event) => {
        const form = event.target.closest('form[data-review-form]');

        if (!form || event.defaultPrevented) {
            return;
        }

        event.preventDefault();
        setSubmitting(form, true);

        try {
            const data = await submitForm(form);

            const reviewsPanel = document.getElementById('reviews-panel');
            const reviewPanel = document.getElementById('review-panel');
            const ratingBadge = document.getElementById('rating-badge');

            if (reviewsPanel && typeof data.reviews === 'string') {
                reviewsPanel.innerHTML = data.reviews;
            }

            if (reviewPanel && typeof data.panel === 'string') {
                reviewPanel.innerHTML = data.panel;
            }

            if (ratingBadge && typeof data.ratingBadge === 'string') {
                ratingBadge.innerHTML = data.ratingBadge;
            }

            showToast(data.message ?? 'Thank you for your review!');

            if (data.reviewId) {
                const added = document.querySelector(`[data-review-id="${data.reviewId}"]`);

                if (added) {
                    added.classList.add('ring-2', 'ring-amber-300');
                    window.setTimeout(() => {
                        added.classList.remove('ring-2', 'ring-amber-300');
                    }, 2600);
                }
            }
        } catch (error) {
            showToast(error.message, 'error');
        } finally {
            setSubmitting(form, false);
        }
    });
}

/* --------------------------------------------------------------------------
 * Cart page: update quantity, remove line, clear cart
 * ------------------------------------------------------------------------ */

export function initCartPage() {
    const page = document.getElementById('cart-page');

    if (!page) {
        return;
    }

    page.addEventListener('click', (event) => {
        const button = event.target.closest('[data-qty-change]');

        if (!button) {
            return;
        }

        const form = button.closest('form[data-cart-form="update"]');
        const input = form?.querySelector('[data-qty-input]');

        if (!form || !input) {
            return;
        }

        const delta = Number.parseInt(button.dataset.qtyChange || '0', 10);
        const min = Number.parseInt(input.min || '1', 10);
        const max = Number.parseInt(input.max || '9999', 10);
        const current = Number.parseInt(input.value || '1', 10);
        const next = Math.min(max, Math.max(min, current + delta));

        if (next === current) {
            return;
        }

        input.value = String(next);

        if (typeof form.requestSubmit === 'function') {
            form.requestSubmit();
        } else {
            form.dispatchEvent(new Event('submit', { bubbles: true, cancelable: true }));
        }
    });

    page.addEventListener('submit', async (event) => {
        const form = event.target.closest('form[data-cart-form]');

        if (!form) {
            return;
        }

        // Let the native confirm() cancel abort the AJAX submit.
        if (event.defaultPrevented) {
            return;
        }

        event.preventDefault();

        const kind = form.dataset.cartForm;
        const faded = [];

        if (kind === 'remove') {
            const row = form.closest('li');

            if (row) {
                row.style.opacity = '0';
                faded.push(row);
            }
        } else if (kind === 'clear') {
            const card = document.getElementById('cart-items-card');

            if (card) {
                card.style.opacity = '0';
                faded.push(card);
            }
        }

        setSubmitting(form, true);

        const button = form.querySelector('button[type="submit"]');
        const buttonLabel = button?.textContent;

        if (button && kind === 'update') {
            button.textContent = 'Updating…';
        }

        try {
            const data = await submitForm(form);

            const content = document.getElementById('cart-content');

            if (content && typeof data.html === 'string') {
                content.innerHTML = data.html;
            }

            if (typeof data.cartCount === 'number') {
                updateCartBadge(data.cartCount);
            }

            showToast(data.message ?? 'Your cart was updated.');
        } catch (error) {
            faded.forEach((element) => {
                element.style.opacity = '1';
            });

            if (button && buttonLabel) {
                button.textContent = buttonLabel;
            }

            showToast(error.message, 'error');
        } finally {
            setSubmitting(form, false);
        }
    });
}

/* --------------------------------------------------------------------------
 * Navbar: live product/category suggestions
 * ------------------------------------------------------------------------ */

export function initNavbarSearch() {
    document.querySelectorAll('[data-navbar-search]').forEach((input) => {
        const parent = input.parentElement;

        if (!parent || !input.dataset.suggestUrl) {
            return;
        }

        if (!parent.classList.contains('relative')) {
            parent.classList.add('relative');
        }

        const panel = document.createElement('div');
        panel.className =
            'absolute left-0 right-0 top-full z-50 mt-2 hidden overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-xl';
        parent.appendChild(panel);

        let timer = null;
        let controller = null;
        let activeIndex = -1;

        const options = () => Array.from(panel.querySelectorAll('[data-suggestion]'));

        const close = () => {
            panel.classList.add('hidden');
            panel.innerHTML = '';
            activeIndex = -1;
        };

        const highlight = (index) => {
            const items = options();

            if (items.length === 0) {
                return;
            }

            activeIndex = (index + items.length) % items.length;

            items.forEach((item, i) => {
                item.classList.toggle('bg-amber-50', i === activeIndex);
            });

            items[activeIndex].focus({ preventScroll: true });
        };

        const stepActive = (delta) => {
            const count = options().length;

            if (count === 0) {
                return;
            }

            if (activeIndex === -1) {
                highlight(delta > 0 ? 0 : count - 1);

                return;
            }

            highlight(activeIndex + delta);
        };

        const heading = (label) => {
            const element = document.createElement('p');
            element.className =
                'px-4 pb-1 pt-3 text-[11px] font-bold uppercase tracking-wider text-gray-400';
            element.textContent = label;

            return element;
        };

        const productRow = (product) => {
            const link = document.createElement('a');
            link.href = product.url;
            link.dataset.suggestion = 'true';
            link.className =
                'flex items-center gap-3 px-4 py-2.5 transition hover:bg-amber-50/70 focus:bg-amber-50 focus:outline-none';

            const thumb = document.createElement('span');
            thumb.className = 'h-10 w-10 shrink-0 overflow-hidden rounded-lg bg-amber-50';

            if (product.image) {
                const image = document.createElement('img');
                image.src = product.image;
                image.alt = '';
                image.loading = 'lazy';
                image.className = 'h-full w-full object-cover';
                thumb.appendChild(image);
            }

            link.appendChild(thumb);

            const info = document.createElement('span');
            info.className = 'min-w-0 flex-1';

            const name = document.createElement('span');
            name.className = 'block truncate text-sm font-semibold text-gray-800';
            name.textContent = product.name ?? '';

            const meta = document.createElement('span');
            meta.className = 'block text-xs text-gray-400';
            meta.textContent = product.category ?? 'Uncategorised';

            info.append(name, meta);
            link.appendChild(info);

            const price = document.createElement('span');
            price.className = 'shrink-0 text-sm font-semibold text-gray-900';
            price.textContent = `Rs. ${product.price}`;
            link.appendChild(price);

            return link;
        };

        const categoryRow = (category) => {
            const link = document.createElement('a');
            link.href = category.url;
            link.dataset.suggestion = 'true';
            link.className =
                'flex items-center justify-between gap-3 px-4 py-2.5 transition hover:bg-amber-50/70 focus:bg-amber-50 focus:outline-none';

            const name = document.createElement('span');
            name.className = 'text-sm font-medium text-gray-700';
            name.textContent = category.name ?? '';

            const count = document.createElement('span');
            count.className = 'text-xs text-gray-400';
            count.textContent = `${category.count ?? 0} products`;

            link.append(name, count);

            return link;
        };

        const render = (data) => {
            const products = Array.isArray(data.products) ? data.products : [];
            const categories = Array.isArray(data.categories) ? data.categories : [];

            panel.innerHTML = '';

            if (products.length === 0 && categories.length === 0) {
                const empty = document.createElement('p');
                empty.className = 'px-4 py-5 text-sm text-gray-500';
                empty.textContent = `No matches for “${input.value.trim()}”.`;
                panel.appendChild(empty);
                panel.classList.remove('hidden');

                return;
            }

            if (products.length > 0) {
                panel.appendChild(heading('Products'));
                products.forEach((product) => panel.appendChild(productRow(product)));
            }

            if (categories.length > 0) {
                panel.appendChild(heading('Categories'));
                categories.forEach((category) => panel.appendChild(categoryRow(category)));
            }

            panel.classList.remove('hidden');
            activeIndex = -1;
        };

        const search = async () => {
            const term = input.value.trim();

            if (term.length < 2) {
                close();

                return;
            }

            controller?.abort();
            const request = new AbortController();
            controller = request;

            try {
                const url = new URL(input.dataset.suggestUrl, window.location.origin);
                url.searchParams.set('q', term);

                const response = await fetch(url, {
                    headers: {
                        Accept: 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    credentials: 'same-origin',
                    signal: request.signal,
                });

                if (controller !== request) {
                    return;
                }

                if (!response.ok) {
                    throw new Error('Suggestions failed');
                }

                const data = await response.json();

                if (controller !== request) {
                    return;
                }

                render(data);
            } catch (error) {
                if (error.name !== 'AbortError') {
                    close();
                }
            }
        };

        input.addEventListener('input', () => {
            controller?.abort();
            window.clearTimeout(timer);
            timer = window.setTimeout(search, 250);
        });

        input.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                close();
            } else if (event.key === 'ArrowDown') {
                event.preventDefault();
                stepActive(1);
            } else if (event.key === 'ArrowUp') {
                event.preventDefault();
                stepActive(-1);
            }
        });

        panel.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                close();
                input.focus();
            } else if (event.key === 'ArrowDown') {
                event.preventDefault();
                stepActive(1);
            } else if (event.key === 'ArrowUp') {
                event.preventDefault();
                stepActive(-1);
            }
        });

        document.addEventListener('pointerdown', (event) => {
            if (!parent.contains(event.target)) {
                close();
            }
        });

        document.addEventListener('focusin', (event) => {
            if (!parent.contains(event.target)) {
                close();
            }
        });
    });
}

/* --------------------------------------------------------------------------
 * Navbar: mini-cart dropdown
 * ------------------------------------------------------------------------ */

export function initMiniCart() {
    const wrapper = document.querySelector('[data-mini-cart]');

    if (!wrapper) {
        return;
    }

    const panel = wrapper.querySelector('[data-mini-cart-panel]');
    const content = wrapper.querySelector('[data-mini-cart-content]');
    const url = wrapper.dataset.miniCartUrl;

    if (!panel || !content || !url) {
        return;
    }

    let loaded = false;
    let loading = false;

    const load = async () => {
        if (loaded || loading) {
            return;
        }

        loading = true;

        try {
            const response = await fetch(url, {
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                credentials: 'same-origin',
            });

            if (!response.ok) {
                throw new Error('Mini cart failed');
            }

            const data = await response.json();

            if (typeof data.html === 'string') {
                content.innerHTML = data.html;
                loaded = true;
            }
        } catch {
            content.innerHTML =
                '<p class="px-2 py-4 text-sm text-gray-500">Could not load your cart.</p>';
            loaded = true;
        } finally {
            loading = false;
        }
    };

    const show = () => {
        load();
        panel.classList.remove('hidden');
    };

    const hide = () => panel.classList.add('hidden');

    wrapper.addEventListener('mouseenter', show);
    wrapper.addEventListener('mouseleave', hide);
    wrapper.addEventListener('focusin', show);
    wrapper.addEventListener('focusout', (event) => {
        if (!wrapper.contains(event.relatedTarget)) {
            hide();
        }
    });

    window.addEventListener('cart:updated', () => {
        loaded = false;

        if (!panel.classList.contains('hidden')) {
            load();
        }
    });
}

export function initPreventDoubleSubmit() {
    document.addEventListener('submit', (event) => {
        const form = event.target.closest('form[data-prevent-double-submit]');
        if (!form || event.defaultPrevented) return;
        if (form.hasAttribute('data-ajax') || form.hasAttribute('data-ajax-save')) return;

        const button = form.querySelector('button[type="submit"], button:not([type])');
        if (button && !button.disabled) {
            button.disabled = true;
            button.classList.add('opacity-60');
            button.dataset.originalText = button.textContent;
            button.textContent = 'Placing order…';
        }
    });
}

export function initStorefront() {
    initAddToCart();
    initReviewForm();
    initCartPage();
    initNavbarSearch();
    initMiniCart();
    initPreventDoubleSubmit();
}
