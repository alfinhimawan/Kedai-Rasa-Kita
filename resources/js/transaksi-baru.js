function formatRupiah(angka) {
    const bulat = Math.round(Number(angka) || 0);
    return 'Rp' + bulat.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

function inisialisasiTransaksiBaru() {
    const form = document.getElementById('form-transaksi-baru');
    if (!form) return;

    const katalogData = JSON.parse(form.dataset.katalog || '{}');
    const keranjangAwal = JSON.parse(form.dataset.keranjangAwal || '[]');

    // State keranjang: Map<number, number> (id_produk -> jumlah)
    const keranjang = new Map();
    keranjangAwal.forEach((item) => {
        const id = Number(item.id_produk);
        const jml = Number(item.jumlah);
        if (id > 0 && jml >= 1 && katalogData[id]) {
            keranjang.set(id, (keranjang.get(id) || 0) + jml);
        }
    });

    const inputLayanan = document.getElementById('input-jenis-layanan');
    const inputMetode = document.getElementById('input-metode-bayar');
    const daftarKeranjangEl = document.getElementById('daftar-keranjang');
    const hiddenInputsEl = document.getElementById('input-keranjang-hidden');
    const totalEl = document.getElementById('total-pesanan');
    const catatanEl = document.getElementById('catatan-pesanan');
    const inputCariEl = document.getElementById('cari-produk');

    // Segmen Jenis Layanan
    const tombolLayanan = document.querySelectorAll('[data-layanan]');
    function renderLayanan() {
        const nilai = inputLayanan.value;
        tombolLayanan.forEach((btn) => {
            const aktif = btn.dataset.layanan === nilai;
            btn.className = aktif
                ? 'inline-flex items-center gap-1.5 px-4 py-1.5 rounded-lg text-[13px] font-semibold bg-white text-teks shadow-xs transition cursor-pointer'
                : 'inline-flex items-center gap-1.5 px-4 py-1.5 rounded-lg text-[13px] font-medium text-teks-redup hover:text-teks transition cursor-pointer';
        });
    }
    tombolLayanan.forEach((btn) => {
        btn.addEventListener('click', () => {
            // Toggle bila diklik ulang pada opsi yang sudah aktif (memudahkan pengujian validasi kosong UJ-07)
            inputLayanan.value = inputLayanan.value === btn.dataset.layanan ? '' : btn.dataset.layanan;
            renderLayanan();
        });
    });

    // Segmen Metode Bayar
    const tombolMetode = document.querySelectorAll('[data-metode]');
    function renderMetode() {
        const nilai = inputMetode.value;
        tombolMetode.forEach((btn) => {
            const aktif = btn.dataset.metode === nilai;
            btn.className = aktif
                ? 'inline-flex items-center gap-1.5 px-4 py-1.5 rounded-lg text-[13px] font-semibold bg-primer text-white shadow-xs transition cursor-pointer'
                : 'inline-flex items-center gap-1.5 px-4 py-1.5 rounded-lg text-[13px] font-medium text-teks-redup hover:text-teks transition cursor-pointer';
        });
    }
    tombolMetode.forEach((btn) => {
        btn.addEventListener('click', () => {
            inputMetode.value = inputMetode.value === btn.dataset.metode ? '' : btn.dataset.metode;
            renderMetode();
        });
    });

    // Render Keranjang
    function renderKeranjang() {
        daftarKeranjangEl.innerHTML = '';
        hiddenInputsEl.innerHTML = '';

        if (keranjang.size === 0) {
            daftarKeranjangEl.innerHTML = `
                <div class="py-8 text-center text-[13px] text-teks-redup">
                    Belum ada produk dipilih.
                </div>
            `;
            totalEl.textContent = 'Rp0';
            return;
        }

        let total = 0;
        let idx = 0;

        keranjang.forEach((jumlah, idProduk) => {
            const produk = katalogData[idProduk];
            if (!produk) return;

            const subtotal = jumlah * Number(produk.harga_jual);
            total += subtotal;

            const baris = document.createElement('div');
            baris.className = 'py-3 border-b border-garis/70 flex items-center justify-between gap-2 text-[13px]';

            const minusNonaktif = jumlah <= 1;

            baris.innerHTML = `
                <div class="font-medium text-teks flex-1 pr-2">${produk.nama_produk}</div>
                <div class="flex items-center bg-latar rounded-lg px-1.5 py-0.5 gap-2 shrink-0">
                    <button
                        type="button"
                        data-aksi="kurang"
                        data-id="${idProduk}"
                        ${minusNonaktif ? 'disabled' : ''}
                        class="w-5 h-5 rounded flex items-center justify-center font-bold ${minusNonaktif ? 'text-teks-redup/40 cursor-not-allowed' : 'text-primer hover:bg-white cursor-pointer'}"
                        aria-label="Kurangi jumlah"
                    >−</button>
                    <span class="w-5 text-center font-semibold text-teks">${jumlah}</span>
                    <button
                        type="button"
                        data-aksi="tambah"
                        data-id="${idProduk}"
                        class="w-5 h-5 rounded flex items-center justify-center font-bold text-primer hover:bg-white cursor-pointer"
                        aria-label="Tambah jumlah"
                    >+</button>
                </div>
                <div class="w-24 text-right font-medium text-teks shrink-0">${formatRupiah(subtotal)}</div>
                <button
                    type="button"
                    data-aksi="hapus"
                    data-id="${idProduk}"
                    class="ml-1 text-teks-redup hover:text-bahaya font-bold text-[15px] leading-none cursor-pointer"
                    aria-label="Hapus item"
                >×</button>
            `;

            daftarKeranjangEl.appendChild(baris);

            // Hidden inputs untuk dikirim ke server (hanya id_produk dan jumlah, tanpa harga/total)
            const inputId = document.createElement('input');
            inputId.type = 'hidden';
            inputId.name = `items[${idx}][id_produk]`;
            inputId.value = String(idProduk);

            const inputJml = document.createElement('input');
            inputJml.type = 'hidden';
            inputJml.name = `items[${idx}][jumlah]`;
            inputJml.value = String(jumlah);

            hiddenInputsEl.appendChild(inputId);
            hiddenInputsEl.appendChild(inputJml);
            idx++;
        });

        totalEl.textContent = formatRupiah(total);
    }

    // Event klik pada kartu produk (+ Tambah)
    document.querySelectorAll('.btn-tambah-produk').forEach((btn) => {
        btn.addEventListener('click', () => {
            const idProduk = Number(btn.dataset.idProduk);
            if (!idProduk || !katalogData[idProduk]) return;

            keranjang.set(idProduk, (keranjang.get(idProduk) || 0) + 1);
            renderKeranjang();
        });
    });

    // Event delegasi untuk tombol -, +, dan x di keranjang
    daftarKeranjangEl.addEventListener('click', (e) => {
        const btn = e.target.closest('button[data-aksi]');
        if (!btn) return;

        const aksi = btn.dataset.aksi;
        const idProduk = Number(btn.dataset.id);
        const jumlahSekarang = keranjang.get(idProduk) || 0;

        if (aksi === 'tambah') {
            keranjang.set(idProduk, jumlahSekarang + 1);
        } else if (aksi === 'kurang' && jumlahSekarang > 1) {
            keranjang.set(idProduk, jumlahSekarang - 1);
        } else if (aksi === 'hapus') {
            keranjang.delete(idProduk);
        }

        renderKeranjang();
    });

    // Tombol Batal: mengosongkan keranjang dan catatan
    const btnBatal = document.getElementById('btn-batal-pesanan');
    if (btnBatal) {
        btnBatal.addEventListener('click', () => {
            keranjang.clear();
            if (catatanEl) catatanEl.value = '';
            renderKeranjang();
        });
    }

    // Filter kategori dan pencarian produk
    let kategoriAktif = 'Semua';
    const chipKategori = document.querySelectorAll('[data-chip-kategori]');
    const kartuProduk = document.querySelectorAll('[data-kartu-produk]');

    function saringProduk() {
        const kataKunci = (inputCariEl?.value || '').trim().toLowerCase();

        kartuProduk.forEach((kartu) => {
            const nama = (kartu.dataset.nama || '').toLowerCase();
            const kode = (kartu.dataset.kode || '').toLowerCase();
            const kategori = kartu.dataset.kategori || '';
            const kategoriLower = kategori.toLowerCase();

            const cocokKategori = kategoriAktif === 'Semua' || kategori === kategoriAktif;
            const cocokCari =
                kataKunci === '' ||
                nama.includes(kataKunci) ||
                kode.includes(kataKunci) ||
                kategoriLower.includes(kataKunci);

            kartu.style.display = cocokKategori && cocokCari ? '' : 'none';
        });
    }

    chipKategori.forEach((chip) => {
        chip.addEventListener('click', () => {
            kategoriAktif = chip.dataset.chipKategori;
            chipKategori.forEach((c) => {
                const aktif = c.dataset.chipKategori === kategoriAktif;
                c.className = aktif
                    ? 'px-3.5 py-1.5 rounded-full text-[12px] font-semibold bg-primer text-white border border-primer transition cursor-pointer'
                    : 'px-3.5 py-1.5 rounded-full text-[12px] font-medium bg-latar/70 text-teks border border-garis hover:bg-latar transition cursor-pointer';
            });
            saringProduk();
        });
    });

    if (inputCariEl) {
        inputCariEl.addEventListener('input', saringProduk);
    }

    renderLayanan();
    renderMetode();
    renderKeranjang();
}

document.addEventListener('DOMContentLoaded', inisialisasiTransaksiBaru);
