import './bootstrap';
import Swal from 'sweetalert2';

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

const onReady = (callback) => {
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', callback, { once: true });
    } else {
        callback();
    }
};

onReady(() => {
    const flash = document.getElementById('flash-data');

    if (!flash) {
        return;
    }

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
});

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
});

document.addEventListener('submit', async (event) => {
    const form = event.target;

    if (!(form instanceof HTMLFormElement) || !form.dataset.confirm || form.dataset.confirmed === 'true') {
        return;
    }

    event.preventDefault();

    const result = await Swal.fire({
        title: form.dataset.confirmTitle || 'Konfirmasi tindakan',
        text: form.dataset.confirm,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, lanjutkan',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#111827',
        cancelButtonColor: '#6b7280',
        reverseButtons: true,
        focusCancel: true,
        heightAuto: false,
    });

    if (result.isConfirmed) {
        form.dataset.confirmed = 'true';
        form.submit();
    }
});
