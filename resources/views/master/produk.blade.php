@extends('layouts.app')

@section('judul', 'Manajemen Data Master & Resep')

@section('konten')
@php
    /**
     * @var \Illuminate\Support\Collection<int, \App\Models\BahanBaku> $daftarBahan
     * @var \Illuminate\Support\Collection<int, \App\Models\Produk> $daftarProduk
     * @var \Illuminate\Support\Collection<int, \App\Models\KategoriProduk> $daftarKategori
     * @var \App\Models\Produk|null $produkTerpilih
     * @var \App\Models\Produk|null $produkEdit
     * @var bool $bukaModalTambah
     * @var string $saranKode
     * @var array<string, int> $hitunganMaster
     */
    $petaBahanJson = $daftarBahan->mapWithKeys(fn ($b) => [
        $b->id_bahan => [
            'id_bahan' => $b->id_bahan,
            'kode_bahan' => $b->kode_bahan,
            'nama_bahan' => $b->nama_bahan,
            'satuan' => $b->satuan->value,
        ],
    ]);

    $resepTerpilihJson = $produkTerpilih
        ? $produkTerpilih->resep->map(fn ($r) => [
            'id_bahan' => $r->id_bahan,
            'jumlah_takaran' => (float) $r->jumlah_takaran,
        ])->values()
        : collect();

    $sedangBukaForm = $bukaModalTambah || (bool) $produkEdit || ($errors->any() && ! old('_hanya_resep'));
    $resepFormAwal = old('resep', $produkEdit
        ? $produkEdit->resep->map(fn ($r) => [
            'id_bahan' => $r->id_bahan,
            'jumlah_takaran' => (float) $r->jumlah_takaran,
        ])->values()->all()
        : []);
@endphp

{{-- Header & Tombol Tambah Produk Baru --}}
<div class="flex flex-wrap items-center justify-between gap-3 mb-4">
    <h1 class="text-[24px] font-bold text-teks">Manajemen Data Master & Resep</h1>

    <button
        type="button"
        id="btn-buka-modal-produk"
        onclick="document.getElementById('panel-form-produk').classList.remove('hidden'); document.getElementById('panel-form-produk').scrollIntoView({behavior:'smooth'});"
        class="inline-flex items-center gap-2 h-10 px-4 rounded-xl bg-primer hover:bg-[#0062C4] text-white font-semibold text-[13px] transition cursor-pointer"
    >
        <i data-lucide="plus-circle" class="w-4 h-4 shrink-0"></i>
        <span>Tambah Produk Baru</span>
    </button>
</div>

@include('master.tabs', ['tabAktif' => 'produk', 'hitunganMaster' => $hitunganMaster])

@if ($errors->any())
    <div class="mb-5 rounded-xl bg-bahaya-muda border border-bahaya/25 px-4 py-3 flex items-start gap-2.5 text-bahaya text-[13px]">
        <span class="w-4 h-4 rounded-full bg-bahaya text-white flex items-center justify-center text-[11px] font-bold shrink-0 mt-0.5">!</span>
        <div class="space-y-1">
            @foreach ($errors->all() as $pesan)
                <div>{{ $pesan }}</div>
            @endforeach
        </div>
    </div>
@endif

