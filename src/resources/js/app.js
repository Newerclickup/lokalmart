document.addEventListener('DOMContentLoaded', () => {
    initAdminSidebar();
    initCustomerMenu();

    // Auto-dismiss flash banner secara opsional lewat tombol tutup
    document.querySelectorAll('[data-dismiss-alert]').forEach((btn) => {
        btn.addEventListener('click', () => {
            btn.closest('[data-alert-box]')?.remove();
        });
    });

    // Fitur interaksi tambahan LokalMart
    initImageUploadPreview();
    initAutoDismissAlerts();
    initPreventDoubleSubmit();
    initBackToTopButton();
    initStockLimitGuard();
    initConfirmModals();
});

/**
 * Navigasi 1: Sidebar admin mobile (buka/tutup + backdrop + Esc + inert).
 */
function initAdminSidebar() {
    const toggle = document.getElementById('admin-sidebar-toggle');
    const sidebar = document.getElementById('admin-sidebar');
    const backdrop = document.getElementById('admin-sidebar-backdrop');

    if (!toggle || !sidebar || !backdrop) return;

    const setOpen = (open) => {
        sidebar.classList.toggle('-translate-x-full', !open);
        backdrop.classList.toggle('hidden', !open);
        toggle.setAttribute('aria-expanded', String(open));

        if (window.innerWidth < 1024) {
            sidebar.toggleAttribute('inert', !open);
            document.body.classList.toggle('overflow-hidden', open);
        } else {
            sidebar.removeAttribute('inert');
            document.body.classList.remove('overflow-hidden');
        }
    };

    toggle.addEventListener('click', () => {
        const isOpen = !sidebar.classList.contains('-translate-x-full');
        setOpen(!isOpen);
    });

    backdrop.addEventListener('click', () => setOpen(false));

    sidebar.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => {
            if (window.innerWidth < 1024) setOpen(false);
        });
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') setOpen(false);
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth >= 1024) {
            sidebar.removeAttribute('inert');
            document.body.classList.remove('overflow-hidden');
            backdrop.classList.add('hidden');
            toggle.setAttribute('aria-expanded', 'false');
        } else {
            setOpen(false);
        }
    });

    if (window.innerWidth < 1024) setOpen(false);
}

/**
 * Navigasi 2: Menu hamburger navbar pelanggan (mobile/tablet).
 */
function initCustomerMenu() {
    const toggle = document.getElementById('customer-menu-toggle');
    const menu = document.getElementById('customer-mobile-menu');

    if (!toggle || !menu) return;

    const setOpen = (open) => {
        menu.classList.toggle('hidden', !open);
        toggle.setAttribute('aria-expanded', String(open));
        toggle.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
    };

    toggle.addEventListener('click', () => {
        setOpen(menu.classList.contains('hidden'));
    });

    document.addEventListener('click', (event) => {
        if (menu.classList.contains('hidden')) return;
        if (!menu.contains(event.target) && !toggle.contains(event.target)) setOpen(false);
    });

    menu.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => setOpen(false));
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') setOpen(false);
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth >= 1024) setOpen(false);
    });
}

/**
 * 6. Modal Konfirmasi Berbasis <dialog> Native
 * Trigger: elemen dengan atribut data-confirm-open="id-dialog".
 * Tutup: data-confirm-close di dalam dialog, tombol Esc, atau klik backdrop.
 */
function initConfirmModals() {
    document.querySelectorAll('[data-confirm-open]').forEach((trigger) => {
        trigger.addEventListener('click', (event) => {
            const id = trigger.getAttribute('data-confirm-open');
            const dialog = id ? document.getElementById(id) : null;

            if (!dialog || typeof dialog.showModal !== 'function') return;

            event.preventDefault();
            dialog.showModal();
        });
    });

    document.querySelectorAll('dialog[data-confirm-modal]').forEach((dialog) => {
        dialog.querySelectorAll('[data-confirm-close]').forEach((btn) => {
            btn.addEventListener('click', () => dialog.close());
        });

        dialog.addEventListener('click', (event) => {
            if (event.target === dialog) dialog.close();
        });
    });
}

/**
 * 1. Live Preview Gambar Produk & Validasi Cepat Ukuran File (Maks 2MB)
 */
