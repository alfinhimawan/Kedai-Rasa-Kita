@extends('layouts.app')

@section('judul', $artikel->judul)

@section('konten')
@php
    /**
     * @var \App\Models\ArtikelPengetahuan $artikel
     * @var string $isiHtml
     */
    $adalahResep = $artikel->jenis === \App\Enums\JenisArtikel::Resep;
@endphp

<div class="max-w-4xl">
    {{-- Header Navigasi & Aksi --}}
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <a
            href="{{ route('panduan.index') }}"
            class="inline-flex items-center gap-1.5 text-[14px] font-medium text-primer hover:underline"
        >
            <i data-lucide="arrow-left" class="w-4 h-4 shrink-0"></i>
            <span>Kembali ke daftar</span>
        </a>

        <div class="flex items-center gap-2">
            @can('update', $artikel)
                <a
                    href="{{ route('panduan.edit', $artikel) }}"
                    class="h-9 px-3.5 rounded-xl bg-white border border-garis hover:bg-latar text-[13px] font-semibold text-teks inline-flex items-center gap-1.5 transition"
                >
                    <i data-lucide="square-pen" class="w-3.5 h-3.5 shrink-0"></i>
                    <span>Ubah</span>
                </a>
            @endcan

            @can('delete', $artikel)
                <form
                    method="POST"
                    action="{{ route('panduan.destroy', $artikel) }}"
                    onsubmit="return confirm('Yakin ingin menghapus panduan ini? Kendala laporan yang tertaut akan dilepas tautannya.');"
                >
                    @csrf
                    @method('DELETE')
                    <button
                        type="submit"
                        class="h-9 px-3.5 rounded-xl bg-white border border-bahaya-tombol/70 hover:bg-bahaya-muda/40 text-[13px] font-semibold text-bahaya-tombol inline-flex items-center gap-1.5 transition cursor-pointer"
                    >
                        <i data-lucide="trash-2" class="w-3.5 h-3.5 shrink-0"></i>
                        <span>Hapus</span>
                    </button>
                </form>
            @endcan
        </div>
    </div>

    {{-- Kartu Artikel Utama --}}
    <article class="bg-white border border-garis rounded-2xl p-6 lg:p-8 mb-5">
        <div class="flex flex-wrap items-center gap-2.5 mb-3">
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $artikel->jenis->kelasBadge() }}">
                {{ $artikel->jenis->label() }}
            </span>

            @if ($adalahResep && $artikel->produk)
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-latar border border-garis text-[11px] font-semibold text-teks">
                    <i data-lucide="coffee" class="w-3 h-3 text-primer shrink-0"></i>
                    <span>[{{ $artikel->produk->kode_produk }}] {{ $artikel->produk->nama_produk }}</span>
                </span>
            @endif

            <span class="inline-flex items-center gap-1 text-[12px] text-teks-redup ml-auto">
                <i data-lucide="calendar" class="w-3.5 h-3.5 shrink-0"></i>
                <span>Diperbarui {{ \App\Support\Format::tanggalSingkat($artikel->diperbarui_pada) }}</span>
            </span>
        </div>

        <h1 class="text-[24px] font-bold text-teks leading-tight mb-5 pb-4 border-b border-garis">
            {{ $artikel->judul }}
        </h1>

        {{-- AB-45: Untuk artikel resep, tabel takaran dibaca langsung dari resep_bahan (satu sumber data dengan TPS) --}}
        @if ($adalahResep && $artikel->produk)
            <div class="mb-6 bg-latar/70 border border-garis rounded-xl overflow-hidden">
                <div class="px-4 py-3 border-b border-garis flex items-center justify-between bg-white/70">
                    <div class="text-[13px] font-semibold text-teks inline-flex items-center gap-2">
                        <i data-lucide="flask-conical" class="w-4 h-4 text-primer shrink-0"></i>
                        <span>Takaran Baku per 1 Porsi (Sumber: Resep Terstruktur)</span>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-primer-muda text-primer">
                        {{ $artikel->produk->resep->count() }} bahan
                    </span>
                </div>

                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-garis text-[11px] font-semibold text-teks-redup uppercase tracking-wider">
                            <th class="py-2.5 px-4">KODE</th>
                            <th class="py-2.5 px-4">NAMA BAHAN BAKU</th>
                            <th class="py-2.5 px-4 text-right">TAKARAN</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-garis/70 text-[13px] bg-white">
                        @forelse ($artikel->produk->resep as $baris)
                            <tr>
                                <td class="py-2.5 px-4 text-teks-redup font-medium">
                                    {{ $baris->bahan?->kode_bahan ?? '-' }}
                                </td>
                                <td class="py-2.5 px-4 font-semibold text-teks">
                                    {{ $baris->bahan?->nama_bahan ?? '-' }}
                                </td>
                                <td class="py-2.5 px-4 text-right font-bold text-teks">
                                    {{ \App\Support\Format::jumlah($baris->jumlah_takaran, $baris->bahan?->satuan) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="py-6 px-4 text-center text-teks-redup">
                                    Produk ini belum memiliki rincian takaran bahan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endif

        {{-- AB-46: Isi Markdown aman (html_input = escape) --}}
        <div class="konten-markdown text-[14px] text-teks leading-relaxed">
            {!! $isiHtml !!}
        </div>
    </article>
</div>
@endsection
