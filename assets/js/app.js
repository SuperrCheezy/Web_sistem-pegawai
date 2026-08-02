/**
 * ============================================================
 * FILE: assets/js/app.js
 * DESKRIPSI: JavaScript utama untuk Sistem Manajemen Pegawai
 * 
 * Fitur:
 * - Konfirmasi hapus (SweetAlert2)
 * - Validasi form client-side
 * - Notifikasi toast
 * - Interaktivitas UI
 * 
 * Dependencies: Bootstrap 5, SweetAlert2, Chart.js
 * 
 * @version   1.0.0
 * ============================================================ */

// ===== 1. KONFIGURASI GLOBAL =====
const AppConfig = {
    colors: {
        primary: '#4361ee',
        success: '#06d6a0',
        warning: '#ffd166',
        danger: '#ef476f'
    },
    messages: {
        deleteSuccess: 'Data berhasil dihapus!',
        saveSuccess: 'Data berhasil disimpan!',
        updateSuccess: 'Data berhasil diperbarui!',
        validationError: 'Mohon lengkapi field yang wajib diisi!'
    }
};

// ===== 2. SWEETALERT2 HELPERS =====

/**
 * Konfirmasi hapus data dengan SweetAlert2
 * @param {string} nama - Nama pegawai yang akan dihapus
 * @param {Function} onConfirm - Callback jika dikonfirmasi
 */
