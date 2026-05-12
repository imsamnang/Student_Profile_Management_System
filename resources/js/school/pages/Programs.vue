<script setup>
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';
import PageHero from '../components/PageHero.vue';

const { t } = useI18n();

const items = computed(() => [
    'early',
    'primary',
    'lower_secondary',
    'upper_secondary',
    'enrichment',
    'summer',
]);
</script>

<template>
    <PageHero :eyebrow="t('nav.programs')" :title="t('programs.title')" :subtitle="t('programs.subtitle')" />

    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <article
                v-for="key in items"
                :key="key"
                class="group rounded-3xl border border-brand-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-xl"
            >
                <div class="flex items-start justify-between">
                    <span class="grid h-12 w-12 place-items-center rounded-2xl bg-brand-50 text-brand-700 transition group-hover:bg-brand-600 group-hover:text-white">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M22 10v6M2 10l10-5 10 5-10 5z" />
                            <path d="M6 12v5c3 3 9 3 12 0v-5" />
                        </svg>
                    </span>
                    <span class="rounded-full bg-accent-100 px-3 py-1 text-[10px] font-semibold uppercase tracking-wider text-accent-700">
                        {{ key.replace('_', ' ') }}
                    </span>
                </div>
                <h3 class="mt-5 font-display text-lg font-semibold text-brand-900">
                    {{ t(`programs.items.${key}.title`) }}
                </h3>
                <p class="mt-2 text-sm leading-6 text-brand-700/90">
                    {{ t(`programs.items.${key}.text`) }}
                </p>
                <router-link
                    to="/admissions"
                    class="mt-6 inline-flex items-center gap-1 text-sm font-semibold text-brand-700 hover:text-brand-900"
                >
                    {{ t('common.apply_now') }} →
                </router-link>
            </article>
        </div>
    </section>
</template>
