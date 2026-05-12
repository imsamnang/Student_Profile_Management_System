<script setup>
defineProps({
    eyebrow: { type: String, default: '' },
    title: { type: String, required: true },
    subtitle: { type: String, default: '' },
});
</script>

<template>
    <section class="relative isolate overflow-hidden bg-gradient-to-br from-brand-50 via-white to-accent-50">
        <div class="absolute inset-0 -z-10 opacity-40">
            <svg class="h-full w-full" viewBox="0 0 800 400" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <defs>
                    <pattern id="dotgrid" x="0" y="0" width="20" height="20" patternUnits="userSpaceOnUse">
                        <circle cx="1" cy="1" r="1" fill="rgb(99 102 241 / 0.25)" />
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#dotgrid)" />
            </svg>
        </div>
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8 lg:py-24">
            <p v-if="eyebrow" class="text-xs font-semibold uppercase tracking-widest text-brand-500">
                {{ eyebrow }}
            </p>
            <h1 class="mt-2 font-display text-4xl font-bold tracking-tight text-brand-950 sm:text-5xl">
                {{ title }}
            </h1>
            <p v-if="subtitle" class="mt-4 max-w-2xl text-lg leading-8 text-brand-700">
                {{ subtitle }}
            </p>
        </div>
    </section>
</template>
