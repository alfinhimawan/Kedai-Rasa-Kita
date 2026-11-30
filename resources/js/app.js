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

    // Search Bar Cepat Global (⌘K) di Navbar
    const wadahCari = document.getElementById('wadah-cari-navbar');
    const inputCariNavbar = document.getElementById('input-cari-navbar');
    const panelHasilCari = document.getElementById('panel-hasil-cari-navbar');
    const isiHasilCari = document.getElementById('isi-hasil-cari-navbar');

    if (wadahCari && inputCariNavbar && panelHasilCari && isiHasilCari) {
        const indeks = JSON.parse(wadahCari.dataset.indeksCari || '[]');

        const renderHasilCari = (kataKunci) => {
            const q = kataKunci.trim().toLowerCase();
            const cocok = q === ''
                ? indeks.slice(0, 8)
                : indeks.filter((item) =>
                    item.judul.toLowerCase().includes(q) ||
                    item.keterangan.toLowerCase().includes(q) ||
                    item.kategori.toLowerCase().includes(q)
                ).slice(0, 10);

            if (cocok.length === 0) {
                isiHasilCari.innerHTML = `
                    <div class="p-5 text-center text-teks-redup text-[12px]">
                        Tidak ditemukan hasil untuk "<strong class="text-teks">${kataKunci}</strong>"
                    </div>
                `;
                return;
            }

            isiHasilCari.innerHTML = cocok.map((item) => `
                <a
                    href="${item.url}"
                    class="flex items-center justify-between gap-3 px-4 py-2.5 hover:bg-latar/70 transition"
                >
                    <div class="min-w-0">
                        <div class="font-semibold text-teks truncate">${item.judul}</div>
                        <div class="text-[11px] text-teks-redup truncate">${item.keterangan}</div>
                    </div>
                    <span class="px-2 py-0.5 rounded-md bg-latar border border-garis/80 text-[10.5px] font-medium text-teks-redup shrink-0">
                        ${item.kategori}
                    </span>
                </a>
            `).join('');
        };

        inputCariNavbar.addEventListener('focus', () => {
            renderHasilCari(inputCariNavbar.value);
            panelHasilCari.classList.remove('hidden');
        });

        inputCariNavbar.addEventListener('input', () => {
            renderHasilCari(inputCariNavbar.value);
            panelHasilCari.classList.remove('hidden');
        });

        inputCariNavbar.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                panelHasilCari.classList.add('hidden');
                inputCariNavbar.blur();
            } else if (e.key === 'Enter') {
                const tautanPertama = isiHasilCari.querySelector('a');
                if (tautanPertama) {
                    e.preventDefault();
                    window.location.href = tautanPertama.href;
                }
            }
        });

        document.addEventListener('keydown', (e) => {
            if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'k') {
                e.preventDefault();
                inputCariNavbar.focus();
                inputCariNavbar.select();
            }
        });

        document.addEventListener('click', (e) => {
            if (!wadahCari.contains(e.target)) {
                panelHasilCari.classList.add('hidden');
            }
        });
    }
});