function initImageUploadPreview() {
    const fileInputs = document.querySelectorAll('input[type="file"]');

    fileInputs.forEach((input) => {
        input.addEventListener('change', (event) => {
            const file = event.target.files?.[0];
            const existingBox = input.parentElement?.querySelector('.lm-image-preview-box');
            if (existingBox) existingBox.remove();

            if (!file) return;

            const maxSizeBytes = 2 * 1024 * 1024; // 2MB sesuai aturan backend
            const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];

            const previewBox = document.createElement('div');
            previewBox.className = 'lm-image-preview-box';

            if (!allowedTypes.includes(file.type)) {
                previewBox.innerHTML = `<span style="color:#dc2626;font-size:0.875rem;font-weight:500;">Format tidak didukung. Pilih gambar JPG, PNG, atau WebP.</span>`;
                input.insertAdjacentElement('afterend', previewBox);
                input.value = '';
                return;
            }

            if (file.size > maxSizeBytes) {
                previewBox.innerHTML = `<span style="color:#dc2626;font-size:0.875rem;font-weight:500;">Ukuran file ${(file.size / 1024 / 1024).toFixed(2)} MB melebihi batas maksimal 2 MB.</span>`;
                input.insertAdjacentElement('afterend', previewBox);
                input.value = '';
                return;
            }

            const reader = new FileReader();
            reader.onload = (e) => {
                const sizeKB = Math.round(file.size / 1024);
                previewBox.innerHTML = `
                    <img src="${e.target.result}" alt="Preview Produk" />
                    <div style="font-size:0.8125rem;color:#334155;">
                        <div style="font-weight:600;">${escapeHtml(file.name)}</div>
                        <div style="color:#64748b;">${sizeKB} KB • Siap diunggah</div>
                    </div>
                `;
                input.insertAdjacentElement('afterend', previewBox);
            };
            reader.readAsDataURL(file);
        });
    });
}

/**
 * 2. Auto-Tutup Notifikasi Flash Setelah 5 Detik
 */
function initAutoDismissAlerts() {
    const alerts = document.querySelectorAll('[data-alert-box], [role="alert"], .alert-success, .alert-error');

    alerts.forEach((alertEl) => {
        alertEl.classList.add('lm-alert-animate');
        setTimeout(() => {
            if (!document.body.contains(alertEl)) return;
            alertEl.classList.add('lm-alert-hide');
            setTimeout(() => alertEl.remove(), 350);
        }, 5000);
    });
}

/**
 * 3. Cegah Double-Submit pada Form Checkout, Pembayaran & Simpan Data
 */
function initPreventDoubleSubmit() {
    const forms = document.querySelectorAll('form[method="POST"], form[method="post"]');

    forms.forEach((form) => {
        form.addEventListener('submit', () => {
            const submitBtn = form.querySelector('button[type="submit"]:not([data-allow-multi])');
            if (!submitBtn || submitBtn.disabled) return;

            submitBtn.dataset.originalText = submitBtn.textContent.trim();
            submitBtn.disabled = true;
            submitBtn.style.opacity = '0.7';
            submitBtn.style.cursor = 'not-allowed';
            submitBtn.textContent = 'Memproses...';
        });
    });
}

/**
 * 4. Validasi Instan Input Jumlah Barang Agar Tidak Melebihi Atribut Max Stok
 */
function initStockLimitGuard() {
    const qtyInputs = document.querySelectorAll('input[type="number"][name="quantity"]');

    qtyInputs.forEach((input) => {
        input.addEventListener('change', () => {
            const min = parseInt(input.min || '1', 10);
            const max = parseInt(input.max || '0', 10);
            let value = parseInt(input.value || '1', 10);

            if (Number.isNaN(value) || value < min) value = min;
            if (max > 0 && value > max) value = max;

            input.value = String(value);
        });
    });
}

/**
 * 5. Tombol Kembali ke Atas (Back to Top)
 */
function initBackToTopButton() {
    const btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'lm-back-to-top';
    btn.setAttribute('aria-label', 'Kembali ke atas');
    btn.innerHTML = '&#8593;';

    btn.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    document.body.appendChild(btn);

    window.addEventListener('scroll', () => {
        btn.classList.toggle('is-visible', window.scrollY > 320);
    }, { passive: true });
}

function escapeHtml(str) {
    return str.replace(/[&<>"']/g, (char) => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;',
    }[char]));
}