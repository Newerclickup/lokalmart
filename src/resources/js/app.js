document.addEventListener('DOMContentLoaded', () => {
    // Toggle sidebar admin pada layar mobile
    const sidebarToggle = document.getElementById('admin-sidebar-toggle');
    const sidebar = document.getElementById('admin-sidebar');
    const backdrop = document.getElementById('admin-sidebar-backdrop');

    if (sidebarToggle && sidebar && backdrop) {
        const toggleSidebar = () => {
            sidebar.classList.toggle('-translate-x-full');
            backdrop.classList.toggle('hidden');
        };
        sidebarToggle.addEventListener('click', toggleSidebar);
        backdrop.addEventListener('click', toggleSidebar);
    }

    // Auto-dismiss flash banner secara opsional lewat tombol tutup
    document.querySelectorAll('[data-dismiss-alert]').forEach((btn) => {
        btn.addEventListener('click', () => {
            btn.closest('[data-alert-box]')?.remove();
        });
    });
});
