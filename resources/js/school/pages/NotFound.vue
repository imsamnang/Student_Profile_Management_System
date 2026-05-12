<script setup>
import { useI18n } from 'vue-i18n';
const { t } = useI18n();
</script>

<template>
    <section class="mx-auto flex max-w-7xl flex-col items-center px-4 py-24 text-center sm:px-6 lg:px-8">
        <p class="font-display text-7xl font-extrabold text-brand-600">404</p>
        <h1 class="mt-3 font-display text-3xl font-bold text-brand-900">
            {{ t('not_found.title') }}
        </h1>
        <p class="mt-2 max-w-md text-brand-700">{{ t('not_found.subtitle') }}</p>
        <router-link
            to="/"
            class="mt-8 inline-flex items-center gap-2 rounded-full bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white shadow-md hover:bg-brand-700"
        >
            ← {{ t('common.back_to_home') }}
        </router-link>
    </section>
</template>
