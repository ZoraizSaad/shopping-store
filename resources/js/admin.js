import { showToast, updateCartBadge } from './ui';

const csrfToken = () =>
    document.querySelector('meta[name="csrf-token"]')?.content ?? '';

function firstErrorMessage(payload) {
    if (!payload) return null;
    if (typeof payload.message === 'string' && payload.message !== '') return payload.message;
    if (payload.errors && typeof payload.errors === 'object') {
        const first = Object.values(payload.errors).flat()[0];
        if (typeof first === 'string') return first;
    }
    return null;
}

async function sendJsonRequest(url, { method = 'POST', body = null } = {}) {
    const response = await fetch(url, {
        method,
        headers: {
            Accept: 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': csrfToken(),
            ...(body instanceof FormData ? {} : { 'Content-Type': 'application/json' }),
        },
        credentials: 'same-origin',
        body: body instanceof FormData ? body : body ? JSON.stringify(body) : null,
    });

    const payload = await response.json().catch(() => null);

    if (!response.ok) {
        const error = new Error(firstErrorMessage(payload) ?? 'Something went wrong. Please try again.');
        error.payload = payload;
        error.status = response.status;
        throw error;
    }

    return payload ?? {};
}

async function submitForm(form, submitter = null) {
    const formData = submitter ? new FormData(form, submitter) : new FormData(form);
    // method override is already present in Laravel forms (_method).
    const response = await fetch(form.action, {
        method: 'POST',
        headers: {
            Accept: 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': csrfToken(),
        },
        credentials: 'same-origin',
        body: formData,
    });

    const contentType = response.headers.get('content-type') || '';
    const payload = contentType.includes('application/json')
        ? await response.json().catch(() => null)
        : null;

    if (!response.ok) {
        const error = new Error(firstErrorMessage(payload) ?? 'Something went wrong. Please try again.');
        error.payload = payload;
        error.status = response.status;
        throw error;
    }

    // If a non-JSON endpoint was hit (not yet converted), follow through normally.
    if (!payload) {
        return { redirect: response.url || form.action, _fallback: true };
    }

    return payload;
}

/* -------------------------------------------------------------------------- */
/* Confirm modal                                                              */
/* -------------------------------------------------------------------------- */

let confirmResolver = null;

function closeConfirm(result) {
    const modal = document.getElementById('confirm-modal');
    if (!modal) return;
    modal.classList.add('hidden');
    modal.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('overflow-hidden');

    const resolve = confirmResolver;
    confirmResolver = null;
    if (resolve) resolve(result);
}

export function confirmAction(message, options = {}) {
    const modal = document.getElementById('confirm-modal');
    const messageEl = document.getElementById('confirm-modal-message');
    const titleEl = document.getElementById('confirm-modal-title');
    const ok = modal?.querySelector('[data-confirm-ok]');

    if (!modal || !messageEl || !ok) {
        return Promise.resolve(window.confirm(message));
    }

    if (titleEl) titleEl.textContent = options.title ?? 'Confirm action';
    messageEl.textContent = message;
    ok.textContent = options.confirmLabel ?? 'Delete';
    ok.className = options.confirmClass
        ?? 'inline-flex items-center justify-center rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-red-700';

    modal.classList.remove('hidden');
    modal.setAttribute('aria-hidden', 'false');
    document.body.classList.add('overflow-hidden');
    ok.focus();

    return new Promise((resolve) => {
        confirmResolver = resolve;
    });
}

export function initConfirmModal() {
    const modal = document.getElementById('confirm-modal');
    if (!modal || modal.dataset.bound === 'true') return;
    modal.dataset.bound = 'true';

    modal.querySelector('[data-confirm-cancel]')?.addEventListener('click', () => closeConfirm(false));
    modal.querySelector('[data-confirm-backdrop]')?.addEventListener('click', () => closeConfirm(false));
    modal.querySelector('[data-confirm-ok]')?.addEventListener('click', () => closeConfirm(true));

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeConfirm(false);
        }
    });
}

/* -------------------------------------------------------------------------- */
/* Generic AJAX delete forms (table rows)                                     */
/* -------------------------------------------------------------------------- */

