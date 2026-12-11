import Alpine from 'alpinejs';
import { initShopAjax } from './shop';
import { initStorefront } from './storefront';
import { initAdmin } from './admin';

window.Alpine = Alpine;

Alpine.start();

const boot = () => {
    initShopAjax();
    initStorefront();
    initAdmin();
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
} else {
    boot();
}
