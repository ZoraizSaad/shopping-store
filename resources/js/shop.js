/**
 * Progressive AJAX filtering for the shop listing page.
 *
 * The server renders the page normally. Once this script is loaded, search,
 * category links, highlights, sorting and pagination are fetched in the
 * background and the affected sections are swapped in without a full reload.
 *
 * The matching controller response lives in ShopController@index and returns
 * the rendered partials as JSON when the request expects JSON.
 */
export function initShopAjax() {
    const app = document.getElementById('shop-app');

    // Only run on the shop listing, and only once.
    if (!app || app.dataset.shopAjaxReady === 'true') {
        return;
    }

    app.dataset.shopAjaxReady = 'true';

    const endpoint = new URL(app.dataset.shopEndpoint, window.location.origin);
    const basePath = endpoint.pathname.replace(/\/+$/, '');

    const header = () => document.getElementById('shop-header');
    const filters = () => document.getElementById('shop-filters');
    const results = () => document.getElementById('shop-results');

    let currentUrl = new URL(window.location.href);
    let controller = null;
    let searchTimer = null;

    const isShopUrl = (url) => {
        try {
            return new URL(url, window.location.origin).pathname.replace(/\/+$/, '') === basePath;
        } catch {
            return false;
        }
    };

    const setLoading = (active) => {
        const panel = results();

        if (!panel) {
            return;
        }

        panel.classList.toggle('opacity-60', active);
        panel.classList.toggle('pointer-events-none', active);
        panel.setAttribute('aria-busy', active ? 'true' : 'false');
    };

    const focusResults = () => {
        const panel = results();

        if (panel) {
            panel.focus({ preventScroll: true });
        }
    };

    const scrollToResults = () => {
        const panel = results();

        if (!panel) {
            return;
        }

        const reduceMotion = window.matchMedia?.('(prefers-reduced-motion: reduce)')?.matches;

        panel.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' });
    };

    const applyHtml = (data, { replaceFilters, refocusSearch, scroll }) => {
        const headerEl = header();
        const filtersEl = filters();
        const resultsEl = results();

        if (headerEl && typeof data.header === 'string') {
            headerEl.innerHTML = data.header;
        }

        if (replaceFilters && filtersEl && typeof data.filters === 'string') {
            filtersEl.innerHTML = data.filters;
        }

        if (resultsEl && typeof data.results === 'string') {
            resultsEl.innerHTML = data.results;
        }

        // The search box is re-rendered with the server value, so put the
        // cursor back where the user left it when they are typing.
        if (refocusSearch) {
            const input = filtersEl?.querySelector('input[type="search"][name="q"]');

            if (input) {
                input.focus({ preventScroll: true });

                const length = input.value.length;

                try {
                    input.setSelectionRange(length, length);
                } catch {
                    // Some input types do not support selection ranges.
                }
            }

            return;
        }

        // Link and select clicks replace the element that had focus, so move
        // focus to the results region and bring it back into view.
        focusResults();

        if (scroll) {
            scrollToResults();
        }
    };

    const load = async (url, { replaceFilters = true, push = true, refocusSearch = false, scroll = true } = {}) => {
        controller?.abort();

        const request = new AbortController();
        controller = request;

        setLoading(true);

        try {
            const response = await fetch(url, {
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                credentials: 'same-origin',
                signal: request.signal,
            });

            if (!response.ok) {
                throw new Error(`Shop request failed with status ${response.status}`);
            }

            const data = await response.json();

            // A newer request has taken over since this one started.
            if (controller !== request) {
                return;
            }

            applyHtml(data, { replaceFilters, refocusSearch, scroll });

            currentUrl = new URL(data.url || url, window.location.origin);

            if (push) {
                window.history.pushState({ shopAjax: true }, '', currentUrl.toString());
            }
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }

            // Never trap the user on a broken page: fall back to a normal visit.
            window.location.assign(url);
        } finally {
            if (controller === request) {
                setLoading(false);
            }
        }
    };

    // Category links, highlights, pagination, breadcrumbs and "view all".
    app.addEventListener('click', (event) => {
        if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
            return;
        }

        const link = event.target.closest('a[href]');

        if (!link || link.target === '_blank' || link.hasAttribute('download')) {
            return;
        }

        if (!isShopUrl(link.href)) {
            return;
        }

        event.preventDefault();

        load(link.href, { replaceFilters: true });
    });

    // Sort dropdown: build the URL from the current state so it never carries
    // a stale search term.
    app.addEventListener('change', (event) => {
        const select = event.target.closest('select[name="sort"]');

        if (!select) {
            return;
        }

        const url = new URL(currentUrl.toString());
        url.searchParams.set('sort', select.value);
        url.searchParams.delete('page');

        load(url.toString(), { replaceFilters: true });
    });

    // Live search: debounce, and abort an in-flight request as soon as the
    // user keeps typing so stale results never overwrite fresh input.
    app.addEventListener('input', (event) => {
        const input = event.target.closest('input[type="search"][name="q"]');

        if (!input || !input.closest('#shop-filters')) {
            return;
        }

        controller?.abort();
        clearTimeout(searchTimer);

        searchTimer = setTimeout(() => {
            const url = new URL(currentUrl.toString());
            const value = input.value.trim();

            if (value.length > 0) {
                url.searchParams.set('q', value);
            } else {
                url.searchParams.delete('q');
            }

            url.searchParams.delete('page');

            load(url.toString(), { replaceFilters: true, refocusSearch: true, scroll: false });
        }, 400);
    });

    // Enter / "Apply search" submit.
    app.addEventListener('submit', (event) => {
        const form = event.target;

        if (!form.closest('#shop-filters')) {
            return;
        }

        if ((form.method || 'get').toLowerCase() !== 'get') {
            return;
        }

        event.preventDefault();
        clearTimeout(searchTimer);

        const url = new URL(form.action, window.location.origin);

        new URLSearchParams(new FormData(form)).forEach((value, key) => {
            if (String(value).length > 0) {
                url.searchParams.set(key, String(value));
            } else {
                url.searchParams.delete(key);
            }
        });

        url.searchParams.delete('page');

        load(url.toString(), { replaceFilters: true, refocusSearch: true, scroll: false });
    });

    // Browser back/forward between AJAX states.
    window.addEventListener('popstate', () => {
        if (!document.getElementById('shop-app')) {
            return;
        }

        if (!isShopUrl(window.location.href)) {
            window.location.reload();

            return;
        }

        load(window.location.href, { replaceFilters: true, push: false });
    });
}