{{-- Panel Form Tambah / Ubah Produk + Resep --}}
<div id="panel-form-produk" class="{{ $sedangBukaForm ? '' : 'hidden' }} mb-6 bg-white border border-garis rounded-2xl p-6">
    <div class="flex items-center justify-between gap-3 mb-4 pb-3 border-b border-garis">
        <h2 class="text-[17px] font-semibold text-teks">
            {{ $produkEdit ? 'Ubah Produk & Resep: ' . $produkEdit->nama_produk : 'Tambah Produk Baru & Resep' }}
        </h2>
        <a
            href="{{ route('master.produk.index', $produkTerpilih ? ['produk' => $produkTerpilih->id_produk] : []) }}"
            class="text-[13px] text-teks-redup hover:text-teks font-medium inline-flex items-center gap-1"
        >
            <svg data-lucide="x" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M18 6 6 18"/><path d="m6 6 12 12"/>
            </svg>
            <span>Tutup</span>
        </a>
    </div>

    <form
        id="form-master-produk"
        method="POST"
        action="{{ $produkEdit ? route('master.produk.update', $produkEdit) : route('master.produk.store') }}"
        data-resep-awal='@json($resepFormAwal)'
    >
        @csrf
        @if ($produkEdit)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 mb-5">
            <div class="md:col-span-2">
                <label for="input-kode-produk" class="block text-[12px] font-semibold text-teks mb-1">Kode Produk</label>
                <input
                    id="input-kode-produk"
                    type="text"
                    name="kode_produk"
                    maxlength="10"
                    value="{{ old('kode_produk', $produkEdit?->kode_produk ?? $saranKode) }}"
                    required
                    class="w-full h-10 px-3 rounded-xl border border-garis text-[13px] text-teks focus:outline-none focus:ring-2 focus:ring-primer/25 focus:border-primer"
                >
            </div>

            <div class="md:col-span-3">
                <label for="input-nama-produk" class="block text-[12px] font-semibold text-teks mb-1">Nama Produk</label>
                <input
                    id="input-nama-produk"
                    type="text"
                    name="nama_produk"
                    maxlength="100"
                    value="{{ old('nama_produk', $produkEdit?->nama_produk) }}"
                    placeholder="Contoh: Kopi Susu Panas"
                    required
                    class="w-full h-10 px-3 rounded-xl border border-garis text-[13px] text-teks focus:outline-none focus:ring-2 focus:ring-primer/25 focus:border-primer"
                >
            </div>

            <div class="md:col-span-3">
                <label for="input-kategori-produk" class="block text-[12px] font-semibold text-teks mb-1">Kategori</label>
                <select
                    id="input-kategori-produk"
                    name="id_kategori"
                    required
                    class="w-full h-10 px-3 rounded-xl border border-garis bg-white text-[13px] text-teks focus:outline-none focus:ring-2 focus:ring-primer/25 focus:border-primer"
                >
                    @foreach ($daftarKategori as $kat)
                        <option
                            value="{{ $kat->id_kategori }}"
                            @selected((int) old('id_kategori', $produkEdit?->id_kategori) === (int) $kat->id_kategori)
                        >
                            {{ $kat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2">
                <label for="input-harga-jual" class="block text-[12px] font-semibold text-teks mb-1">Harga Jual (Rp)</label>
                <input
                    id="input-harga-jual"
                    type="number"
                    name="harga_jual"
                    step="any"
                    value="{{ old('harga_jual', $produkEdit ? (float) $produkEdit->harga_jual : '') }}"
                    placeholder="20000"
                    required
                    class="w-full h-10 px-3 rounded-xl border border-garis text-[13px] text-teks focus:outline-none focus:ring-2 focus:ring-primer/25 focus:border-primer"
                >
            </div>

            <div class="md:col-span-2 flex items-end pb-2">
                <label class="inline-flex items-center gap-2 text-[13px] font-medium text-teks cursor-pointer whitespace-nowrap">
                    <input
                        type="checkbox"
                        name="aktif"
                        value="1"
                        @checked(old('aktif', $produkEdit?->aktif ?? true))
                        class="w-4 h-4 rounded text-primer focus:ring-primer"
                    >
                    <span>Aktif</span>
                </label>
            </div>
        </div>

        {{-- Editor Resep di dalam Form Produk --}}
        <div class="bg-latar/70 border border-garis rounded-xl p-4 mb-5">
            <div class="text-[13px] font-semibold text-teks mb-3">
                Resep Bahan Baku (minimal 1 bahan)
            </div>

            <div id="wadah-baris-resep-modal" class="space-y-2 mb-3"></div>

            <div class="flex flex-wrap items-center gap-2">
                <select
                    id="pilih-bahan-modal"
                    class="flex-1 min-w-48 h-9 px-3 rounded-lg border border-garis bg-white text-[13px] text-teks"
                >
                    <option value="">Pilih bahan baku...</option>
                    @foreach ($daftarBahan as $b)
                        <option value="{{ $b->id_bahan }}">
                            [{{ $b->kode_bahan }}] {{ $b->nama_bahan }} ({{ $b->satuan->value }})
                        </option>
                    @endforeach
                </select>
                <input
                    type="number"
                    id="input-takaran-modal"
                    step="any"
                    placeholder="Takaran"
                    class="w-32 h-9 px-3 rounded-lg border border-garis bg-white text-[13px] text-teks"
                >
                <button
                    type="button"
                    id="btn-tambah-resep-modal"
                    class="h-9 px-4 rounded-lg bg-white border border-garis hover:bg-latar text-[13px] font-semibold text-teks inline-flex items-center gap-1.5 cursor-pointer"
                >
                    <i data-lucide="plus" class="w-3.5 h-3.5 shrink-0"></i>
                    <span>Tambah Bahan</span>
                </button>
            </div>
        </div>

        <div class="flex items-center justify-end gap-2.5">
            <a
                href="{{ route('master.produk.index', $produkTerpilih ? ['produk' => $produkTerpilih->id_produk] : []) }}"
                class="h-10 px-5 rounded-xl bg-latar hover:bg-garis/80 text-teks font-semibold text-[13px] inline-flex items-center"
            >
                Batal
            </a>
            <button
                type="submit"
                id="btn-simpan-produk"
                class="h-10 px-5 rounded-xl bg-primer hover:bg-[#0062C4] text-white font-semibold text-[13px] transition cursor-pointer"
            >
                Simpan Produk
            </button>
        </div>
    </form>
</div>

{{-- Grid 2 Kolom: Daftar Produk (Kiri) & Resep Terstruktur (Kanan) --}}
<div
    id="kontainer-master-produk"
    data-peta-bahan='@json($petaBahanJson)'
    data-resep-panel='@json($resepTerpilihJson)'
    class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start"
>
    {{-- Kolom Kiri: Daftar Produk & Harga Jual --}}
    <div class="lg:col-span-7 bg-white border border-garis rounded-2xl overflow-hidden">
        <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-garis">
            <h2 class="text-[16px] font-semibold text-teks inline-flex items-center gap-2">
                <i data-lucide="coffee" class="w-4.5 h-4.5 text-primer shrink-0"></i>
                <span>Daftar Produk & Harga Jual</span>
            </h2>

            <div class="relative w-full sm:w-56">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-teks-redup pointer-events-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                </span>
                <input
                    type="text"
                    id="cari-master-produk"
                    placeholder="Cari produk..."
                    class="w-full h-9 pl-9 pr-3 rounded-xl border border-garis bg-latar/60 text-[13px] text-teks placeholder:text-teks-redup/70 focus:outline-none focus:bg-white focus:ring-2 focus:ring-primer/25 focus:border-primer"
                >
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-garis text-[11px] font-semibold text-teks-redup uppercase tracking-wider">
                        <th class="py-3 px-4">KODE</th>
                        <th class="py-3 px-3">NAMA PRODUK</th>
                        <th class="py-3 px-3">KATEGORI</th>
                        <th class="py-3 px-3">HARGA JUAL</th>
                        <th class="py-3 px-3">STATUS</th>
                        <th class="py-3 px-4 text-right">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-garis/70 text-[13px]">
                    @foreach ($daftarProduk as $p)
                        @php
                            $terpilih = $produkTerpilih && (int) $produkTerpilih->id_produk === (int) $p->id_produk;
                        @endphp
                        <tr
                            data-baris-master-produk
                            data-cari="{{ strtolower($p->kode_produk . ' ' . $p->nama_produk . ' ' . ($p->kategori?->nama_kategori ?? '')) }}"
                            class="transition {{ $terpilih ? 'bg-primer-muda/45 border-l-4 border-l-primer' : 'hover:bg-latar/40' }}"
                        >
                            <td class="py-3 px-4 text-teks-redup font-medium">
                                {{ $p->kode_produk }}
                            </td>
                            <td class="py-3 px-3 font-semibold text-teks">
                                <a href="{{ route('master.produk.index', ['produk' => $p->id_produk]) }}" class="hover:text-primer">
                                    {{ $p->nama_produk }}
                                </a>
                            </td>
                            <td class="py-3 px-3 text-teks-redup">
                                {{ $p->kategori?->nama_kategori ?? '-' }}
                            </td>
                            <td class="py-3 px-3 text-teks">
                                {{ \App\Support\Format::rupiah($p->harga_jual) }}
                            </td>
                            <td class="py-3 px-3">
                                @if ($p->aktif)
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-sukses-muda text-sukses">
                                        Aktif
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-latar text-teks-redup">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right space-x-2">
                                @if ($terpilih)
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-white text-primer border border-primer/25">
                                        Dipilih
                                    </span>
                                @else
                                    <a
                                        href="{{ route('master.produk.index', ['produk' => $p->id_produk]) }}"
                                        class="inline-flex items-center gap-1 text-teks-redup hover:text-primer text-[12px]"
                                    >
                                        <i data-lucide="flask-conical" class="w-3.5 h-3.5 shrink-0"></i>
                                        <span>Resep</span>
                                    </a>
                                @endif
                                <a
                                    href="{{ route('master.produk.edit', $p) }}"
                                    class="inline-flex items-center gap-1 text-primer hover:underline font-medium"
                                >
                                    <i data-lucide="square-pen" class="w-3.5 h-3.5 shrink-0"></i>
                                    <span>Ubah</span>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="px-5 py-3.5 border-t border-garis text-[12px] text-teks-redup">
            Menampilkan {{ $daftarProduk->where('aktif', true)->count() }} dari {{ $daftarProduk->count() }} produk aktif
        </div>
    </div>

    {{-- Kolom Kanan: Resep Terstruktur (KMS -> TPS Aliran F1) --}}
    <div class="lg:col-span-5 bg-white border border-garis rounded-2xl p-5">
        <h2 class="text-[16px] font-semibold text-teks mb-3.5">
            Resep Terstruktur (KMS → TPS Aliran F1)
        </h2>

        @if ($produkTerpilih)
            <div class="bg-latar rounded-xl px-3.5 py-2.5 mb-4 flex items-center gap-2 text-[13px] font-semibold text-teks">
                <svg data-lucide="flask-conical" class="w-4 h-4 text-primer shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2v6a2 2 0 0 0 .245.96l5.51 10.08A2 2 0 0 1 18 22H6a2 2 0 0 1-1.755-2.96l5.51-10.08A2 2 0 0 0 10 8V2"/><path d="M6.453 15h11.094"/><path d="M8.5 2h7"/>
                </svg>
                <span>Resep: [{{ $produkTerpilih->kode_produk }}] {{ $produkTerpilih->nama_produk }}</span>
            </div>

            <form method="POST" action="{{ route('master.produk.update', $produkTerpilih) }}" id="form-panel-resep">
                @csrf
                @method('PUT')
                <input type="hidden" name="_hanya_resep" value="1">

                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-garis text-[11px] font-semibold text-teks-redup uppercase tracking-wider">
                            <th class="py-2.5">KODE</th>
                            <th class="py-2.5">NAMA BAHAN</th>
                            <th class="py-2.5">TAKARAN</th>
                            <th class="py-2.5 text-right">AKSI</th>
                        </tr>
                    </thead>
                    <tbody id="tbody-resep-panel" class="divide-y divide-garis/70 text-[13px]"></tbody>
                </table>

                <div id="hidden-inputs-resep-panel"></div>

                {{-- Baris tambah bahan ke resep --}}
                <div class="mt-4 bg-latar/70 border border-dashed border-garis rounded-xl p-2.5 flex items-center gap-2">
                    <select
                        id="pilih-bahan-panel"
                        class="flex-1 min-w-0 h-9 px-2.5 rounded-lg border border-garis bg-white text-[12px] text-teks"
                    >
                        <option value="">Pilih bahan baku</option>
                        @foreach ($daftarBahan as $b)
                            <option value="{{ $b->id_bahan }}">
                                [{{ $b->kode_bahan }}] {{ $b->nama_bahan }} ({{ $b->satuan->value }})
                            </option>
                        @endforeach
                    </select>
                    <input
                        type="number"
                        id="input-takaran-panel"
                        step="any"
                        placeholder="Takaran"
                        class="w-24 h-9 px-2.5 rounded-lg border border-garis bg-white text-[12px] text-teks"
                    >
                    <button
                        type="button"
                        id="btn-tambah-resep-panel"
                        class="h-9 px-3 rounded-lg bg-white border border-garis hover:bg-latar text-[12px] font-semibold text-teks inline-flex items-center gap-1 shrink-0 cursor-pointer"
                    >
                        <i data-lucide="plus" class="w-3.5 h-3.5 shrink-0"></i>
                        <span>Tambah</span>
                    </button>
                </div>

                <button
                    type="submit"
                    class="w-full h-11 mt-5 rounded-xl bg-teks hover:bg-black text-white font-semibold text-[13px] inline-flex items-center justify-center gap-2 transition cursor-pointer"
                >
                    <i data-lucide="save" class="w-4 h-4 shrink-0"></i>
                    <span>Simpan Perubahan Resep</span>
                </button>
            </form>
        @endif
    </div>
</div>

@push('skrip')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const kontainer = document.getElementById('kontainer-master-produk');
    if (!kontainer) return;

    const petaBahan = JSON.parse(kontainer.dataset.petaBahan || '{}');

    // Pencarian tabel produk
    const inputCari = document.getElementById('cari-master-produk');
    const barisProduk = document.querySelectorAll('[data-baris-master-produk]');
    if (inputCari) {
        inputCari.addEventListener('input', () => {
            const q = inputCari.value.trim().toLowerCase();
            barisProduk.forEach((tr) => {
                tr.style.display = q === '' || tr.dataset.cari.includes(q) ? '' : 'none';
            });
        });
    }

    // 1. Panel Kanan: Resep Terstruktur
    const resepPanel = JSON.parse(kontainer.dataset.resepPanel || '[]');
    const statePanel = new Map();
    resepPanel.forEach((r) => {
        const id = Number(r.id_bahan);
        const takaran = Number(r.jumlah_takaran);
        if (id > 0 && takaran > 0 && petaBahan[id]) {
            statePanel.set(id, takaran);
        }
    });

    const tbodyPanel = document.getElementById('tbody-resep-panel');
    const hiddenPanel = document.getElementById('hidden-inputs-resep-panel');
    const pilihBahanPanel = document.getElementById('pilih-bahan-panel');
    const inputTakaranPanel = document.getElementById('input-takaran-panel');
    const btnTambahPanel = document.getElementById('btn-tambah-resep-panel');

    function renderPanelResep() {
        if (!tbodyPanel || !hiddenPanel) return;
        tbodyPanel.innerHTML = '';
        hiddenPanel.innerHTML = '';

        let idx = 0;
        statePanel.forEach((takaran, idBahan) => {
            const b = petaBahan[idBahan];
            if (!b) return;

            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td class="py-3 text-teks-redup font-medium">${b.kode_bahan}</td>
                <td class="py-3 font-semibold text-teks">${b.nama_bahan}</td>
                <td class="py-3 text-teks">${takaran} ${b.satuan}</td>
                <td class="py-3 text-right">
                    <button type="button" data-hapus-panel="${idBahan}" class="text-bahaya-tombol hover:text-bahaya inline-flex items-center justify-center cursor-pointer" title="Hapus bahan">
                        <svg data-lucide="trash-2" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/>
                        </svg>
                    </button>
                </td>
            `;
            tbodyPanel.appendChild(tr);

            hiddenPanel.insertAdjacentHTML('beforeend', `
                <input type="hidden" name="resep[${idx}][id_bahan]" value="${idBahan}">
                <input type="hidden" name="resep[${idx}][jumlah_takaran]" value="${takaran}">
            `);
            idx++;
        });

        if (statePanel.size === 0) {
            tbodyPanel.innerHTML = `<tr><td colspan="4" class="py-6 text-center text-teks-redup text-[12px]">Belum ada bahan dalam resep.</td></tr>`;
        }
    }

    if (btnTambahPanel) {
        btnTambahPanel.addEventListener('click', () => {
            const idBahan = Number(pilihBahanPanel.value);
            const takaran = Number(inputTakaranPanel.value);
            if (!idBahan || !petaBahan[idBahan] || !(takaran > 0)) return;

            statePanel.set(idBahan, takaran);
            pilihBahanPanel.value = '';
            inputTakaranPanel.value = '';
            renderPanelResep();
        });
    }

    if (tbodyPanel) {
        tbodyPanel.addEventListener('click', (e) => {
            const btn = e.target.closest('button[data-hapus-panel]');
            if (!btn) return;
            statePanel.delete(Number(btn.dataset.hapusPanel));
            renderPanelResep();
        });
    }

    renderPanelResep();

    // 2. Form Modal/Panel Tambah & Ubah Produk
    const formProduk = document.getElementById('form-master-produk');
    if (!formProduk) return;

    const resepModalAwal = JSON.parse(formProduk.dataset.resepAwal || '[]');
    const stateModal = new Map();
    resepModalAwal.forEach((r) => {
        const id = Number(r.id_bahan);
        const takaran = Number(r.jumlah_takaran);
        if (id > 0 && takaran > 0 && petaBahan[id]) {
            stateModal.set(id, takaran);
        }
    });

    const wadahModal = document.getElementById('wadah-baris-resep-modal');
    const pilihBahanModal = document.getElementById('pilih-bahan-modal');
    const inputTakaranModal = document.getElementById('input-takaran-modal');
    const btnTambahModal = document.getElementById('btn-tambah-resep-modal');

    function renderModalResep() {
        if (!wadahModal) return;
        wadahModal.innerHTML = '';

        let idx = 0;
        stateModal.forEach((takaran, idBahan) => {
            const b = petaBahan[idBahan];
            if (!b) return;

            const div = document.createElement('div');
            div.className = 'flex items-center justify-between bg-white border border-garis rounded-lg px-3 py-2 text-[13px]';
            div.innerHTML = `
                <div>
                    <span class="text-teks-redup font-medium mr-1.5">[${b.kode_bahan}]</span>
                    <span class="font-semibold text-teks">${b.nama_bahan}</span>
                </div>
                <div class="flex items-center gap-3">
                    <span class="font-medium text-teks">${takaran} ${b.satuan}</span>
                    <button type="button" data-hapus-modal="${idBahan}" class="text-bahaya-tombol hover:text-bahaya inline-flex items-center justify-center cursor-pointer" title="Hapus bahan">
                        <svg data-lucide="x" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 6 6 18"/><path d="m6 6 12 12"/>
                        </svg>
                    </button>
                </div>
                <input type="hidden" name="resep[${idx}][id_bahan]" value="${idBahan}">
                <input type="hidden" name="resep[${idx}][jumlah_takaran]" value="${takaran}">
            `;
            wadahModal.appendChild(div);
            idx++;
        });

        if (stateModal.size === 0) {
            wadahModal.innerHTML = `<div class="text-[12px] text-teks-redup italic">Belum ada bahan resep ditambahkan.</div>`;
        }
    }

    if (btnTambahModal) {
        btnTambahModal.addEventListener('click', () => {
            const idBahan = Number(pilihBahanModal.value);
            const takaran = Number(inputTakaranModal.value);
            if (!idBahan || !petaBahan[idBahan] || !(takaran > 0)) return;

            stateModal.set(idBahan, takaran);
            pilihBahanModal.value = '';
            inputTakaranModal.value = '';
            renderModalResep();
        });
    }

    if (wadahModal) {
        wadahModal.addEventListener('click', (e) => {
            const btn = e.target.closest('button[data-hapus-modal]');
            if (!btn) return;
            stateModal.delete(Number(btn.dataset.hapusModal));
            renderModalResep();
        });
    }

    renderModalResep();
});
</script>
@endpush
@endsection
