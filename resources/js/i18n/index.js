import { createI18n } from 'vue-i18n';
import messages from './messages';

const initialLocale = (document.documentElement.getAttribute('lang') || 'en').toLowerCase();

const i18n = createI18n({
    legacy: false,
    globalInjection: true,
    locale: initialLocale === 'kh' ? 'kh' : 'en',
    fallbackLocale: 'en',
    messages,
});

/**
 * Switch the active locale globally without reloading the page.
 *
 * - Persists choice on the server (session) so future page loads use it.
 * - Updates Vue i18n locale.
 * - Updates `lang` attribute on <html>.
 * - Re-applies the [data-i18n="key"] translations across all blade-rendered nodes.
 */
export async function setLocale(locale) {
    if (!['en', 'kh'].includes(locale)) {
        return;
    }

    try {
        await window.axios.post('/locale', { locale });
    } catch (e) {
        // Ignore — still update the UI.
        console.warn('Could not persist locale on the server', e);
    }

    i18n.global.locale.value = locale;
    document.documentElement.setAttribute('lang', locale);
    document.body.classList.toggle('locale-kh', locale === 'kh');

    applyDomTranslations();
    document.dispatchEvent(new CustomEvent('locale:changed', { detail: { locale } }));
}

/**
 * Walk the DOM and translate elements that opt-in to client-side translation
 * via `data-i18n="my.key"` (text), `data-i18n-attr="placeholder:my.key"`, etc.
 */
export function applyDomTranslations() {
    document.querySelectorAll('[data-i18n]').forEach((el) => {
        const key = el.getAttribute('data-i18n');
        if (!key) {
            return;
        }
        el.textContent = i18n.global.t(key);
    });

    document.querySelectorAll('[data-i18n-attr]').forEach((el) => {
        const directives = el.getAttribute('data-i18n-attr').split('|');
        directives.forEach((directive) => {
            const [attr, key] = directive.split(':');
            if (attr && key) {
                el.setAttribute(attr.trim(), i18n.global.t(key.trim()));
            }
        });
    });
}

export default i18n;
