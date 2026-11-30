@extends('layouts.app')

@section('judul', 'Data Master Pemasok')

@section('konten')
<div class="flex flex-wrap items-center justify-between gap-3 mb-4">
    <h1 class="text-[24px] font-bold text-teks">Manajemen Data Master & Resep</h1>
</div>

@include('master.tabs', ['tabAktif' => 'pemasok', 'hitunganMaster' => $hitunganMaster])

@if ($errors->any())
    <div class="mb-5 rounded-xl bg-bahaya-muda border border-bahaya/25 px-4 py-3 text-bahaya text-[13px]">
        @foreach ($errors->all() as $pesan)
            <div>{{ $pesan }}</div>
        @endforeach
    </div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
    <div class="lg:col-span-8 bg-white border border-garis rounded-2xl overflow-hidden">
        <div class="p-5 border-b border-garis">
            <h2 class="text-[16px] font-semibold text-teks inline-flex items-center gap-2">
                <i data-lucide="truck" class="w-4.5 h-4.5 text-primer shrink-0"></i>
                <span>Daftar Pemasok</span>
            </h2>
        </div>

        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-garis text-[11px] font-semibold text-teks-redup uppercase tracking-wider">
                    <th class="py-3 px-5">NAMA PEMASOK</th>
                    <th class="py-3 px-4">KONTAK</th>
                    <th class="py-3 px-4">BAHAN UTAMA</th>
                    <th class="py-3 px-5 text-right">AKSI</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-garis/70 text-[13px]">
                @foreach ($daftarPemasok as $p)
                    <tr class="hover:bg-latar/40">
                        <td class="py-3.5 px-5 font-semibold text-teks">{{ $p->nama_pemasok }}</td>
                        <td class="py-3.5 px-4 text-teks">{{ $p->kontak }}</td>
                        <td class="py-3.5 px-4 text-teks-redup">{{ $p->bahan_baku_count }} bahan</td>
                        <td class="py-3.5 px-5 text-right">
                            <a href="{{ route('master.pemasok.edit', $p) }}" class="inline-flex items-center gap-1 text-primer hover:underline font-medium">
                                <i data-lucide="square-pen" class="w-3.5 h-3.5 shrink-0"></i>
                                <span>Ubah</span>
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="lg:col-span-4 bg-white border border-garis rounded-2xl p-5">
        <h2 class="text-[16px] font-semibold text-teks mb-4">
            {{ $pemasokEdit ? 'Ubah Pemasok' : 'Tambah Pemasok Baru' }}
        </h2>

        <form
            method="POST"
            action="{{ $pemasokEdit ? route('master.pemasok.update', $pemasokEdit) : route('master.pemasok.store') }}"
            class="space-y-3.5"
        >
            @csrf
            @if ($pemasokEdit)
                @method('PUT')
            @endif

            <div>
                <label class="block text-[12px] font-semibold text-teks mb-1">Nama Pemasok</label>
                <input
                    type="text"
                    name="nama_pemasok"
                    maxlength="100"
                    value="{{ old('nama_pemasok', $pemasokEdit?->nama_pemasok) }}"
                    required
                    class="w-full h-10 px-3 rounded-xl border border-garis text-[13px] text-teks"
                >
            </div>

            <div>
                <label class="block text-[12px] font-semibold text-teks mb-1">Kontak</label>
                <input
                    type="text"
                    name="kontak"
                    maxlength="50"
                    value="{{ old('kontak', $pemasokEdit?->kontak) }}"
                    required
                    class="w-full h-10 px-3 rounded-xl border border-garis text-[13px] text-teks"
                >
            </div>

            <div class="flex items-center justify-end gap-2 pt-2">
                @if ($pemasokEdit)
                    <a href="{{ route('master.pemasok.index') }}" class="h-10 px-4 rounded-xl bg-latar text-[13px] font-semibold text-teks inline-flex items-center">
                        Batal
                    </a>
                @endif
                <button type="submit" class="h-10 px-5 rounded-xl bg-primer hover:bg-[#0062C4] text-white font-semibold text-[13px] inline-flex items-center gap-1.5 cursor-pointer">
                    <i data-lucide="{{ $pemasokEdit ? 'save' : 'plus-circle' }}" class="w-4 h-4 shrink-0"></i>
                    <span>{{ $pemasokEdit ? 'Simpan Perubahan' : 'Tambah Pemasok' }}</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
