<script setup>
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';
import PageHero from '../components/PageHero.vue';
import SectionHeading from '../components/SectionHeading.vue';

const { t } = useI18n();

const steps = computed(() => ['inquire', 'visit', 'assess', 'offer']);
const documents = computed(() => ['id', 'photo', 'report', 'parent']);
</script>

<template>
    <PageHero :eyebrow="t('nav.admissions')" :title="t('admissions.title')" :subtitle="t('admissions.subtitle')" />

    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <SectionHeading :title="t('admissions.steps_title')" />
        <ol class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            <li
                v-for="(key, idx) in steps"
                :key="key"
                class="relative rounded-3xl border border-brand-100 bg-white p-6 shadow-sm"
            >
                <span class="absolute -top-3 left-6 inline-flex h-7 w-7 items-center justify-center rounded-full bg-brand-600 text-xs font-bold text-white">
                    {{ idx + 1 }}
                </span>
                <h3 class="mt-3 font-display text-lg font-semibold text-brand-900">
                    {{ t(`admissions.steps.${key}.title`) }}
                </h3>
                <p class="mt-2 text-sm leading-6 text-brand-700/90">
                    {{ t(`admissions.steps.${key}.text`) }}
                </p>
            </li>
        </ol>
    </section>

    <section class="mx-auto max-w-7xl px-4 pb-16 sm:px-6 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-2">
            <div class="rounded-3xl bg-brand-50 p-8 ring-1 ring-brand-100">
                <h3 class="font-display text-2xl font-bold text-brand-900">
                    {{ t('admissions.fees_title') }}
                </h3>
                <p class="mt-4 text-base leading-8 text-brand-800">
                    {{ t('admissions.fees_body') }}
                </p>
                <router-link
                    to="/contact"
                    class="mt-6 inline-flex items-center gap-2 rounded-full bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-brand-700"
                >
                    {{ t('nav.contact') }} →
                </router-link>
            </div>
            <div class="rounded-3xl bg-white p-8 ring-1 ring-brand-100 shadow-sm">
                <h3 class="font-display text-2xl font-bold text-brand-900">
                    {{ t('admissions.documents_title') }}
                </h3>
                <ul class="mt-6 space-y-3">
                    <li
                        v-for="key in documents"
                        :key="key"
                        class="flex items-start gap-3"
                    >
                        <span class="grid h-7 w-7 flex-shrink-0 place-items-center rounded-lg bg-brand-50 text-brand-700">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M20 6L9 17l-5-5" />
                            </svg>
                        </span>
                        <span class="text-sm leading-6 text-brand-900">
                            {{ t(`admissions.documents.${key}`) }}
                        </span>
                    </li>
                </ul>
            </div>
        </div>
    </section>
</template>
