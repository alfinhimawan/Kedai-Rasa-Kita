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
        ],
    ]);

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
        <span class="w-4 h-4 rounded-full bg-bahaya text-white flex items-center justify-center text-[11px] font-bold shrink-0 mt-0.5">!</span>
        <div class="space-y-1">
            @foreach ($errors->all() as $pesan)
                <div>{{ $pesan }}</div>
            @endforeach
        </div>
    </div>
@endif

<div class="bg-white border border-garis rounded-2xl p-6 max-w-4xl">
    <form
        id="form-ajukan-pembelian"
        method="POST"
        action="{{ route('pembelian.store') }}"
        data-peta-bahan='@json($petaBahanJson)'
        data-items-awal='@json($itemsAwal)'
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
            <div class="text-[14px] font-semibold text-teks mb-3">Rincian Bahan yang Diajukan</div>

            <div class="grid grid-cols-12 gap-3 text-[11px] font-semibold text-teks-redup uppercase tracking-wider pb-2 border-b border-garis">
                <div class="col-span-5">BAHAN BAKU</div>
                <div class="col-span-2">JUMLAH</div>
                <div class="col-span-2">HARGA / SATUAN (RP)</div>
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
    const daftarBahanArr = Object.values(petaBahan);
    let itemsAwal = JSON.parse(form.dataset.itemsAwal || '[]');
    if (!Array.isArray(itemsAwal) || itemsAwal.length === 0) {
        itemsAwal = [{ id_bahan: '', jumlah_diajukan: '', perkiraan_harga: '' }];
    }

    const wadah = document.getElementById('wadah-baris-pembelian');
    const totalEl = document.getElementById('total-estimasi-pembelian');
    const btnTambah = document.getElementById('btn-tambah-baris-pembelian');

    function formatRupiah(angka) {
        const bulat = Math.round(Number(angka) || 0);
        return 'Rp' + bulat.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    let counter = 0;

    function buatBaris(data = {}) {
        const idx = counter++;
        const div = document.createElement('div');
        div.className = 'py-3 grid grid-cols-12 gap-3 items-center text-[13px] baris-item-pembelian';

        const opsiHtml = daftarBahanArr.map((b) => {
            const selected = Number(data.id_bahan) === Number(b.id_bahan) ? 'selected' : '';
            return `<option value="${b.id_bahan}" ${selected}>[${b.kode_bahan}] ${b.nama_bahan} (${b.satuan})</option>`;
        }).join('');

        div.innerHTML = `
            <div class="col-span-5">
                <select name="items[${idx}][id_bahan]" required class="pilih-bahan w-full h-10 px-3 rounded-xl border border-garis bg-white text-[13px] text-teks">
                    <option value="">Pilih bahan baku...</option>
                    ${opsiHtml}
                </select>
            </div>
            <div class="col-span-2">
                <input
                    type="number"
                    step="any"
                    name="items[${idx}][jumlah_diajukan]"
                    value="${data.jumlah_diajukan ?? ''}"
                    placeholder="Jumlah"
                    required
                    class="input-jumlah w-full h-10 px-3 rounded-xl border border-garis text-[13px] text-teks"
                >
            </div>
            <div class="col-span-2">
                <input
                    type="number"
                    step="any"
                    name="items[${idx}][perkiraan_harga]"
                    value="${data.perkiraan_harga ?? ''}"
                    placeholder="Harga"
                    required
                    class="input-harga w-full h-10 px-3 rounded-xl border border-garis text-[13px] text-teks"
                >
            </div>
            <div class="col-span-2 text-right font-semibold text-teks subtotal-baris">
                Rp0
            </div>
            <div class="col-span-1 text-right">
                <button type="button" class="btn-hapus-baris text-bahaya-tombol hover:text-bahaya inline-flex items-center justify-center cursor-pointer" title="Hapus baris">
                    <svg data-lucide="trash-2" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/>
                    </svg>
                </button>
            </div>
        `;

        wadah.appendChild(div);
        hitungTotal();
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

    wadah.addEventListener('input', hitungTotal);
    wadah.addEventListener('click', (e) => {
        const btn = e.target.closest('.btn-hapus-baris');
        if (!btn) return;
        const semuaBaris = wadah.querySelectorAll('.baris-item-pembelian');
        if (semuaBaris.length <= 1) return;
        btn.closest('.baris-item-pembelian').remove();
        hitungTotal();
    });

    btnTambah.addEventListener('click', () => buatBaris());

    itemsAwal.forEach((item) => buatBaris(item));
});
</script>
@endpush
@endsection
