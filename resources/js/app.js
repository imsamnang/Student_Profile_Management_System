import './bootstrap';
import 'bootstrap';

import { createApp } from 'vue';
import i18n, { applyDomTranslations, setLocale } from './i18n';
import LocaleSwitcher from './components/LocaleSwitcher.vue';
import BranchSwitcher from './components/BranchSwitcher.vue';

import { initDataTables } from './admin/datatables';
import initAdminFormHelpers from './admin/forms';

// Mount Vue 3 micro-app on the admin shell.
const app = createApp({});
app.component('locale-switcher', LocaleSwitcher);
app.component('branch-switcher', BranchSwitcher);
app.use(i18n);
app.mount('#app');

// Initialise non-Vue UX helpers.
initDataTables();
initAdminFormHelpers();
applyDomTranslations();

// Sidebar toggle (mobile)
document.addEventListener('click', (e) => {
    const tgl = e.target.closest('[data-spms-toggle="sidebar"]');
    if (tgl) {
        document.body.classList.toggle('sidebar-open');
    }
    if (e.target.classList.contains('sidebar-overlay')) {
        document.body.classList.remove('sidebar-open');
    }
});

// Re-init helpers after Yajra DataTable redraws the body
document.addEventListener('record:changed', () => {
    initAdminFormHelpers();
});

window.spmsSetLocale = setLocale;
