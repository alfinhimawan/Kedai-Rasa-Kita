@extends('layouts.app')

@section('judul', 'Laporan Harian')

@section('konten')
<div class="flex flex-wrap items-center justify-between gap-4 mb-5">
    <div>
        <h1 class="text-[24px] font-bold text-teks">Laporan Harian</h1>
        <p class="text-[13px] text-teks-redup mt-0.5">
            Rekapitulasi penjualan harian, catatan kendala operasional, dan tindak lanjut manajer.
        </p>
    </div>

    @if ($adalahKasir)
        <a
            href="{{ route('laporan-harian.hari-ini') }}"
            class="inline-flex items-center gap-2 h-10 px-4 rounded-xl bg-primer hover:bg-primer-hover text-white text-[13px] font-semibold shadow-xs transition"
        >
            <i data-lucide="file-plus" class="w-4 h-4"></i>
            <span>Laporan Hari Ini</span>
        </a>
    @endif
</div>

{{-- Filter Status & Bulan --}}
<div class="bg-white border border-garis rounded-2xl p-4 mb-5">
    <form method="GET" action="{{ route('laporan-harian.index') }}" class="flex flex-wrap items-end gap-3">
        <div class="min-w-44">
            <label for="filter-status" class="block text-[11.5px] font-semibold text-teks-redup mb-1.5">
                Status Laporan
            </label>
            <select
                id="filter-status"
                name="status"
                class="w-full h-10 px-3 rounded-xl border border-garis bg-white text-[13px] text-teks focus:outline-none focus:ring-2 focus:ring-primer/25 focus:border-primer"
            >
                <option value="">Semua Status</option>
                @foreach ($daftarStatus as $st)
                    <option value="{{ $st->value }}" @selected($statusAktif === $st->value)>
                        {{ $st->label() }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="min-w-44">
            <label for="filter-bulan" class="block text-[11.5px] font-semibold text-teks-redup mb-1.5">
                Bulan
            </label>
            <input
                type="month"
                id="filter-bulan"
                name="bulan"
                value="{{ $bulanAktif }}"
                class="w-full h-10 px-3 rounded-xl border border-garis bg-white text-[13px] text-teks focus:outline-none focus:ring-2 focus:ring-primer/25 focus:border-primer"
            >
        </div>

        <div class="flex items-center gap-2">
            <button
                type="submit"
                class="inline-flex items-center gap-1.5 h-10 px-4 rounded-xl bg-teks hover:bg-teks/90 text-white text-[13px] font-semibold transition cursor-pointer"
            >
                <i data-lucide="filter" class="w-3.5 h-3.5"></i>
                <span>Terapkan</span>
            </button>

            @if ($statusAktif !== '' || $bulanAktif !== '')
                <a
                    href="{{ route('laporan-harian.index') }}"
                    class="inline-flex items-center gap-1.5 h-10 px-3.5 rounded-xl bg-latar hover:bg-garis/60 text-teks-redup hover:text-teks text-[13px] font-semibold transition"
                >
                    <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                    <span>Reset</span>
                </a>
            @endif
        </div>
    </form>
</div>

{{-- Tabel Daftar Laporan Harian --}}
<div class="bg-white border border-garis rounded-2xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-latar/60 border-b border-garis text-[11px] font-semibold uppercase tracking-wider text-teks-redup">
                    <th class="py-3.5 px-5">Tanggal</th>
                    <th class="py-3.5 px-4">Dibuat Oleh</th>
                    <th class="py-3.5 px-4">Status</th>
                    <th class="py-3.5 px-4 text-center">Jumlah Kendala</th>
                    <th class="py-3.5 px-4">Peninjau</th>
                    <th class="py-3.5 px-5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-garis text-[13px]">
                @forelse ($daftarLaporan as $lap)
                    <tr class="hover:bg-latar/40 transition">
                        <td class="py-3.5 px-5 font-semibold text-teks whitespace-nowrap">
                            <div class="inline-flex items-center gap-2">
                                <i data-lucide="calendar" class="w-4 h-4 text-primer shrink-0"></i>
                                <span>{{ \App\Support\Format::tanggalSidebar($lap->tanggal) }}</span>
                            </div>
                        </td>
                        <td class="py-3.5 px-4 text-teks">
                            {{ $lap->pembuat?->nama ?? '-' }}
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11.5px] font-semibold {{ $lap->status->kelasBadge() }}">
                                {{ $lap->status->label() }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-center font-semibold text-teks">
                            {{ $lap->kendala_count }}
                        </td>
                        <td class="py-3.5 px-4 text-teks-redup">
                            {{ $lap->peninjau?->nama ?? '-' }}
                        </td>
                        <td class="py-3.5 px-5 text-right whitespace-nowrap">
                            <a
                                href="{{ route('laporan-harian.show', $lap) }}"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-primer-muda hover:bg-primer text-primer hover:text-white text-[12px] font-semibold transition"
                            >
                                <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                <span>Detail</span>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-12 px-5 text-center text-teks-redup">
                            <div class="w-11 h-11 rounded-2xl bg-latar border border-garis flex items-center justify-center mx-auto mb-3 text-teks-redup">
                                <i data-lucide="file-text" class="w-5 h-5"></i>
                            </div>
                            <div class="font-semibold text-teks text-[14px]">Belum ada laporan harian</div>
                            <div class="text-[12.5px] mt-1">
                                @if ($adalahKasir)
                                    Klik tombol <strong>Laporan Hari Ini</strong> untuk membuat draf laporan operasional hari ini.
                                @else
                                    Belum ada laporan harian yang sesuai dengan filter terpilih.
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
