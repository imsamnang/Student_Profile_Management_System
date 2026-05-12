<script setup>
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';
import { navItems } from '../router';

const { t } = useI18n();
const year = computed(() => new Date().getFullYear());
</script>

<template>
    <footer class="mt-16 bg-brand-950 text-brand-100">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 py-12 sm:px-6 lg:grid-cols-4 lg:px-8">
            <div class="lg:col-span-2">
                <div class="flex items-center gap-3">
                    <span
                        class="grid h-11 w-11 place-items-center rounded-xl bg-gradient-to-br from-brand-600 to-brand-400 font-display text-lg font-bold text-white"
                        aria-hidden="true"
                    >
                        S
                    </span>
                    <span class="flex flex-col leading-tight">
                        <span class="font-display text-base font-bold text-white">
                            {{ t('meta.school_name') }}
                        </span>
                        <span class="text-[11px] uppercase tracking-widest text-brand-300">
                            {{ t('meta.school_tagline') }}
                        </span>
                    </span>
                </div>
                <p class="mt-4 max-w-md text-sm leading-relaxed text-brand-200">
                    {{ t('home.cta_subtitle') }}
                </p>
            </div>

            <div>
                <h3 class="text-sm font-semibold uppercase tracking-wider text-brand-300">
                    {{ t('common.menu') }}
                </h3>
                <ul class="mt-3 space-y-2 text-sm">
                    <li v-for="item in navItems" :key="item.name">
                        <router-link
                            :to="item.to"
                            class="text-brand-100 hover:text-white"
                        >
                            {{ t(item.label_key) }}
                        </router-link>
                    </li>
                </ul>
            </div>

            <div>
                <h3 class="text-sm font-semibold uppercase tracking-wider text-brand-300">
                    {{ t('contact.details_title') }}
                </h3>
                <ul class="mt-3 space-y-2 text-sm text-brand-100">
                    <li>{{ t('meta.footer_address') }}</li>
                    <li>{{ t('meta.footer_phone') }}</li>
                    <li>{{ t('meta.footer_email') }}</li>
                </ul>
                <a
                    href="/admin"
                    class="mt-4 inline-block text-xs font-semibold uppercase tracking-wider text-brand-300 hover:text-white"
                >
                    {{ t('nav.student_portal') }} →
                </a>
            </div>
        </div>
        <div class="border-t border-brand-900/60">
            <div class="mx-auto flex max-w-7xl flex-col gap-2 px-4 py-5 text-xs text-brand-300 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
                <span>© {{ year }} {{ t('meta.school_name') }}. All rights reserved.</span>
                <span class="font-khmer">{{ t('meta.school_tagline') }}</span>
            </div>
        </div>
    </footer>
</template>
