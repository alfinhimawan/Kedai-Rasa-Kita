@extends('layouts.app')

@section('judul', 'Panduan (KMS)')

@section('konten')
@php
    /**
     * @var \Illuminate\Support\Collection<int, \App\Models\ArtikelPengetahuan> $daftarArtikel
     * @var string $jenisFilter
     * @var string $kataKunci
     * @var array<string, int> $hitunganTab
     */
    $daftarTab = [
        '' => ['label' => 'Semua', 'ikon' => 'layers'],
        'resep' => ['label' => 'Resep', 'ikon' => 'flask-conical'],
        'sop_pelayanan' => ['label' => 'SOP Pelayanan', 'ikon' => 'clipboard-check'],
        'sop_pengolahan' => ['label' => 'SOP Pengolahan', 'ikon' => 'utensils'],
        'panduan_masalah' => ['label' => 'Panduan Masalah', 'ikon' => 'life-buoy'],
    ];
@endphp

{{-- Header & Tombol Tulis Panduan --}}
<div class="flex flex-wrap items-center justify-between gap-3 mb-5">
    <div>
        <h1 class="text-[24px] font-bold text-teks">Panduan & Basis Pengetahuan (KMS)</h1>
        <p class="text-[13px] text-teks-redup mt-0.5">
            Kumpulan resep penyajian, SOP pelayanan, SOP pengolahan, dan panduan penanganan masalah operasional.
        </p>
    </div>

    @can('create', \App\Models\ArtikelPengetahuan::class)
        <a
            href="{{ route('panduan.create') }}"
            class="inline-flex items-center gap-2 h-10 px-4 rounded-xl bg-primer hover:bg-[#0062C4] text-white font-semibold text-[13px] transition"
        >
            <i data-lucide="plus-circle" class="w-4 h-4 shrink-0"></i>
            <span>Tulis Panduan</span>
        </a>
    @endcan
</div>

{{-- Kartu Pencarian & Tab Filter Jenis --}}
<div class="bg-white border border-garis rounded-2xl p-5 mb-5">
    <form method="GET" action="{{ route('panduan.index') }}" class="flex flex-wrap items-center gap-3">
        @if ($jenisFilter !== '')
            <input type="hidden" name="jenis" value="{{ $jenisFilter }}">
        @endif

        <div class="relative flex-1 min-w-60">
            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-teks-redup pointer-events-none">
                <i data-lucide="search" class="w-4 h-4"></i>
            </span>
            <input
                type="text"
                name="q"
                value="{{ $kataKunci }}"
                placeholder="Cari judul atau isi panduan..."
                class="w-full h-10 pl-10 pr-3.5 rounded-xl border border-garis text-[13px] text-teks placeholder:text-teks-redup/70 focus:outline-none focus:ring-2 focus:ring-primer/25 focus:border-primer"
            >
        </div>

        <button
            type="submit"
            class="h-10 px-5 rounded-xl bg-teks hover:bg-black text-white font-semibold text-[13px] inline-flex items-center gap-1.5 transition cursor-pointer"
        >
            <i data-lucide="search" class="w-3.5 h-3.5 shrink-0"></i>
            <span>Cari</span>
        </button>

        @if ($kataKunci !== '' || $jenisFilter !== '')
            <a
                href="{{ route('panduan.index') }}"
                class="h-10 px-4 rounded-xl bg-latar hover:bg-garis/80 text-teks font-semibold text-[13px] inline-flex items-center gap-1.5 transition"
            >
                <i data-lucide="rotate-ccw" class="w-3.5 h-3.5 shrink-0"></i>
                <span>Reset</span>
            </a>
        @endif
    </form>

    <div class="mt-4 bg-latar p-1 rounded-xl inline-flex flex-wrap items-center gap-1">
        @foreach ($daftarTab as $kodeJenis => $infoTab)
            @php
                $aktif = $jenisFilter === $kodeJenis;
                $queryTab = [];
                if ($kodeJenis !== '') {
                    $queryTab['jenis'] = $kodeJenis;
                }
                if ($kataKunci !== '') {
                    $queryTab['q'] = $kataKunci;
                }
            @endphp
            <a
                href="{{ route('panduan.index', $queryTab) }}"
                class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg text-[13px] transition {{ $aktif ? 'bg-primer-muda text-primer font-semibold' : 'text-teks-redup hover:text-teks font-medium' }}"
            >
                <i data-lucide="{{ $infoTab['ikon'] }}" class="w-3.5 h-3.5 shrink-0"></i>
                <span>{{ $infoTab['label'] }} ({{ $hitunganTab[$kodeJenis] ?? 0 }})</span>
            </a>
        @endforeach
    </div>
</div>

{{-- Daftar Kartu Artikel --}}
@if ($daftarArtikel->isEmpty())
    <div class="bg-white border border-garis rounded-2xl p-12 text-center">
        <div class="w-11 h-11 rounded-full bg-latar text-teks-redup flex items-center justify-center mx-auto mb-3">
            <i data-lucide="book-open" class="w-5 h-5"></i>
        </div>
        <div class="text-[15px] font-semibold text-teks">Belum ada panduan.</div>
        <div class="text-[13px] text-teks-redup mt-1">
            Tidak ditemukan artikel yang cocok dengan filter saat ini.
        </div>
    </div>
@else
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
        @foreach ($daftarArtikel as $artikel)
            <a
                href="{{ route('panduan.show', $artikel) }}"
                class="group bg-white border border-garis hover:border-primer/40 rounded-2xl p-5 flex flex-col justify-between transition shadow-2xs hover:shadow-sm"
            >
                <div>
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $artikel->jenis->kelasBadge() }}">
                            {{ $artikel->jenis->label() }}
                        </span>

                        @if ($artikel->jenis === \App\Enums\JenisArtikel::Resep && $artikel->produk)
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-latar text-[11px] font-medium text-teks-redup">
                                <i data-lucide="coffee" class="w-3 h-3 shrink-0"></i>
                                <span>[{{ $artikel->produk->kode_produk }}] {{ $artikel->produk->nama_produk }}</span>
                            </span>
                        @endif
                    </div>

                    <h2 class="text-[16px] font-semibold text-teks group-hover:text-primer leading-snug mb-2 transition">
                        {{ $artikel->judul }}
                    </h2>

                    <p class="text-[13px] text-teks-redup line-clamp-3 leading-relaxed">
                        {{ \Illuminate\Support\Str::limit(trim(preg_replace('/[#*`_>]+/', '', $artikel->isi)), 140) }}
                    </p>
                </div>

                <div class="mt-4 pt-3.5 border-t border-garis/70 flex items-center justify-between text-[12px]">
                    <span class="inline-flex items-center gap-1.5 text-teks-redup">
                        <i data-lucide="calendar" class="w-3.5 h-3.5 shrink-0"></i>
                        <span>Diperbarui {{ \App\Support\Format::tanggalSingkat($artikel->diperbarui_pada) }}</span>
                    </span>
                    <span class="inline-flex items-center gap-1 font-semibold text-primer">
                        <span>Baca</span>
                        <i data-lucide="chevron-right" class="w-3.5 h-3.5 shrink-0"></i>
                    </span>
                </div>
            </a>
        @endforeach
    </div>
@endif
@endsection
