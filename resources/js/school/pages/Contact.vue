<script setup>
import { ref } from 'vue';
import { useI18n } from 'vue-i18n';
import PageHero from '../components/PageHero.vue';

const { t } = useI18n();

const form = ref({ name: '', email: '', phone: '', message: '' });
const sent = ref(false);

function submit() {
    // Public site — no backend wired yet; this is a UI-only placeholder.
    sent.value = true;
    setTimeout(() => {
        form.value = { name: '', email: '', phone: '', message: '' };
        sent.value = false;
    }, 4000);
}
</script>

<template>
    <PageHero :eyebrow="t('nav.contact')" :title="t('contact.title')" :subtitle="t('contact.subtitle')" />

    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-5">
            <div class="lg:col-span-3">
                <form
                    class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-brand-100 sm:p-8"
                    @submit.prevent="submit"
                >
                    <div class="grid gap-5 sm:grid-cols-2">
                        <label class="block">
                            <span class="block text-sm font-medium text-brand-900">
                                {{ t('contact.form.name') }}
                            </span>
                            <input
                                v-model="form.name"
                                type="text"
                                required
                                class="mt-1 block w-full rounded-xl border border-brand-200 bg-white px-3 py-2.5 text-sm shadow-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-200"
                            />
                        </label>
                        <label class="block">
                            <span class="block text-sm font-medium text-brand-900">
                                {{ t('contact.form.email') }}
                            </span>
                            <input
                                v-model="form.email"
                                type="email"
                                required
                                class="mt-1 block w-full rounded-xl border border-brand-200 bg-white px-3 py-2.5 text-sm shadow-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-200"
                            />
                        </label>
                        <label class="block sm:col-span-2">
                            <span class="block text-sm font-medium text-brand-900">
                                {{ t('contact.form.phone') }}
                            </span>
                            <input
                                v-model="form.phone"
                                type="tel"
                                class="mt-1 block w-full rounded-xl border border-brand-200 bg-white px-3 py-2.5 text-sm shadow-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-200"
                            />
                        </label>
                        <label class="block sm:col-span-2">
                            <span class="block text-sm font-medium text-brand-900">
                                {{ t('contact.form.message') }}
                            </span>
                            <textarea
                                v-model="form.message"
                                rows="5"
                                required
                                :placeholder="t('contact.form.placeholder_message')"
                                class="mt-1 block w-full rounded-xl border border-brand-200 bg-white px-3 py-2.5 text-sm shadow-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-200"
                            />
                        </label>
                    </div>
                    <div class="mt-6 flex flex-wrap items-center justify-between gap-3">
                        <p v-if="sent" class="text-sm font-medium text-emerald-700" role="status">
                            {{ t('contact.form.success') }}
                        </p>
                        <button
                            type="submit"
                            class="ml-auto inline-flex items-center gap-2 rounded-full bg-brand-600 px-6 py-2.5 text-sm font-semibold text-white shadow-md transition hover:bg-brand-700"
                        >
                            {{ t('contact.form.submit') }}
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 2L11 13" />
                                <path d="M22 2l-7 20-4-9-9-4 20-7z" />
                            </svg>
                        </button>
                    </div>
                </form>
            </div>

            <aside class="lg:col-span-2">
                <div class="rounded-3xl bg-brand-50 p-6 ring-1 ring-brand-100 sm:p-8">
                    <h3 class="font-display text-xl font-bold text-brand-900">
                        {{ t('contact.details_title') }}
                    </h3>
                    <dl class="mt-6 space-y-5 text-sm">
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-widest text-brand-500">
                                {{ t('contact.address_label') }}
                            </dt>
                            <dd class="mt-1 text-brand-900">{{ t('meta.footer_address') }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-widest text-brand-500">
                                {{ t('contact.phone_label') }}
                            </dt>
                            <dd class="mt-1 text-brand-900">{{ t('meta.footer_phone') }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-widest text-brand-500">
                                {{ t('contact.email_label') }}
                            </dt>
                            <dd class="mt-1 text-brand-900">{{ t('meta.footer_email') }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-widest text-brand-500">
                                {{ t('contact.hours_label') }}
                            </dt>
                            <dd class="mt-1 text-brand-900">{{ t('contact.hours_value') }}</dd>
                        </div>
                    </dl>
                </div>
                <div class="mt-6 overflow-hidden rounded-3xl ring-1 ring-brand-100">
                    <iframe
                        :title="t('contact.map_label')"
                        src="https://www.openstreetmap.org/export/embed.html?bbox=104.91%2C11.55%2C104.93%2C11.57&amp;layer=mapnik"
                        class="block h-64 w-full"
                        loading="lazy"
                        referrerpolicy="no-referrer"
                    />
                </div>
            </aside>
        </div>
    </section>
</template>
