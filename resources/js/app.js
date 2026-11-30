import { createIcons, icons } from 'lucide';
import './transaksi-baru';

window.refreshLucideIcons = () => {
    createIcons({ icons });
};

document.addEventListener('DOMContentLoaded', () => {
    window.refreshLucideIcons();

    // Toggle collapse sidebar
    const sidebar = document.getElementById('sidebar-utama');
    const btnToggle = document.getElementById('btn-toggle-sidebar');
    const ikonKiri = document.getElementById('ikon-collapse-kiri');
    const ikonKanan = document.getElementById('ikon-collapse-kanan');

    if (sidebar && btnToggle) {
        const aturStatusSidebar = (collapsed) => {
            sidebar.dataset.collapsed = collapsed ? 'true' : 'false';
            if (ikonKiri && ikonKanan) {
                ikonKiri.classList.toggle('hidden', collapsed);
                ikonKanan.classList.toggle('hidden', !collapsed);
            }
        };

        const tersimpan = localStorage.getItem('krk_sidebar_collapsed') === 'true';
        aturStatusSidebar(tersimpan);

        btnToggle.addEventListener('click', () => {
            const baru = sidebar.dataset.collapsed !== 'true';
            aturStatusSidebar(baru);
            localStorage.setItem('krk_sidebar_collapsed', baru ? 'true' : 'false');
        });
    }

    // Dropdown Notifikasi Operasional di Navbar
    const btnNotif = document.getElementById('btn-notifikasi-navbar');
    const panelNotif = document.getElementById('panel-notifikasi-navbar');

    if (btnNotif && panelNotif) {
        btnNotif.addEventListener('click', (e) => {
            e.stopPropagation();
            panelNotif.classList.toggle('hidden');
        });

        document.addEventListener('click', (e) => {
            if (!panelNotif.contains(e.target) && e.target !== btnNotif) {
                panelNotif.classList.add('hidden');
            }
        });
    }
});
