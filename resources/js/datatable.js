import $ from 'jquery';
import DataTable from 'datatables.net-dt';
import 'datatables.net-dt/css/dataTables.dataTables.min.css';
import '../css/datatable.css';

window.$ = window.jQuery = $;

/**
 * Inisialisasi DataTables server-side.
 * columns: [{ data, title, orderable?, html? }]  -> kolom html:true dirender sebagai HTML (dari server, sudah di-escape),
 * kolom lain dirender sebagai teks (anti XSS).
 * filterForm: selector form berisi input filter (name=...) yang dikirim ke server.
 */
window.initDataTable = (selector, { url, columns, filterForm = null, order = [[0, 'asc']], pageLength = 10 }) => {
    const cols = columns.map((c) => ({
        data: c.data,
        title: c.title,
        orderable: c.orderable ?? true,
        searchable: c.searchable ?? false,
        className: c.className ?? '',
        defaultContent: '—',
        render: c.html ? undefined : DataTable.render.text(),
    }));

    const table = new DataTable(selector, {
        processing: true,
        serverSide: true,
        responsive: false,
        pageLength,
        order,
        ajax: {
            url,
            data: (d) => {
                if (!filterForm) return;
                const form = document.querySelector(filterForm);
                if (!form) return;
                new FormData(form).forEach((value, key) => {
                    d[key] = value;
                });
            },
        },
        columns: cols,
        language: {
            search: 'Cari:',
            lengthMenu: 'Tampilkan _MENU_ data',
            info: 'Menampilkan _START_–_END_ dari _TOTAL_ data',
            infoEmpty: 'Tidak ada data',
            infoFiltered: '(disaring dari _MAX_ data)',
            zeroRecords: 'Data tidak ditemukan',
            emptyTable: 'Belum ada data',
            processing: 'Memuat…',
            paginate: { first: '«', last: '»', next: '›', previous: '‹' },
        },
        drawCallback: () => window.refreshIcons && window.refreshIcons(),
    });

    if (filterForm) {
        const form = document.querySelector(filterForm);
        form?.addEventListener('change', () => table.ajax.reload());
        form?.addEventListener('submit', (e) => {
            e.preventDefault();
            table.ajax.reload();
        });
    }

    return table;
};
