import './bootstrap';
import './echo';
import DataTable from 'datatables.net';
import Swal from 'sweetalert2';
import './chat';

window.Swal = Swal;

const Toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 3200,
    timerProgressBar: true,
    heightAuto: false,
    didOpen: (element) => {
        element.addEventListener('mouseenter', Swal.stopTimer);
        element.addEventListener('mouseleave', Swal.resumeTimer);
    },
});

window.showToast = (message, icon = 'success') => {
    if (!message) {
        return;
    }

    return Toast.fire({
        icon,
        titleText: message,
        timer: icon === 'error' ? 5200 : 3200,
    });
};

window.confirmAction = async ({
    title = 'Konfirmasi tindakan',
    text = '',
    icon = 'warning',
    confirmButtonText = 'Ya, lanjutkan',
    cancelButtonText = 'Batal',
} = {}) => {
    const result = await Swal.fire({
        title,
        text,
        icon,
        showCancelButton: true,
        confirmButtonText,
        cancelButtonText,
        confirmButtonColor: '#111827',
        cancelButtonColor: '#6b7280',
        reverseButtons: true,
        focusCancel: true,
        heightAuto: false,
    });

    return result.isConfirmed;
};

const showFlashMessages = () => {
    const flash = document.getElementById('flash-data');

    if (!flash || flash.dataset.shown === 'true') {
        return;
    }

    flash.dataset.shown = 'true';

    const statusMessages = {
        'verification-link-sent': 'Tautan verifikasi baru telah dikirim ke email Anda.',
    };

    const status = flash.dataset.status;
    const error = flash.dataset.error;
    const validation = flash.dataset.validation;

    if (status) {
        window.showToast(statusMessages[status] ?? status, 'success');
    }

    if (error) {
        window.showToast(error, 'error');
    }

    if (validation && !error) {
        window.showToast(validation, 'warning');
    }
};

const onReady = (callback) => {
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', callback, { once: true });
    } else {
        callback();
    }
};

onReady(showFlashMessages);

document.addEventListener('livewire:navigated', showFlashMessages);

document.addEventListener('livewire:init', () => {
    window.Livewire.on('saved', () => {
        window.showToast('Perubahan berhasil disimpan.', 'success');
    });

    window.Livewire.on('loggedOut', () => {
        window.showToast('Sesi browser lain berhasil dikeluarkan.', 'success');
    });

    window.Livewire.on('created', () => {
        window.showToast('Data berhasil dibuat.', 'success');
    });

    window.Livewire.on('notify', (payload) => {
        const data = payload?.detail ?? payload ?? {};

        window.showToast(data.message, data.type ?? 'success');
    });
});

document.addEventListener('submit', async (event) => {
    const form = event.target;

    if (!(form instanceof HTMLFormElement) || !form.dataset.confirm || form.dataset.confirmed === 'true') {
        return;
    }

    event.preventDefault();

    const confirmed = await window.confirmAction({
        title: form.dataset.confirmTitle || 'Konfirmasi tindakan',
        text: form.dataset.confirm,
    });

    if (confirmed) {
        form.dataset.confirmed = 'true';
        form.submit();
    }
});

const employeeTableLanguage = {
    search: 'Cari:',
    searchPlaceholder: 'Cari nama, NIK, atau alamat',
    thousands: '.',
    decimal: ',',
    lengthMenu: 'Tampilkan _MENU_ data',
    info: 'Menampilkan _START_–_END_ dari _TOTAL_ karyawan',
    infoEmpty: 'Tidak ada karyawan',
    infoFiltered: '(difilter dari _MAX_ total karyawan)',
    zeroRecords: 'Karyawan tidak ditemukan.',
    emptyTable: 'Belum ada data karyawan.',
    loadingRecords: 'Memuat data...',
    processing: 'Memuat data...',
    paginate: {
        first: 'Pertama',
        last: 'Terakhir',
        next: 'Berikutnya',
        previous: 'Sebelumnya',
    },
    aria: {
        sortAscending: ': aktifkan untuk mengurutkan naik',
        sortDescending: ': aktifkan untuk mengurutkan turun',
        paginate: {
            first: 'Halaman pertama',
            previous: 'Halaman sebelumnya',
            next: 'Halaman berikutnya',
            last: 'Halaman terakhir',
            number: 'Halaman ',
        },
    },
};

