<script setup>
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';
import PageHero from '../components/PageHero.vue';

const { t } = useI18n();

const items = computed(() =>
    ['a', 'b', 'c'].map((key) => ({
        key,
        date: t(`news.sample.${key}.date`),
        title: t(`news.sample.${key}.title`),
        excerpt: t(`news.sample.${key}.excerpt`),
    }))
);
</script>

<template>
    <PageHero :eyebrow="t('nav.news')" :title="t('news.title')" :subtitle="t('news.subtitle')" />

    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
            <article
                v-for="item in items"
                :key="item.key"
                class="overflow-hidden rounded-3xl border border-brand-100 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg"
            >
                <div class="h-44 bg-gradient-to-br from-brand-300 via-brand-100 to-accent-200" aria-hidden="true" />
                <div class="p-6">
                    <p class="text-xs font-semibold uppercase tracking-widest text-brand-500">
                        {{ item.date }}
                    </p>
                    <h3 class="mt-2 font-display text-lg font-semibold text-brand-900">
                        {{ item.title }}
                    </h3>
                    <p class="mt-2 text-sm leading-6 text-brand-700/90">
                        {{ item.excerpt }}
                    </p>
                    <a
                        href="#"
                        class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-brand-700 hover:text-brand-900"
                    >
                        {{ t('common.read_more') }} →
                    </a>
                </div>
            </article>
        </div>
    </section>
</template>
