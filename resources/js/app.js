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