export function initAjaxDeleteForms() {
    document.addEventListener('submit', async (event) => {
        const form = event.target.closest('form[data-ajax-delete]');
        if (!form || event.defaultPrevented) return;

        event.preventDefault();

        const message = form.dataset.confirm || 'Are you sure you want to delete this item?';
        const confirmed = await confirmAction(message, {
            title: form.dataset.confirmTitle || 'Confirm delete',
            confirmLabel: form.dataset.confirmLabel || 'Delete',
        });

        if (!confirmed) return;

        const button = form.querySelector('button[type="submit"], button:not([type])');
        if (button) {
            button.disabled = true;
            button.classList.add('opacity-60');
        }

        try {
            const payload = await submitForm(form);
            showToast(payload.message ?? 'Deleted successfully.');

            if (payload.reload) {
                window.location.reload();
                return;
            }

            const row = form.closest(form.dataset.remove || 'tr');
            if (row) {
                row.style.transition = 'opacity 180ms ease';
                row.style.opacity = '0';
                window.setTimeout(() => {
                    row.remove();
                    // If table body is now empty, reload to show the empty state cleanly.
                    const tbody = document.querySelector('[data-ajax-table-body]');
                    if (tbody && tbody.children.length === 0) window.location.reload();
                }, 180);
            } else {
                window.location.reload();
            }

            if (typeof payload.count === 'number') {
                updateCartBadge(payload.count);
            }
        } catch (error) {
            showToast(error.message, 'error');
            if (button) {
                button.disabled = false;
                button.classList.remove('opacity-60');
            }
        }
    });
}

/* -------------------------------------------------------------------------- */
/* Admin orders index (filters + search)                                      */
/* -------------------------------------------------------------------------- */

export function initAdminOrdersIndex() {
    const root = document.getElementById('admin-orders-index');
    if (!root) return;

    const endpoint = root.dataset.endpoint || window.location.href;
    let controller = null;
    let timer = null;

    const swap = async (url, { push = true } = {}) => {
        controller?.abort();
        const request = new AbortController();
        controller = request;

        try {
            const response = await fetch(url, {
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin',
                signal: request.signal,
            });
            if (!response.ok) throw new Error('Failed to load orders');
            const payload = await response.json();
            if (controller !== request) return;

            const filters = document.getElementById('admin-orders-filters');
            const results = document.getElementById('admin-orders-results');
            const pending = document.getElementById('admin-orders-pending');
            if (filters && typeof payload.filters === 'string') filters.innerHTML = payload.filters;
            if (results && typeof payload.results === 'string') results.innerHTML = payload.results;
            if (pending && typeof payload.pending === 'string') pending.textContent = payload.pending;
            if (push) window.history.pushState({ adminOrders: true }, '', payload.url || url);
        } catch (error) {
            if (error.name !== 'AbortError') window.location.assign(url);
        }
    };

    root.addEventListener('click', (event) => {
        const link = event.target.closest('#admin-orders-filters a[href], #admin-orders-results a[href]');
        if (!link) return;
        if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
        if (link.target === '_blank') return;
        event.preventDefault();
        swap(link.href);
    });

    root.addEventListener('submit', (event) => {
        const form = event.target.closest('form[data-admin-orders-search]');
        if (!form) return;
        event.preventDefault();
        const url = new URL(form.action || endpoint, window.location.origin);
        const params = new URLSearchParams(new FormData(form));
        url.search = params.toString();
        swap(url.toString());
    });

    root.addEventListener('input', (event) => {
        const input = event.target.closest('input[data-admin-orders-search-input]');
        if (!input) return;
        window.clearTimeout(timer);
        timer = window.setTimeout(() => {
            const form = input.closest('form');
            if (!form) return;
            const url = new URL(form.action || endpoint, window.location.origin);
            const params = new URLSearchParams(new FormData(form));
            for (const [k, v] of [...params.entries()]) { if (!String(v).trim()) params.delete(k); }
            url.search = params.toString();
            swap(url.toString());
        }, 350);
    });

    window.addEventListener('popstate', () => {
        if (document.getElementById('admin-orders-index')) {
            swap(window.location.href, { push: false });
        }
    });
}

/* -------------------------------------------------------------------------- */
/* Admin order status update                                                  */
/* -------------------------------------------------------------------------- */