function confirmDelete(nama, onConfirm) {
    Swal.fire({
        title: 'Konfirmasi Hapus Data',
        html: `Anda akan menghapus data:<br><strong>${nama}</strong><br><br><small style="color:#666">Data yang sudah dihapus tidak dapat dikembalikan!</small>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: AppConfig.colors.danger,
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="bi bi-trash me-1"></i>Ya, Hapus!',
        cancelButtonText: '<i class="bi bi-x-lg me-1"></i>Batal',
        reverseButtons: true,
        showClass: { popup: 'animate__animated animate__fadeInDown' },
        hideClass: { popup: 'animate__animated animate__fadeOutUp' }
    }).then((result) => {
        if (result.isConfirmed && typeof onConfirm === 'function') {
            onConfirm();
        }
    });
}

/**
 * Toast notifikasi sukses
 */
function showToast(message, icon = 'success') {
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer);
            toast.addEventListener('mouseleave', Swal.resumeTimer);
        }
    });

    Toast.fire({ icon, title: message });
}

// ===== 3. FORM VALIDATION =====
const Validator = {

    /** Validasi field required */
    validateRequired(el) {
        const valid = el.value.trim() !== '';
        this.toggleError(el, valid, 'Field ini wajib diisi');
        return valid;
    },

    /** Validasi email format */
    validateEmail(el) {
        const val = el.value.trim();
        const valid = val === '' || /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val);
        this.toggleError(el, valid, 'Format email tidak valid');
        return valid;
    },

    /** Toggle error state */
    toggleError(el, isValid, msg) {
        // Remove existing error
        const existing = el.parentElement.querySelector('.error-msg');
        if (existing) existing.remove();

        if (!isValid) {
            el.classList.add('is-invalid');
            el.classList.remove('is-valid');
            
            const err = document.createElement('div');
            err.className = 'error-msg';
            err.style.cssText = 'color:#ef476f;font-size:0.82rem;margin-top:4px;';
            err.textContent = msg;
            el.parentElement.appendChild(err);
        } else {
            el.classList.remove('is-invalid');
            el.classList.add('is-valid');
        }
    },

    /** Validasi seluruh form */
    validateForm(form) {
        let valid = true;
        form.querySelectorAll('[required]').forEach(field => {
            if (field.type === 'hidden' || !field.offsetParent) return;
            
            let fValid = false;
            switch(field.type) {
                case 'email': fValid = this.validateRequired(field) && this.validateEmail(field); break;
                default: fValid = this.validateRequired(field);
            }
            if (!fValid) valid = false;
        });
        return valid;
    },

    /** Reset form validation */
    resetForm(form) {
        form.reset();
        form.querySelectorAll('.is-invalid, .is-valid').forEach(el => {
            el.classList.remove('is-invalid', 'is-valid');
        });
        form.querySelectorAll('.error-msg').forEach(el => el.remove());
    }
};

// ===== 4. TABLE INTERACTIONS =====

/** Inisialisasi tombol hapus di tabel */
function initDeleteButtons() {
    document.querySelectorAll('.btn-delete').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const id = this.dataset.id;
            const nama = this.dataset.nama;
            
            confirmDelete(nama, () => {
                window.location.href = `?page=pegawai&action=delete&id=${id}`;
            });
        });
    });
}

/** Filter tabel berdasarkan keyword */
function filterTable(keyword) {
    const tbody = document.getElementById('tableBody');
    if (!tbody) return;

    const rows = tbody.getElementsByTagName('tr');
    const term = keyword.toLowerCase();

    Array.from(rows).forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(term) ? '' : 'none';
    });
}

// ===== 5. UTILITY FUNCTIONS =====

/** Debounce function */
function debounce(func, wait) {
    let timeout;
    return function(...args) {
        clearTimeout(timeout);
        timeout = setTimeout(() => func.apply(this, args), wait);
    };
}

/** Hitung usia dari tanggal lahir */
function calculateAge(birthDate) {
    if (!birthDate) return 0;
    const today = new Date();
    const birth = new Date(birthDate);
    let age = today.getFullYear() - birth.getFullYear();
    const m = today.getMonth() - birth.getMonth();
    if (m < 0 || (m === 0 && today.getDate() < birth.getDate())) age--;
    return age;
}

/** Format tanggal Indonesia */
function formatDate(dateStr) {
    if (!dateStr) return '-';
    const months = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    const d = new Date(dateStr);
    return `${d.getDate()} ${months[d.getMonth()]} ${d.getFullYear()}`;
}

// ===== 6. INITIALIZATION =====
document.addEventListener('DOMContentLoaded', function() {
    console.log('✅ Sistem Pegawai Initialized');
    
    // Init tombol hapus
    initDeleteButtons();

    // Form validation
    const forms = document.querySelectorAll('[data-validate]');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!Validator.validateForm(this)) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'Validasi Gagal',
                    text: AppConfig.messages.validationError,
                    confirmButtonColor: AppConfig.colors.primary
                });
                
                // Scroll ke field error pertama
                const firstErr = this.querySelector('.is-invalid');
                if (firstErr) {
                    firstErr.focus();
                    firstErr.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
        });
    });

    // Real-time validation on blur
    document.querySelectorAll('form [required]').forEach(input => {
        input.addEventListener('blur', function() {
            if (this.type === 'email') Validator.validateEmail(this);
            else Validator.validateRequired(this);
        });

        // Clear error saat typing
        input.addEventListener('input', function() {
            if (this.classList.contains('is-invalid')) {
                this.classList.remove('is-invalid');
                const err = this.parentElement.querySelector('.error-msg');
                if (err) err.remove();
            }
        });
    });

    // Search functionality
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('input', debounce(function() {
            filterTable(this.value.trim());
        }, 300));
    }

    // Check URL params for alerts
    const params = new URLSearchParams(window.location.search);
    if (params.get('success')) {
        const msgs = {
            'create': AppConfig.messages.saveSuccess,
            'update': AppConfig.messages.updateSuccess,
            'delete': AppConfig.messages.deleteSuccess
        };
        showToast(msgs[params.get('success')] || 'Operasi berhasil!');
        history.replaceState({}, '', window.location.pathname + '?page=' + getCurrentPage());
    }
});

function getCurrentPage() {
    return new URLSearchParams(window.location.search).get('page') || 'dashboard';
}
