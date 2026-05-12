<script setup>
import { onMounted } from 'vue';
import { useI18n } from 'vue-i18n';
import SiteHeader from './components/SiteHeader.vue';
import SiteFooter from './components/SiteFooter.vue';

const { t, locale } = useI18n();

onMounted(() => {
    // Sync <html lang> with i18n locale, in case it was loaded from localStorage.
    document.documentElement.setAttribute('lang', locale.value);
    document.body.classList.toggle('locale-kh', locale.value === 'kh');
    // Title is wired here too so first-load also gets it.
    document.title = t('meta.school_name_full') + ' · ' + t('meta.school_tagline');
});
</script>

<template>
    <div class="flex min-h-screen flex-col bg-white text-brand-950 antialiased">
        <SiteHeader />
        <main class="flex-1">
            <router-view />
        </main>
        <SiteFooter />
    </div>
</template>
