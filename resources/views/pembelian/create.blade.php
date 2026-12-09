@extends('layouts.app')

@section('judul', 'Ajukan Pembelian Bahan Baku')

@section('konten')
@php
    $petaBahanJson = $daftarBahan->mapWithKeys(fn ($b) => [
        $b->id_bahan => [
            'id_bahan' => $b->id_bahan,
            'kode_bahan' => $b->kode_bahan,
            'nama_bahan' => $b->nama_bahan,
            'satuan' => $b->satuan->value,
            'stok_saat_ini' => (float) $b->stok_saat_ini,
            'stok_teks' => \App\Support\Format::jumlah($b->stok_saat_ini, $b->satuan),
            'menipis' => $b->apakahMenipis(),
            'id_pemasok_utama' => $b->id_pemasok_utama ? (int) $b->id_pemasok_utama : null,
        ],
    ]);

    $dariOld = old('items') !== null;
    $itemsAwal = old('items', $barisAwal);
@endphp

<div class="flex flex-wrap items-center gap-3 mb-5">
    <a href="{{ route('pembelian.index') }}" class="inline-flex items-center gap-1 text-[14px] font-medium text-primer hover:underline">
        <i data-lucide="arrow-left" class="w-4 h-4 shrink-0"></i>
        <span>Daftar Pembelian</span>
    </a>
    <h1 class="text-[24px] font-bold text-teks">Ajukan Pembelian Bahan Baku</h1>
    <span class="px-3 py-1 rounded-full bg-[#E8E8ED] text-teks-redup text-[12px] font-medium">
        {{ $nomorPerkiraan }}
    </span>
</div>

@if ($errors->any())
    <div class="mb-5 rounded-xl bg-bahaya-muda border border-bahaya/25 px-4 py-3 flex items-start gap-2.5 text-bahaya text-[13px]">
        <i data-lucide="alert-circle" class="w-4 h-4 text-bahaya shrink-0 mt-0.5"></i>
        <div class="space-y-1">
            @foreach ($errors->all() as $pesan)
                <div>{{ $pesan }}</div>
            @endforeach
        </div>
    </div>
@endif

