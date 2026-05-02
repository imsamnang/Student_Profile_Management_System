import flatpickr from 'flatpickr';
import TomSelect from 'tom-select';
import Swal from 'sweetalert2';

/**
 * Initialise flatpickr on inputs marked with .spms-flatpickr.
 *
 * Modes via data-mode:
 *   - "date" (default)
 *   - "datetime" → enableTime: true, includes time
 *   - "time"     → noCalendar: true, enableTime: true
 *   - "range"    → mode: range
 */
export function initFlatpickr() {
    document.querySelectorAll('input.spms-flatpickr').forEach((el) => {
        if (el._flatpickr) {
            return;
        }
        const mode = el.dataset.mode || 'date';
        const opts = { allowInput: true };

        if (mode === 'datetime') {
            opts.enableTime = true;
            opts.dateFormat = el.dataset.format || 'Y-m-d H:i';
            opts.time_24hr = true;
        } else if (mode === 'time') {
            opts.noCalendar = true;
            opts.enableTime = true;
            opts.time_24hr = true;
            opts.dateFormat = el.dataset.format || 'H:i';
        } else if (mode === 'range') {
            opts.mode = 'range';
            opts.dateFormat = el.dataset.format || 'Y-m-d';
        } else {
            opts.dateFormat = el.dataset.format || 'Y-m-d';
        }

        flatpickr(el, opts);
    });
}

/**
 * Initialise Tom Select on selects marked with .spms-select.
 *
 * Options via data-* attrs:
 *   - data-create="1"          → allow creating new options
 *   - data-multiple="1"        → multi-select
 *   - data-ajax="/url"         → ajax data source (returns [{id,text}])
 *   - data-placeholder="..."   → placeholder text
 */
export function initTomSelect() {
    document.querySelectorAll('select.spms-select').forEach((el) => {
        if (el.tomselect) {
            return;
        }

        const opts = {
            create: el.dataset.create === '1',
            allowEmptyOption: true,
            persist: false,
            placeholder: el.dataset.placeholder || '',
            plugins: [],
        };

        if (el.dataset.multiple === '1') {
            opts.plugins.push('remove_button');
            opts.maxItems = null;
        }

        if (el.dataset.ajax) {
            opts.valueField = 'id';
            opts.labelField = 'text';
            opts.searchField = ['text'];
            opts.preload = true;
            opts.load = function (query, callback) {
                window.axios
                    .get(el.dataset.ajax, { params: { q: query } })
                    .then((res) => callback(res.data.results || res.data || []))
                    .catch(() => callback());
            };
        }

        new TomSelect(el, opts);
    });
}

/**
 * Wire delete buttons that opt-in via .spms-confirm-delete.
 *
 * The button must declare:
 *   - data-url="/admin/students/123"
 *   - data-method="DELETE" (default DELETE)
 *   - data-row-id (optional) for client-side row removal
 *   - data-success-event (optional) custom event name
 */
export function initConfirmDelete() {
    document.body.addEventListener('click', async (e) => {
        const btn = e.target.closest('.spms-confirm-delete');
        if (!btn) {
            return;
        }
        e.preventDefault();
        e.stopPropagation();

        const messages = window.spmsConfirmDeleteMessages || {
            title: 'Are you sure?',
            text: 'You are about to delete this record. This action cannot be undone.',
            confirm: 'Yes, delete it!',
            cancel: 'Cancel',
        };

        const result = await Swal.fire({
            title: messages.title,
            text: messages.text,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: messages.confirm,
            cancelButtonText: messages.cancel,
            confirmButtonColor: '#dc3545',
            reverseButtons: true,
        });

        if (!result.isConfirmed) {
            return;
        }

        try {
            const method = (btn.dataset.method || 'DELETE').toUpperCase();
            const res = await window.axios({
                method,
                url: btn.dataset.url,
            });

            // Show flasher-style success toast (PHPFlasher render):
            if (res.data && Array.isArray(res.data.envelopes)) {
                window.flasher && window.flasher.render(res.data);
            } else {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: (res.data && res.data.message) || 'Deleted',
                    showConfirmButton: false,
                    timer: 2200,
                    timerProgressBar: true,
                });
            }

            // Reload nearest DataTable if any.
            const tableEl = btn.closest('table');
            if (tableEl && window.$ && window.$.fn.DataTable.isDataTable(tableEl)) {
                window.$(tableEl).DataTable().ajax.reload(null, false);
            } else {
                // Fallback: dispatch generic event for consumers.
                document.dispatchEvent(
                    new CustomEvent('record:deleted', {
                        detail: { url: btn.dataset.url },
                    }),
                );
            }
        } catch (err) {
            const msg =
                (err.response && err.response.data && err.response.data.message) ||
                'Could not delete record';
            Swal.fire({ icon: 'error', title: 'Error', text: msg });
        }
    });
}

export function initAdminFormHelpers() {
    initFlatpickr();
    initTomSelect();
    initConfirmDelete();
}

document.addEventListener('locale:changed', () => {
    // Flatpickr/TomSelect placeholders set via data-i18n-attr will auto-update via i18n.
    initFlatpickr();
    initTomSelect();
});

export default initAdminFormHelpers;
