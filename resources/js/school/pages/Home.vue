<script setup>
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';
import SectionHeading from '../components/SectionHeading.vue';

const { t } = useI18n();

const stats = computed(() => [
    { label: t('home.stats.students'), value: '800+' },
    { label: t('home.stats.teachers'), value: '60' },
    { label: t('home.stats.programs'), value: '4' },
    { label: t('home.stats.years'), value: '10' },
]);

const pillars = computed(() => [
    { key: 'bilingual', icon: 'globe' },
    { key: 'stem', icon: 'beaker' },
    { key: 'community', icon: 'heart' },
    { key: 'campus', icon: 'building' },
]);

const programs = computed(() => [
    'early',
    'primary',
    'lower_secondary',
    'upper_secondary',
]);

const news = computed(() => [
    { key: 'a', tag: 'Open House' },
    { key: 'b', tag: 'STEAM' },
    { key: 'c', tag: 'Campus' },
]);
</script>

<template>
    <!-- Hero -->
    <section class="relative isolate overflow-hidden bg-gradient-to-br from-brand-50 via-white to-accent-50">
        <div class="absolute inset-x-0 top-0 -z-10 h-96 opacity-40" aria-hidden="true">
            <svg class="h-full w-full" viewBox="0 0 800 400" fill="none">
                <defs>
                    <pattern id="dotgrid-h" x="0" y="0" width="20" height="20" patternUnits="userSpaceOnUse">
                        <circle cx="1" cy="1" r="1" fill="rgb(99 102 241 / 0.25)" />
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#dotgrid-h)" />
            </svg>
        </div>

        <div class="mx-auto grid max-w-7xl gap-12 px-4 py-20 sm:px-6 lg:grid-cols-12 lg:gap-8 lg:px-8 lg:py-28">
            <div class="lg:col-span-7">
                <p class="text-sm font-semibold uppercase tracking-widest text-brand-500">
                    {{ t('home.hero_eyebrow') }}
                </p>
                <h1 class="mt-3 font-display text-5xl font-extrabold leading-[1.05] tracking-tight text-brand-950 sm:text-6xl">
                    <span class="block font-khmer text-brand-900">{{ t('meta.school_name') }}</span>
                    <span class="mt-3 block text-3xl font-semibold text-brand-700 sm:text-4xl">
                        {{ t('meta.school_tagline') }}
                    </span>
                </h1>
                <p class="mt-6 max-w-xl text-lg leading-8 text-brand-700">
                    {{ t('home.why_subtitle') }}
                </p>
                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <router-link
                        to="/admissions"
                        class="inline-flex items-center gap-2 rounded-full bg-brand-600 px-6 py-3 text-sm font-semibold text-white shadow-md transition hover:bg-brand-700"
                    >
                        {{ t('home.hero_cta_primary') }}
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14" />
                            <path d="M12 5l7 7-7 7" />
                        </svg>
                    </router-link>
                    <router-link
                        to="/programs"
                        class="inline-flex items-center gap-2 rounded-full border border-brand-200 bg-white px-6 py-3 text-sm font-semibold text-brand-900 transition hover:border-brand-400"
                    >
                        {{ t('home.hero_cta_secondary') }}
                    </router-link>
                </div>
            </div>

            <!-- Hero card -->
            <div class="lg:col-span-5">
                <div class="relative">
                    <div class="absolute -inset-4 -z-10 rotate-2 rounded-3xl bg-gradient-to-br from-brand-200 to-accent-200 opacity-60 blur-2xl" aria-hidden="true" />
                    <div class="rounded-3xl bg-white p-6 shadow-xl ring-1 ring-brand-100 sm:p-8">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-widest text-brand-500">
                                    {{ t('meta.school_name') }}
                                </p>
                                <h3 class="mt-2 font-display text-xl font-bold text-brand-900">
                                    {{ t('home.cta_title') }}
                                </h3>
                            </div>
                            <span class="grid h-12 w-12 place-items-center rounded-2xl bg-brand-50 text-brand-700">
                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M22 10v6M2 10l10-5 10 5-10 5z" />
                                    <path d="M6 12v5c3 3 9 3 12 0v-5" />
                                </svg>
                            </span>
                        </div>
                        <dl class="mt-6 grid grid-cols-2 gap-4">
                            <div v-for="stat in stats" :key="stat.label" class="rounded-2xl bg-brand-50 p-4">
                                <dt class="text-xs font-medium uppercase tracking-widest text-brand-500">
                                    {{ stat.label }}
                                </dt>
                                <dd class="mt-1 font-display text-2xl font-bold text-brand-900">
                                    {{ stat.value }}
                                </dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why pillars -->
    <section class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
        <SectionHeading
            :eyebrow="t('meta.school_name')"
            :title="t('home.why_title')"
            :subtitle="t('home.why_subtitle')"
            align="center"
        />
        <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            <article
                v-for="p in pillars"
                :key="p.key"
                class="group rounded-3xl border border-brand-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg"
            >
                <div class="grid h-12 w-12 place-items-center rounded-2xl bg-brand-50 text-brand-700 transition group-hover:bg-brand-600 group-hover:text-white">
                    <svg v-if="p.icon === 'globe'" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <path d="M2 12h20M12 2a15 15 0 010 20M12 2a15 15 0 000 20" />
                    </svg>
                    <svg v-else-if="p.icon === 'beaker'" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M10 2v6L4 20a2 2 0 002 2h12a2 2 0 002-2L14 8V2" />
                        <path d="M9 2h6" />
                    </svg>
                    <svg v-else-if="p.icon === 'heart'" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78L12 21.23l8.84-8.84a5.5 5.5 0 000-7.78z" />
                    </svg>
                    <svg v-else class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="18" height="18" rx="2" />
                        <path d="M3 9h18M9 21V9" />
                    </svg>
                </div>
                <h3 class="mt-5 font-display text-lg font-semibold text-brand-900">
                    {{ t(`home.pillars.${p.key}.title`) }}
                </h3>
                <p class="mt-2 text-sm leading-6 text-brand-700/90">
                    {{ t(`home.pillars.${p.key}.text`) }}
                </p>
            </article>
        </div>
    </section>

    <!-- Programs strip -->
    <section class="bg-brand-50/60 py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <SectionHeading
                    :eyebrow="t('nav.programs')"
                    :title="t('home.programs_title')"
                    :subtitle="t('home.programs_subtitle')"
                />
                <router-link
                    to="/programs"
                    class="inline-flex items-center gap-1 text-sm font-semibold text-brand-700 hover:text-brand-900"
                >
                    {{ t('home.programs_cta') }} →
                </router-link>
            </div>
            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <article
                    v-for="key in programs"
                    :key="key"
                    class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-brand-100 transition hover:shadow-lg"
                >
                    <div class="flex items-start justify-between">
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
                </article>
            </div>
        </div>
    </section>

    <!-- News strip -->
    <section class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <SectionHeading
                :eyebrow="t('nav.news')"
                :title="t('home.news_title')"
                :subtitle="t('home.news_subtitle')"
            />
            <router-link
                to="/news"
                class="inline-flex items-center gap-1 text-sm font-semibold text-brand-700 hover:text-brand-900"
            >
                {{ t('home.news_cta') }} →
            </router-link>
        </div>
        <div class="mt-10 grid gap-6 md:grid-cols-3">
            <article
                v-for="item in news"
                :key="item.key"
                class="overflow-hidden rounded-3xl border border-brand-100 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg"
            >
                <div class="h-40 bg-gradient-to-br from-brand-200 via-brand-100 to-accent-100" aria-hidden="true" />
                <div class="p-6">
                    <div class="flex items-center gap-2 text-xs text-brand-500">
                        <span class="rounded-full bg-brand-50 px-2 py-1 font-medium">{{ item.tag }}</span>
                        <span>·</span>
                        <span>{{ t(`news.sample.${item.key}.date`) }}</span>
                    </div>
                    <h3 class="mt-3 font-display text-lg font-semibold text-brand-900">
                        {{ t(`news.sample.${item.key}.title`) }}
                    </h3>
                    <p class="mt-2 line-clamp-3 text-sm leading-6 text-brand-700/90">
                        {{ t(`news.sample.${item.key}.excerpt`) }}
                    </p>
                </div>
            </article>
        </div>
    </section>

    <!-- CTA -->
    <section class="bg-brand-900">
        <div class="mx-auto flex max-w-7xl flex-col items-start gap-6 px-4 py-16 sm:px-6 lg:flex-row lg:items-center lg:justify-between lg:px-8">
            <div>
                <h2 class="font-display text-3xl font-bold tracking-tight text-white sm:text-4xl">
                    {{ t('home.cta_title') }}
                </h2>
                <p class="mt-2 max-w-2xl text-brand-100">
                    {{ t('home.cta_subtitle') }}
                </p>
            </div>
            <router-link
                to="/admissions"
                class="inline-flex items-center gap-2 rounded-full bg-white px-6 py-3 text-sm font-semibold text-brand-900 shadow-md hover:bg-brand-50"
            >
                {{ t('common.apply_now') }}
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 12h14" />
                    <path d="M12 5l7 7-7 7" />
                </svg>
            </router-link>
        </div>
    </section>
</template>