export function initAdminOrderStatus() {
    const form = document.querySelector('form[data-admin-order-status]');
    if (!form) return;

    form.addEventListener('submit', async (event) => {
        if (event.defaultPrevented) return;
        event.preventDefault();

        const button = form.querySelector('button[type="submit"], button:not([type])');
        if (button) { button.disabled = true; button.classList.add('opacity-60'); }

        try {
            const payload = await submitForm(form);
            const badge = document.getElementById('order-status-badge');
            const headerBadge = document.getElementById('order-status-badge-header');
            if (badge && typeof payload.badge === 'string') badge.innerHTML = payload.badge;
            if (headerBadge && typeof payload.badge === 'string') headerBadge.innerHTML = payload.badge;
            showToast(payload.message ?? 'Order status updated.');
        } catch (error) {
            showToast(error.message, 'error');
        } finally {
            if (button) { button.disabled = false; button.classList.remove('opacity-60'); }
        }
    });
}

/* -------------------------------------------------------------------------- */
/* Inline AJAX save for simple forms (delivery settings, profile)             */
/* -------------------------------------------------------------------------- */

export function initAjaxSaveForms() {
    document.addEventListener('submit', async (event) => {
        const form = event.target.closest('form[data-ajax-save], form[data-ajax]');
        if (!form || event.defaultPrevented) return;
        // Let specially-handled forms keep their own handlers.
        if (form.matches('[data-cart-form], [data-add-to-cart], [data-review-form], [data-admin-order-status], [data-admin-orders-search], [data-shop-search-form], [data-shop-sort-form]')) return;

        event.preventDefault();

        const button = event.submitter instanceof HTMLButtonElement
            ? event.submitter
            : form.querySelector('button[type="submit"], button:not([type])');
        const original = button?.innerHTML;
        if (button) { button.disabled = true; button.classList.add('opacity-60'); if (!button.dataset.noLoadingText) button.textContent = form.dataset.loadingText || 'Please wait…'; }

        // Clear previous inline errors
        form.querySelectorAll('[data-error-for]').forEach((el) => { el.textContent = ''; el.classList.add('hidden'); });

        try {
            const payload = await submitForm(form, event.submitter instanceof HTMLButtonElement ? event.submitter : null);
            if (payload.message) showToast(payload.message);

            if (form.hasAttribute('data-ajax-save-delivery-settings') && payload.freeDeliveryThresholdFormatted) {
                document.querySelectorAll('[data-free-delivery-threshold]').forEach((el) => {
                    el.textContent = payload.freeDeliveryThresholdFormatted;
                });
            }

            if (payload.redirect) {
                window.location.assign(payload.redirect);
                return;
            }

            if (payload.html && form.dataset.target) {
                const target = document.querySelector(form.dataset.target);
                if (target) target.innerHTML = payload.html;
            }

            // For forms that want a reset after success (e.g. some inline forms)
            if (form.hasAttribute('data-reset-on-success')) form.reset();
        } catch (error) {
            showToast(error.message, 'error');
            const errors = error.payload?.errors;
            if (errors && typeof errors === 'object') {
                Object.entries(errors).forEach(([field, messages]) => {
                    const el = form.querySelector(`[data-error-for="${CSS.escape(field)}"]`);
                    const msg = Array.isArray(messages) ? messages[0] : messages;
                    if (el && msg) { el.textContent = msg; el.classList.remove('hidden'); }
                });
            }
        } finally {
            if (button) { button.disabled = false; button.classList.remove('opacity-60'); if (original) button.innerHTML = original; }
        }
    });
}

export function initImagePreviews() {
    document.addEventListener('change', (event) => {
        const input = event.target.closest('input[type="file"][data-image-preview]');
        if (!(input instanceof HTMLInputElement)) return;

        const file = input.files?.[0];
        const target = document.querySelector(input.dataset.imagePreview);
        if (!file || !(target instanceof HTMLImageElement)) return;

        target.src = URL.createObjectURL(file);
        target.classList.remove('hidden');
    });
}

export function initAdmin() {
    initConfirmModal();
    initAjaxDeleteForms();
    initAdminOrdersIndex();
    initAdminOrderStatus();
    initAjaxSaveForms();
    initImagePreviews();
}
