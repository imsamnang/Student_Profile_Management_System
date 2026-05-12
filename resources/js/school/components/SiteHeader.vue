<script setup>
import { ref, computed, onMounted, onUnmounted, watch } from 'vue';
import { useI18n } from 'vue-i18n';
import { useRoute } from 'vue-router';
import { navItems } from '../router';
import LocaleToggle from './LocaleToggle.vue';

const { t } = useI18n();
const route = useRoute();
const mobileOpen = ref(false);
const scrolled = ref(false);

const schoolName = computed(() => t('meta.school_name'));

function onScroll() {
    scrolled.value = window.scrollY > 8;
}

onMounted(() => {
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
});
onUnmounted(() => {
    window.removeEventListener('scroll', onScroll);
});

watch(
    () => route.fullPath,
    () => {
        mobileOpen.value = false;
    }
);
</script>

<template>
    <header
        class="sticky top-0 z-40 w-full transition-all"
        :class="
            scrolled
                ? 'bg-white/95 shadow-sm backdrop-blur supports-[backdrop-filter]:bg-white/80'
                : 'bg-white/0'
        "
    >
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-6 px-4 py-4 sm:px-6 lg:px-8">
            <!-- Brand -->
            <router-link to="/" class="flex items-center gap-3" :aria-label="schoolName">
                <span
                    class="grid h-11 w-11 place-items-center rounded-xl bg-gradient-to-br from-brand-600 to-brand-800 font-display text-lg font-bold text-white shadow-md"
                    aria-hidden="true"
                >
                    S
                </span>
                <span class="flex flex-col leading-tight">
                    <span class="font-display text-base font-bold text-brand-900 sm:text-lg">
                        {{ schoolName }}
                    </span>
                    <span class="text-[11px] uppercase tracking-widest text-brand-500/80">
                        {{ t('meta.school_tagline') }}
                    </span>
                </span>
            </router-link>

            <!-- Desktop nav -->
            <nav class="hidden items-center gap-1 lg:flex" :aria-label="t('common.menu')">
                <router-link
                    v-for="item in navItems"
                    :key="item.name"
                    :to="item.to"
                    class="rounded-lg px-3 py-2 text-sm font-medium text-brand-800 transition hover:bg-brand-50 hover:text-brand-900"
                    active-class="bg-brand-50 text-brand-900"
                    exact-active-class="bg-brand-50 text-brand-900"
                >
                    {{ t(item.label_key) }}
                </router-link>
            </nav>

            <div class="hidden items-center gap-3 lg:flex">
                <LocaleToggle />
                <router-link
                    to="/admissions"
                    class="inline-flex items-center gap-2 rounded-full bg-brand-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700"
                >
                    {{ t('nav.apply') }}
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14" />
                        <path d="M12 5l7 7-7 7" />
                    </svg>
                </router-link>
            </div>

            <!-- Mobile toggle -->
            <button
                type="button"
                class="inline-flex h-10 w-10 items-center justify-center rounded-lg text-brand-900 lg:hidden"
                :aria-expanded="mobileOpen"
                :aria-label="t('common.menu')"
                @click="mobileOpen = !mobileOpen"
            >
                <svg v-if="!mobileOpen" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 6h18" />
                    <path d="M3 12h18" />
                    <path d="M3 18h18" />
                </svg>
                <svg v-else class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M18 6L6 18" />
                    <path d="M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Mobile nav -->
        <transition
            enter-active-class="transition duration-150 ease-out"
            enter-from-class="opacity-0 -translate-y-2"
            enter-to-class="opacity-100 translate-y-0"
            leave-active-class="transition duration-150 ease-in"
            leave-from-class="opacity-100 translate-y-0"
            leave-to-class="opacity-0 -translate-y-2"
        >
            <div v-show="mobileOpen" class="border-t border-brand-100 bg-white/95 backdrop-blur lg:hidden">
                <nav class="mx-auto flex max-w-7xl flex-col gap-1 px-4 py-4 sm:px-6">
                    <router-link
                        v-for="item in navItems"
                        :key="item.name"
                        :to="item.to"
                        class="rounded-lg px-3 py-2 text-base font-medium text-brand-800 hover:bg-brand-50"
                        active-class="bg-brand-50 text-brand-900"
                    >
                        {{ t(item.label_key) }}
                    </router-link>
                    <div class="mt-2 flex items-center justify-between gap-3 border-t border-brand-100 pt-3">
                        <LocaleToggle />
                        <router-link
                            to="/admissions"
                            class="inline-flex items-center gap-2 rounded-full bg-brand-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-brand-700"
                        >
                            {{ t('nav.apply') }}
                        </router-link>
                    </div>
                </nav>
            </div>
        </transition>
    </header>
</template>
