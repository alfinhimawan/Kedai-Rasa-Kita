@extends('layouts.app')

@section('judul', 'Data Master Bahan Baku')

@section('konten')
<div class="flex flex-wrap items-center justify-between gap-3 mb-4">
    <h1 class="text-[24px] font-bold text-teks">Manajemen Data Master & Resep</h1>
</div>

@include('master.tabs', ['tabAktif' => 'bahan', 'hitunganMaster' => $hitunganMaster])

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

<div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
    {{-- Tabel Bahan Baku --}}
    <div class="lg:col-span-8 bg-white border border-garis rounded-2xl overflow-hidden">
        <div class="p-5 border-b border-garis">
            <h2 class="text-[16px] font-semibold text-teks inline-flex items-center gap-2">
                <i data-lucide="package" class="w-4.5 h-4.5 text-primer shrink-0"></i>
                <span>Daftar Bahan Baku</span>
            </h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-garis text-[11px] font-semibold text-teks-redup uppercase tracking-wider">
                        <th class="py-3 px-4">KODE</th>
                        <th class="py-3 px-3">NAMA BAHAN</th>
                        <th class="py-3 px-3">SATUAN</th>
                        <th class="py-3 px-3">STOK SAAT INI</th>
                        <th class="py-3 px-3">AMBANG MIN.</th>
                        <th class="py-3 px-3">PEMASOK UTAMA</th>
                        <th class="py-3 px-4 text-right">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-garis/70 text-[13px]">
                    @foreach ($daftarBahan as $b)
                        <tr class="hover:bg-latar/40">
                            <td class="py-3 px-4 text-teks-redup font-medium">{{ $b->kode_bahan }}</td>
                            <td class="py-3 px-3 font-semibold text-teks">{{ $b->nama_bahan }}</td>
                            <td class="py-3 px-3 text-teks">{{ $b->satuan->value }}</td>
                            <td class="py-3 px-3 font-bold text-teks">{{ \App\Support\Format::angka($b->stok_saat_ini) }}</td>
                            <td class="py-3 px-3 text-teks">{{ \App\Support\Format::angka($b->ambang_minimum) }}</td>
                            <td class="py-3 px-3 text-teks-redup">{{ $b->pemasokUtama?->nama_pemasok ?? '-' }}</td>
                            <td class="py-3 px-4 text-right">
                                <a href="{{ route('master.bahan.edit', $b) }}" class="inline-flex items-center gap-1 text-primer hover:underline font-medium">
                                    <i data-lucide="square-pen" class="w-3.5 h-3.5 shrink-0"></i>
                                    <span>Ubah</span>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Form Tambah / Ubah Bahan Baku (AB-32: tanpa input stok_saat_ini) --}}
    <div class="lg:col-span-4 bg-white border border-garis rounded-2xl p-5">
        <h2 class="text-[16px] font-semibold text-teks mb-4">
            {{ $bahanEdit ? 'Ubah Bahan: ' . $bahanEdit->nama_bahan : 'Tambah Bahan Baku Baru' }}
        </h2>

        <form
            method="POST"
            action="{{ $bahanEdit ? route('master.bahan.update', $bahanEdit) : route('master.bahan.store') }}"
            class="space-y-3.5"
        >
            @csrf
            @if ($bahanEdit)
                @method('PUT')
            @endif

            <div>
                <label class="block text-[12px] font-semibold text-teks mb-1">Kode Bahan</label>
                <input
                    type="text"
                    name="kode_bahan"
                    maxlength="10"
                    value="{{ old('kode_bahan', $bahanEdit?->kode_bahan ?? $saranKode) }}"
                    required
                    class="w-full h-10 px-3 rounded-xl border border-garis text-[13px] text-teks"
                >
            </div>

            <div>
                <label class="block text-[12px] font-semibold text-teks mb-1">Nama Bahan</label>
                <input
                    type="text"
                    name="nama_bahan"
                    maxlength="100"
                    value="{{ old('nama_bahan', $bahanEdit?->nama_bahan) }}"
                    required
                    class="w-full h-10 px-3 rounded-xl border border-garis text-[13px] text-teks"
                >
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-semibold text-teks mb-1">Satuan</label>
                    <select
                        name="satuan"
                        class="w-full h-10 px-3 rounded-xl border border-garis bg-white text-[13px] text-teks"
                    >
                        @foreach (['g' => 'g (gram)', 'ml' => 'ml (mililiter)', 'pcs' => 'pcs'] as $val => $lbl)
                            <option value="{{ $val }}" @selected(old('satuan', $bahanEdit?->satuan->value) === $val)>
                                {{ $lbl }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-[12px] font-semibold text-teks mb-1">Ambang Minimum</label>
                    <input
                        type="number"
                        name="ambang_minimum"
                        step="any"
                        min="0"
                        value="{{ old('ambang_minimum', $bahanEdit ? (float) $bahanEdit->ambang_minimum : 0) }}"
                        required
                        class="w-full h-10 px-3 rounded-xl border border-garis text-[13px] text-teks"
                    >
                </div>
            </div>

            <div>
                <label class="block text-[12px] font-semibold text-teks mb-1">Pemasok Utama (opsional)</label>
                <select
                    name="id_pemasok_utama"
                    class="w-full h-10 px-3 rounded-xl border border-garis bg-white text-[13px] text-teks"
                >
                    <option value="">— Tanpa pemasok utama —</option>
                    @foreach ($daftarPemasok as $p)
                        <option
                            value="{{ $p->id_pemasok }}"
                            @selected((int) old('id_pemasok_utama', $bahanEdit?->id_pemasok_utama) === (int) $p->id_pemasok)
                        >
                            {{ $p->nama_pemasok }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="text-[11px] text-teks-redup bg-latar rounded-lg p-2.5">
                Saldo stok saat ini hanya berubah lewat transaksi penjualan, pembatalan, atau penerimaan pembelian (AB-32). Bahan baru diawali stok 0.
            </div>

            <div class="flex items-center justify-end gap-2 pt-2">
                @if ($bahanEdit)
                    <a href="{{ route('master.bahan.index') }}" class="h-10 px-4 rounded-xl bg-latar text-[13px] font-semibold text-teks inline-flex items-center">
                        Batal
                    </a>
                @endif
                <button type="submit" class="h-10 px-5 rounded-xl bg-primer hover:bg-[#0062C4] text-white font-semibold text-[13px] inline-flex items-center gap-1.5 cursor-pointer">
                    <i data-lucide="{{ $bahanEdit ? 'save' : 'plus-circle' }}" class="w-4 h-4 shrink-0"></i>
                    <span>{{ $bahanEdit ? 'Simpan Perubahan' : 'Tambah Bahan' }}</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