document.addEventListener('alpine:init', () => {
    window.Alpine.data('employeesTable', (config = {}) => ({
        table: null,

        init() {
            this.table = new DataTable(this.$refs.table, {
                processing: true,
                serverSide: true,
                autoWidth: false,
                pageLength: 20,
                lengthMenu: [10, 20, 50, 100],
                order: [],
                searchDelay: 400,
                ajax: {
                    url: config.dataUrl,
                    type: 'GET',
                    error: () => window.showToast('Gagal memuat data karyawan.', 'error'),
                },
                columns: [
                    {
                        data: 'name',
                        render: (data, type) => {
                            if (type !== 'display') {
                                return data;
                            }

                            const name = DataTable.util.escapeHtml(data ?? '');
                            const initial = DataTable.util.escapeHtml(
                                (data ?? '').trim().charAt(0).toUpperCase(),
                            );

                            return `<div class="flex items-center gap-3">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-gray-100 text-xs font-semibold text-gray-600">${initial}</span>
                                <span class="font-medium text-gray-900">${name}</span>
                            </div>`;
                        },
                    },
                    {
                        data: 'nik',
                        render: DataTable.render.text(),
                    },
                    {
                        data: 'address',
                        render: DataTable.render.text(),
                        className: 'max-w-md',
                    },
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        className: 'text-right',
                        render: (data, type, row) => {
                            if (type !== 'display') {
                                return '';
                            }

                            const actions = [];

                            if (config.canUpdate && row.edit_url) {
                                actions.push(`<a href="${DataTable.util.escapeHtml(row.edit_url)}"
                                    wire:navigate
                                    class="font-medium text-gray-700 underline-offset-4 transition hover:text-gray-900 hover:underline">Edit</a>`);
                            }

                            if (config.canDelete) {
                                actions.push(`<button type="button"
                                    data-employee-delete="${Number(row.id)}"
                                    class="font-medium text-red-600 underline-offset-4 transition hover:text-red-700 hover:underline">Hapus</button>`);
                            }

                            return actions.length
                                ? `<div class="flex items-center justify-end gap-4">${actions.join('')}</div>`
                                : '<span class="text-gray-300">&mdash;</span>';
                        },
                    },
                ],
                layout: {
                    topStart: 'pageLength',
                    topEnd: 'search',
                    bottomStart: 'info',
                    bottomEnd: 'paging',
                },
                language: employeeTableLanguage,
            });

            this.onEmployeeTableClick = (event) => this.handleEmployeeTableClick(event);
            this.$el.addEventListener('click', this.onEmployeeTableClick);
        },

        destroy() {
            this.$el.removeEventListener('click', this.onEmployeeTableClick);

            if (this.table) {
                this.table.destroy();
                this.table = null;
            }
        },

        async handleEmployeeTableClick(event) {
            const button = event.target.closest('[data-employee-delete]');

            if (!button || !this.table) {
                return;
            }

            const row = this.table.row(button.closest('tr')).data();

            if (!row) {
                return;
            }

            const confirmed = await window.confirmAction({
                title: 'Hapus karyawan?',
                text: `Karyawan ${row.name} akan dihapus permanen.`,
                confirmButtonText: 'Ya, hapus',
            });

            if (!confirmed) {
                return;
            }

            button.disabled = true;

            try {
                const { data } = await window.axios.delete(
                    config.deleteUrl.replace('__ID__', row.id),
                    { headers: { Accept: 'application/json' } },
                );

                window.showToast(data.message ?? 'Karyawan berhasil dihapus.', 'success');

                const info = this.table.page.info();
                const rowCount = this.table.rows({ page: 'current' }).count();

                if (rowCount <= 1 && info.page > 0) {
                    this.table.page(info.page - 1).draw('page');
                } else {
                    this.table.ajax.reload(null, false);
                }
            } catch (error) {
                const message = error.response?.data?.message ?? 'Gagal menghapus karyawan.';
                window.showToast(message, 'error');
            } finally {
                button.disabled = false;
            }
        },
    }));
});
