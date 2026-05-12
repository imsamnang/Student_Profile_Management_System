<script setup>
defineProps({
    eyebrow: { type: String, default: '' },
    title: { type: String, required: true },
    subtitle: { type: String, default: '' },
    align: { type: String, default: 'left' },
});
</script>

<template>
    <div :class="align === 'center' ? 'mx-auto max-w-2xl text-center' : 'max-w-2xl'">
        <p v-if="eyebrow" class="text-xs font-semibold uppercase tracking-widest text-brand-500">
            {{ eyebrow }}
        </p>
        <h2 class="mt-2 font-display text-3xl font-bold tracking-tight text-brand-900 sm:text-4xl">
            {{ title }}
        </h2>
        <p v-if="subtitle" class="mt-3 text-base leading-7 text-brand-700/90">
            {{ subtitle }}
        </p>
    </div>
</template>
