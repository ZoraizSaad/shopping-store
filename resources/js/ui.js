/**
 * Shared storefront UI helpers: toast notifications and live cart badges.
 */

export function showToast(message, type = 'success') {
    const container = document.getElementById('toast-container');

    if (!container || !message) {
        return;
    }

    const isError = type === 'error';

    const toast = document.createElement('div');
    toast.className = [
        'pointer-events-auto flex items-start gap-2.5 rounded-xl border px-4 py-3 text-sm font-medium shadow-lg',
        isError
            ? 'border-red-200 bg-red-50 text-red-800'
            : 'border-emerald-200 bg-emerald-50 text-emerald-800',
    ].join(' ');
    toast.style.opacity = '0';
    toast.style.transform = 'translateY(8px)';

    const icon = document.createElement('span');
    icon.className =
        'mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full ' +
        (isError ? 'bg-red-100 text-red-600' : 'bg-emerald-100 text-emerald-600');
    icon.innerHTML = isError
        ? '<svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 9v4m0 4h.01M10.3 3.9L2.8 17a1.5 1.5 0 001.3 2.2h15.8a1.5 1.5 0 001.3-2.2L13.7 3.9a1.5 1.5 0 00-2.6 0z"/></svg>'
        : '<svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7"/></svg>';

    const text = document.createElement('p');
    text.className = 'flex-1 leading-5';
    text.textContent = message;

    toast.append(icon, text);
    container.appendChild(toast);

    requestAnimationFrame(() => {
        toast.style.transition = 'opacity 180ms ease, transform 180ms ease';
        toast.style.opacity = '1';
        toast.style.transform = 'translateY(0)';
    });

    window.setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateY(-4px)';
        window.setTimeout(() => toast.remove(), 220);
    }, 4200);
}

export function updateCartBadge(count) {
    const value = Number(count) || 0;

    document.querySelectorAll('[data-cart-count]').forEach((element) => {
        element.textContent = String(value);
        element.classList.toggle('hidden', value <= 0);
    });

    window.dispatchEvent(new CustomEvent('cart:updated', { detail: { count: value } }));
}
