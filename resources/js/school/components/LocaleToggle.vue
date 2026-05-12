<script setup>
import { useI18n } from 'vue-i18n';
import { setLocale } from '../i18n';

const { locale, t } = useI18n();

async function toggle() {
    await setLocale(locale.value === 'kh' ? 'en' : 'kh');
}
</script>

<template>
    <button
        type="button"
        class="inline-flex items-center gap-2 rounded-full border border-brand-200 bg-white px-3 py-1.5 text-xs font-semibold text-brand-800 transition hover:border-brand-400 hover:text-brand-900"
        :aria-label="t('common.language')"
        :title="t('common.language')"
        data-sits-locale-toggle
        @click="toggle"
    >
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="10" />
            <path d="M2 12h20" />
            <path d="M12 2a15 15 0 010 20" />
            <path d="M12 2a15 15 0 000 20" />
        </svg>
        <span :class="locale === 'en' ? 'text-brand-900' : 'text-brand-400'">EN</span>
        <span aria-hidden="true" class="text-brand-300">/</span>
        <span :class="locale === 'kh' ? 'font-khmer text-brand-900' : 'font-khmer text-brand-400'">ខ្មែរ</span>
    </button>
</template>
