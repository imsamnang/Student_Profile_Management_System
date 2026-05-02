<template>
    <div v-if="branches.length" class="dropdown branch-switcher">
        <button
            class="btn btn-light d-flex align-items-center gap-2"
            type="button"
            data-bs-toggle="dropdown"
            aria-expanded="false"
        >
            <i class="bx bx-building-house"></i>
            <span class="d-none d-sm-inline">{{ activeName }}</span>
            <span class="badge bg-primary-subtle text-primary">{{ activeCode }}</span>
        </button>
        <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="min-width: 240px">
            <li class="dropdown-header">{{ t('common.select_branch') }}</li>
            <li v-for="b in branches" :key="b.id">
                <button
                    type="button"
                    class="dropdown-item d-flex align-items-center justify-content-between"
                    :class="{ active: b.id === activeId }"
                    @click="select(b.id)"
                >
                    <span>{{ b.name_en }} <small class="text-muted">{{ b.name_kh }}</small></span>
                    <span class="badge bg-secondary-subtle text-secondary">{{ b.code }}</span>
                </button>
            </li>
        </ul>
    </div>
</template>

<script setup>
import { computed, ref } from 'vue';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

const dataEl = document.getElementById('branch-switcher-data');
const initial = dataEl ? JSON.parse(dataEl.textContent) : { branches: [], active_id: null };

const branches = ref(initial.branches || []);
const activeId = ref(initial.active_id);

const active = computed(() => branches.value.find((b) => b.id === activeId.value) || null);
const activeName = computed(() => (active.value ? active.value.name_en : t('common.select_branch')));
const activeCode = computed(() => (active.value ? active.value.code : '-'));

async function select(id) {
    try {
        await window.axios.post('/branch/switch', { branch_id: id });
        activeId.value = id;
        document.dispatchEvent(new CustomEvent('branch:changed', { detail: { branch_id: id } }));
        // Refresh any DataTable to reapply branch scope.
        if (window.$ && window.$.fn.DataTable) {
            window.$('table.dataTable').each(function () {
                window.$(this).DataTable().ajax.reload(null, false);
            });
        }
    } catch (e) {
        console.error('Failed to switch branch', e);
    }
}
</script>