<div class="bg-white border border-garis rounded-2xl p-6 max-w-5xl">
    <form
        id="form-ajukan-pembelian"
        method="POST"
        action="{{ route('pembelian.store') }}"
        data-peta-bahan='@json($petaBahanJson)'
        data-riwayat-harga='@json($riwayatHarga)'
        data-items-awal='@json($itemsAwal)'
        data-dari-old="{{ $dariOld ? 'true' : 'false' }}"
    >
        @csrf

        <div class="mb-6 max-w-md">
            <label for="input-pemasok" class="block text-[12px] font-semibold text-teks mb-1.5">
                Pemasok
            </label>
            <select
                id="input-pemasok"
                name="id_pemasok"
                required
                class="w-full h-10 px-3 rounded-xl border border-garis bg-white text-[13px] text-teks focus:outline-none focus:ring-2 focus:ring-primer/25 focus:border-primer"
            >
                <option value="">Pilih pemasok...</option>
                @foreach ($daftarPemasok as $p)
                    <option
                        value="{{ $p->id_pemasok }}"
                        @selected((int) old('id_pemasok', $idPemasokAwal) === (int) $p->id_pemasok)
                    >
                        {{ $p->nama_pemasok }} ({{ $p->kontak }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <div class="text-[14px] font-semibold text-teks mb-2">Rincian Bahan yang Diajukan</div>

            <div class="mb-3.5 rounded-xl bg-latar/80 border border-garis/80 px-3.5 py-2.5 flex items-start gap-2 text-[12px] text-teks-redup">
                <i data-lucide="info" class="w-4 h-4 text-primer shrink-0 mt-0.5"></i>
                <span>
                    Jumlah dan harga memakai satuan terkecil bahan. Contoh: susu 1 liter Rp18.000 → jumlah 1.000 ml, harga Rp18/ml.
                </span>
            </div>

            <div class="grid grid-cols-12 gap-3 text-[11px] font-semibold text-teks-redup uppercase tracking-wider pb-2 border-b border-garis">
                <div class="col-span-4">BAHAN BAKU</div>
                <div class="col-span-2">JUMLAH</div>
                <div class="col-span-3">HARGA PER SATUAN (RP)</div>
                <div class="col-span-2 text-right">SUBTOTAL</div>
                <div class="col-span-1 text-right">AKSI</div>
            </div>

            <div id="wadah-baris-pembelian" class="divide-y divide-garis/70"></div>
        </div>

        <button
            type="button"
            id="btn-tambah-baris-pembelian"
            class="h-9 px-4 rounded-xl bg-latar hover:bg-garis/70 text-[13px] font-semibold text-teks inline-flex items-center gap-1.5 transition cursor-pointer"
        >
            <i data-lucide="plus" class="w-4 h-4 shrink-0"></i>
            <span>Tambah Baris Bahan</span>
        </button>

        <div class="bg-latar rounded-xl px-5 py-4 mt-6 flex items-center justify-between">
            <span class="text-[14px] font-semibold text-teks">Total Perkiraan Pembelian</span>
            <span id="total-estimasi-pembelian" class="text-[20px] font-bold text-teks">Rp0</span>
        </div>

        <div class="mt-6 flex items-center justify-end gap-3">
            <a
                href="{{ route('pembelian.index') }}"
                class="h-10 px-5 rounded-xl bg-latar hover:bg-garis/80 text-teks font-semibold text-[13px] inline-flex items-center gap-1.5"
            >
                <i data-lucide="x" class="w-4 h-4 shrink-0"></i>
                <span>Batal</span>
            </a>
            <button
                type="submit"
                id="btn-simpan-pengajuan"
                class="h-10 px-6 rounded-xl bg-primer hover:bg-[#0062C4] text-white font-semibold text-[13px] inline-flex items-center gap-1.5 transition cursor-pointer"
            >
                <i data-lucide="send" class="w-4 h-4 shrink-0"></i>
                <span>Ajukan Pembelian</span>
            </button>
        </div>
    </form>
</div>

@push('skrip')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('form-ajukan-pembelian');
    if (!form) return;

    const petaBahan = JSON.parse(form.dataset.petaBahan || '{}');
    const riwayatHarga = JSON.parse(form.dataset.riwayatHarga || '{}');
    const dariOld = form.dataset.dariOld === 'true';
    const daftarBahanArr = Object.values(petaBahan).sort((a, b) => a.kode_bahan.localeCompare(b.kode_bahan));

    let itemsAwal = JSON.parse(form.dataset.itemsAwal || '[]');
    if (!Array.isArray(itemsAwal) || itemsAwal.length === 0) {
        itemsAwal = [{ id_bahan: '', jumlah_diajukan: '', perkiraan_harga: '' }];
    }

    const selectPemasok = document.getElementById('input-pemasok');
    const wadah = document.getElementById('wadah-baris-pembelian');
    const totalEl = document.getElementById('total-estimasi-pembelian');
    const btnTambah = document.getElementById('btn-tambah-baris-pembelian');

    function formatRupiah(angka) {
        const bulat = Math.round(Number(angka) || 0);
        return 'Rp' + bulat.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function formatRupiahSatuan(angka) {
        const nilai = Number(angka) || 0;
        if (Math.floor(nilai) === nilai) {
            return 'Rp' + nilai.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }
        const [bulat, desimal] = nilai.toFixed(2).replace(/0+$/, '').split('.');
        return 'Rp' + bulat.replace(/\B(?=(\d{3})+(?!\d))/g, '.') + (desimal ? ',' + desimal : '');
    }

    function cariRiwayatHarga(idBahan, idPemasok) {
        const daftar = riwayatHarga[String(idBahan)] || [];
        if (!Array.isArray(daftar) || daftar.length === 0) {
            return null;
        }
        const idPemasokNum = Number(idPemasok) || 0;
        if (idPemasokNum > 0) {
            const dariPemasok = daftar.find((item) => Number(item.id_pemasok) === idPemasokNum);
            if (dariPemasok) return dariPemasok;
        }
        return daftar[0];
    }

    function labelOpsiBahan(b) {
        const statusTeks = b.menipis ? 'Menipis' : 'Aman';
        return `${b.kode_bahan} · ${b.nama_bahan} — stok ${b.stok_teks} (${statusTeks})`;
    }

    function susunOpsiBahanHtml(idTerpilih) {
        const idPemasok = Number(selectPemasok?.value) || 0;
        const pilihNum = Number(idTerpilih) || 0;

        const buatOption = (b) => {
            const selected = pilihNum === Number(b.id_bahan) ? 'selected' : '';
            return `<option value="${b.id_bahan}" ${selected}>${labelOpsiBahan(b)}</option>`;
        };

        if (idPemasok <= 0) {
            return `<option value="">Pilih bahan baku...</option>` + daftarBahanArr.map(buatOption).join('');
        }

        const bahanPemasok = daftarBahanArr.filter((b) => Number(b.id_pemasok_utama) === idPemasok);
        const bahanLain = daftarBahanArr.filter((b) => Number(b.id_pemasok_utama) !== idPemasok);

        let html = `<option value="">Pilih bahan baku...</option>`;
        if (bahanPemasok.length > 0) {
            html += `<optgroup label="Bahan dari pemasok ini">${bahanPemasok.map(buatOption).join('')}</optgroup>`;
        }
        if (bahanLain.length > 0) {
            html += `<optgroup label="Bahan lain">${bahanLain.map(buatOption).join('')}</optgroup>`;
        }
        return html;
    }

    function perbaruiBarisBahan(baris, { isiHargaOtomatis = true, hormatiManual = false } = {}) {
        const selectBahan = baris.querySelector('.pilih-bahan');
        const inputHarga = baris.querySelector('.input-harga');
        const badgeSatuanJml = baris.querySelector('.satuan-jumlah');
        const badgeSatuanHarga = baris.querySelector('.satuan-harga');
        const infoRiwayatEl = baris.querySelector('.info-riwayat-harga');

        const idBahan = selectBahan?.value || '';
        const bahan = petaBahan[String(idBahan)] || null;

        if (!bahan) {
            if (badgeSatuanJml) badgeSatuanJml.textContent = '—';
            if (badgeSatuanHarga) badgeSatuanHarga.textContent = '/satuan';
            if (infoRiwayatEl) infoRiwayatEl.textContent = '';
            if (isiHargaOtomatis && (!hormatiManual || inputHarga.dataset.hargaManual !== 'true')) {
                inputHarga.value = '';
            }
            hitungTotal();
            return;
        }

        if (badgeSatuanJml) badgeSatuanJml.textContent = bahan.satuan;
        if (badgeSatuanHarga) badgeSatuanHarga.textContent = '/' + bahan.satuan;

        const riwayat = cariRiwayatHarga(bahan.id_bahan, selectPemasok?.value);

        if (riwayat) {
            if (infoRiwayatEl) {
                infoRiwayatEl.textContent = `Harga terakhir ${formatRupiahSatuan(riwayat.harga)}/${bahan.satuan} · ${riwayat.nomor} · ${riwayat.tanggal}`;
            }
            if (isiHargaOtomatis && (!hormatiManual || inputHarga.dataset.hargaManual !== 'true')) {
                inputHarga.value = riwayat.harga;
                inputHarga.dataset.hargaManual = 'false';
            }
        } else {
            if (infoRiwayatEl) {
                infoRiwayatEl.textContent = 'Belum ada riwayat harga, isi perkiraan.';
            }
            if (isiHargaOtomatis && (!hormatiManual || inputHarga.dataset.hargaManual !== 'true')) {
                inputHarga.value = '';
                inputHarga.dataset.hargaManual = 'false';
            }
        }

        hitungTotal();
    }

    let counter = 0;

    function buatBaris(data = {}, adalahDariOld = false) {
        const idx = counter++;
        const div = document.createElement('div');
        div.className = 'py-3.5 grid grid-cols-12 gap-3 items-start text-[13px] baris-item-pembelian';

        const hargaAwal = data.perkiraan_harga ?? '';
        const sudahManualAwal = adalahDariOld && hargaAwal !== '' && hargaAwal !== null;

        div.innerHTML = `
            <div class="col-span-4">
                <select name="items[${idx}][id_bahan]" required class="pilih-bahan w-full h-10 px-3 rounded-xl border border-garis bg-white text-[13px] text-teks focus:outline-none focus:ring-2 focus:ring-primer/25 focus:border-primer">
                    ${susunOpsiBahanHtml(data.id_bahan)}
                </select>
            </div>
            <div class="col-span-2">
                <div class="relative flex items-center">
                    <input
                        type="number"
                        step="any"
                        min="0.01"
                        name="items[${idx}][jumlah_diajukan]"
                        value="${data.jumlah_diajukan ?? ''}"
                        placeholder="0"
                        required
                        class="input-jumlah w-full h-10 pl-3 pr-12 rounded-xl border border-garis text-[13px] text-teks focus:outline-none focus:ring-2 focus:ring-primer/25 focus:border-primer"
                    >
                    <span class="satuan-jumlah pointer-events-none absolute right-3 text-[11.5px] font-semibold text-teks-redup">—</span>
                </div>
            </div>
            <div class="col-span-3">
                <div class="relative flex items-center">
                    <input
                        type="number"
                        step="any"
                        min="0"
                        name="items[${idx}][perkiraan_harga]"
                        value="${hargaAwal}"
                        placeholder="0"
                        required
                        data-harga-manual="${sudahManualAwal ? 'true' : 'false'}"
                        class="input-harga w-full h-10 pl-3 pr-16 rounded-xl border border-garis text-[13px] text-teks focus:outline-none focus:ring-2 focus:ring-primer/25 focus:border-primer"
                    >
                    <span class="satuan-harga pointer-events-none absolute right-3 text-[11.5px] font-semibold text-teks-redup">/satuan</span>
                </div>
                <p class="info-riwayat-harga text-[11px] text-teks-redup mt-1 leading-snug"></p>
            </div>
            <div class="col-span-2 pt-2.5 text-right font-semibold text-teks subtotal-baris">
                Rp0
            </div>
            <div class="col-span-1 pt-2.5 text-right">
                <button type="button" class="btn-hapus-baris text-bahaya-tombol hover:text-bahaya inline-flex items-center justify-center cursor-pointer" title="Hapus baris">
                    <svg data-lucide="trash-2" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/>
                    </svg>
                </button>
            </div>
        `;

        wadah.appendChild(div);

        // Terapkan satuan & riwayat harga awal tanpa menimpa isian manual dari old()
        perbaruiBarisBahan(div, {
            isiHargaOtomatis: !sudahManualAwal,
            hormatiManual: sudahManualAwal,
        });
    }

    function hitungTotal() {
        let total = 0;
        const semuaBaris = wadah.querySelectorAll('.baris-item-pembelian');
        semuaBaris.forEach((baris) => {
            const jml = Number(baris.querySelector('.input-jumlah')?.value) || 0;
            const harga = Number(baris.querySelector('.input-harga')?.value) || 0;
            const sub = jml * harga;
            total += sub;
            const subEl = baris.querySelector('.subtotal-baris');
            if (subEl) subEl.textContent = formatRupiah(sub);
        });
        totalEl.textContent = formatRupiah(total);
    }

    // Saat pemasok diganti: susun ulang dropdown bahan & perbarui harga baris yang belum diubah manual
    if (selectPemasok) {
        selectPemasok.addEventListener('change', () => {
            const semuaBaris = wadah.querySelectorAll('.baris-item-pembelian');
            semuaBaris.forEach((baris) => {
                const selectBahan = baris.querySelector('.pilih-bahan');
                const idTerpilih = selectBahan?.value || '';
                if (selectBahan) {
                    selectBahan.innerHTML = susunOpsiBahanHtml(idTerpilih);
                }
                if (idTerpilih) {
                    perbaruiBarisBahan(baris, {
                        isiHargaOtomatis: true,
                        hormatiManual: true,
                    });
                }
            });
        });
    }

    // Saat bahan dipilih/diganti pada suatu baris: reset flag manual & isi harga otomatis
    wadah.addEventListener('change', (e) => {
        const selectBahan = e.target.closest('.pilih-bahan');
        if (!selectBahan) return;
        const baris = selectBahan.closest('.baris-item-pembelian');
        if (!baris) return;

        const inputHarga = baris.querySelector('.input-harga');
        if (inputHarga) {
            inputHarga.dataset.hargaManual = 'false';
        }
        perbaruiBarisBahan(baris, {
            isiHargaOtomatis: true,
            hormatiManual: false,
        });
    });

    // Saat pengguna mengetik harga secara manual, tandai agar tidak ditimpa saat pemasok diganti
    wadah.addEventListener('input', (e) => {
        const inputHarga = e.target.closest('.input-harga');
        if (inputHarga) {
            inputHarga.dataset.hargaManual = 'true';
        }
        hitungTotal();
    });

    wadah.addEventListener('click', (e) => {
        const btn = e.target.closest('.btn-hapus-baris');
        if (!btn) return;
        const semuaBaris = wadah.querySelectorAll('.baris-item-pembelian');
        if (semuaBaris.length <= 1) return;
        btn.closest('.baris-item-pembelian').remove();
        hitungTotal();
    });

    btnTambah.addEventListener('click', () => buatBaris());

    itemsAwal.forEach((item) => buatBaris(item, dariOld));
});
</script>
@endpush
@endsection
