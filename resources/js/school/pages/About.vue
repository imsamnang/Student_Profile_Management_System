<script setup>
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';
import PageHero from '../components/PageHero.vue';
import SectionHeading from '../components/SectionHeading.vue';

const { t } = useI18n();

const values = computed(() => ['excellence', 'kindness', 'identity', 'curiosity']);
</script>

<template>
    <PageHero :eyebrow="t('nav.about')" :title="t('about.title')" :subtitle="t('about.subtitle')" />

    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-2">
            <div class="rounded-3xl bg-brand-50 p-8 ring-1 ring-brand-100">
                <p class="text-xs font-semibold uppercase tracking-widest text-brand-500">
                    {{ t('about.mission_label') }}
                </p>
                <h2 class="mt-2 font-display text-2xl font-bold text-brand-900">
                    {{ t('about.mission_label') }}
                </h2>
                <p class="mt-4 text-base leading-8 text-brand-800">
                    {{ t('about.mission_body') }}
                </p>
            </div>
            <div class="rounded-3xl bg-accent-50 p-8 ring-1 ring-accent-100">
                <p class="text-xs font-semibold uppercase tracking-widest text-accent-700">
                    {{ t('about.vision_label') }}
                </p>
                <h2 class="mt-2 font-display text-2xl font-bold text-brand-900">
                    {{ t('about.vision_label') }}
                </h2>
                <p class="mt-4 text-base leading-8 text-brand-800">
                    {{ t('about.vision_body') }}
                </p>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <SectionHeading :title="t('about.values_label')" align="center" />
        <ul class="mx-auto mt-10 grid max-w-4xl gap-4 sm:grid-cols-2">
            <li
                v-for="key in values"
                :key="key"
                class="flex items-start gap-3 rounded-2xl border border-brand-100 bg-white p-4 shadow-sm"
            >
                <span class="grid h-9 w-9 flex-shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-700">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20 6L9 17l-5-5" />
                    </svg>
                </span>
                <span class="text-sm leading-6 text-brand-900">
                    {{ t(`about.values.${key}`) }}
                </span>
            </li>
        </ul>
    </section>

    <section class="bg-brand-50/60 py-20">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <SectionHeading :title="t('about.history_title')" align="center" />
            <p class="mt-6 text-base leading-8 text-brand-800">
                {{ t('about.history_body') }}
            </p>
        </div>
    </section>
</template>
