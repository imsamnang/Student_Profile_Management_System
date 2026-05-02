import $ from 'jquery';
import 'datatables.net-bs5';
import 'datatables.net-buttons-bs5';
import 'datatables.net-responsive-bs5';

window.$ = window.jQuery = $;

/**
 * Initialise a server-side Yajra DataTable on the page.
 *
 * Usage in Blade:
 *   <table class="table table-striped table-hover spms-datatable"
 *          data-source="{{ route('admin.students.datatable') }}"
 *          data-columns='[{"data":"id","title":"#"}, ...]'>
 */
export function initDataTables() {
    const tables = document.querySelectorAll('table.spms-datatable');
    tables.forEach((tbl) => {
        if ($.fn.DataTable.isDataTable(tbl)) {
            return;
        }

        const source = tbl.dataset.source;
        const columns = JSON.parse(tbl.dataset.columns || '[]');
        const order = JSON.parse(tbl.dataset.order || '[[0, "desc"]]');
        const rowId = tbl.dataset.rowId || 'id';

        $(tbl).DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
            ordering: true,
            lengthMenu: [
                [10, 25, 50, 100],
                [10, 25, 50, 100],
            ],
            pageLength: 25,
            order,
            rowId,
            ajax: {
                url: source,
                type: 'GET',
                data: (d) => {
                    // Allow blade pages to inject extra filter params.
                    const filters = window.spmsDataTableFilters || (() => ({}));
                    return Object.assign(d, filters());
                },
            },
            columns,
            language: dtLanguage(document.documentElement.lang || 'en'),
            // Use Bootstrap 5 pagination
            dom:
                "<'row mb-2'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'f>>" +
                "<'row dt-row'<'col-sm-12'tr>>" +
                "<'row mt-2'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7 d-flex justify-content-md-end'p>>",
            drawCallback() {
                // Re-apply tooltips & locale.
            },
        });
    });
}

function dtLanguage(locale) {
    if (locale === 'kh') {
        return {
            search: 'ស្វែងរក:',
            lengthMenu: 'បង្ហាញ _MENU_ ជួរ',
            zeroRecords: 'រកមិនឃើញទិន្នន័យ',
            info: 'បង្ហាញ _START_ ដល់ _END_ នៃ _TOTAL_ ជួរ',
            infoEmpty: 'បង្ហាញ 0 ជួរ',
            infoFiltered: '(ច្រោះចេញពី _MAX_ ជួរ)',
            paginate: {
                previous: 'មុន',
                next: 'បន្ទាប់',
                first: 'ដំបូង',
                last: 'ចុងក្រោយ',
            },
            processing: 'កំពុងផ្ទុក...',
        };
    }

    return {
        // Use defaults
    };
}

// Reload all DataTables on locale change (so column titles can be re-rendered server-side if needed).
document.addEventListener('locale:changed', () => {
    $('table.dataTable').each(function () {
        const dt = $(this).DataTable();
        const lang = dtLanguage(document.documentElement.lang || 'en');
        // DataTables doesn't support runtime language change without destroy.
        // We instead just reload data; the page can opt to refresh column titles via i18n.
        dt.ajax.reload(null, false);
    });
});

export default initDataTables;
