<template>
    <div class="dropdown locale-switcher">
        <button
            class="btn btn-light btn-icon"
            type="button"
            data-bs-toggle="dropdown"
            aria-expanded="false"
            :title="t('common.language')"
        >
            <span v-if="locale === 'kh'" class="fw-semibold">ខ្មែរ</span>
            <span v-else class="fw-semibold">EN</span>
        </button>
        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
            <li>
                <button
                    type="button"
                    class="dropdown-item d-flex align-items-center gap-2"
                    :class="{ active: locale === 'en' }"
                    @click="switchTo('en')"
                >
                    <span class="fw-semibold">EN</span>
                    <span>{{ t('common.english') }}</span>
                </button>
            </li>
            <li>
                <button
                    type="button"
                    class="dropdown-item d-flex align-items-center gap-2"
                    :class="{ active: locale === 'kh' }"
                    @click="switchTo('kh')"
                >
                    <span class="fw-semibold">KH</span>
                    <span>{{ t('common.khmer') }}</span>
                </button>
            </li>
        </ul>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';
import { setLocale } from '../i18n';

const { t, locale: i18nLocale } = useI18n();
const locale = computed(() => i18nLocale.value);

async function switchTo(target) {
    await setLocale(target);
}
</script>
