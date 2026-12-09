@extends('layouts.app')

@section('judul', 'Order Slip Dapur ' . $transaksi->nomor_transaksi)

@section('konten')
<style>
@media print {
    header, aside, .sembunyi-cetak {
        display: none !important;
    }
    main {
        padding: 0 !important;
    }
    body {
        background: #ffffff !important;
    }
}
</style>

{{-- Baris Navigasi & Tombol Cetak --}}
<div class="sembunyi-cetak max-w-95 mx-auto mb-5 flex items-center justify-between gap-3">
    @if (auth()->user()?->peran?->value === 'staf_dapur')
        <a
            href="{{ route('dapur.index') }}"
            class="text-[13px] font-medium text-primer hover:underline"
        >
            ‹ Antrean Dapur
        </a>
    @else
        <a
            href="{{ route('transaksi.show', $transaksi) }}"
            class="text-[13px] font-medium text-primer hover:underline"
        >
            ‹ Detail Transaksi
        </a>
    @endif

    <button
        type="button"
        onclick="window.print()"
        class="h-9 px-4 rounded-xl bg-primer hover:bg-[#0062C4] text-white font-semibold text-[13px] inline-flex items-center gap-1.5 transition cursor-pointer"
    >
        <svg data-lucide="printer" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 9V3a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v6"/><rect x="6" y="14" width="12" height="8" rx="1"/>
        </svg>
        <span>Cetak Order Slip</span>
    </button>
</div>

{{-- Lembar Order Slip Dapur (DP2) — Tanpa Harga --}}
<div class="max-w-95 mx-auto bg-white border border-garis rounded-2xl p-6 shadow-xs">
    <div class="border-b border-dashed border-garis pb-4 mb-4">
        <div class="flex items-center justify-between gap-2">
            <span class="text-[11px] font-semibold uppercase tracking-wider text-teks-redup">
                ORDER SLIP DAPUR (DP2)
            </span>
            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-primer-muda text-primer">
                {{ $transaksi->status->label() }}
            </span>
        </div>
        <div class="text-[22px] font-extrabold text-teks mt-1">
            {{ $transaksi->nomor_transaksi }}
        </div>
        <div class="text-[13px] font-semibold text-primer mt-0.5">
            {{ $transaksi->jenis_layanan->label() }}
        </div>
    </div>

    <div class="space-y-1.5 text-[12px] border-b border-dashed border-garis pb-4 mb-4">
        <div class="flex justify-between">
            <span class="text-teks-redup">Waktu Pesanan</span>
            <span class="font-medium text-teks">{{ \App\Support\Format::tanggalWaktu($transaksi->waktu_transaksi) }}</span>
        </div>
        <div class="flex justify-between">
            <span class="text-teks-redup">Kasir Pencatat</span>
            <span class="font-medium text-teks">{{ $transaksi->kasir?->nama ?? '-' }}</span>
        </div>
    </div>

    {{-- Daftar Item dan Jumlah (Tanpa Harga) --}}
    <div class="mb-4">
        <div class="text-[11px] font-semibold text-teks-redup uppercase tracking-wider mb-2">
            DAFTAR PESANAN
        </div>
        <div class="divide-y divide-garis/70 border-t border-b border-garis">
            @foreach ($transaksi->detail as $item)
                @php
                    $artikelResep = $item->produk?->artikelPengetahuan?->firstWhere('jenis', \App\Enums\JenisArtikel::Resep);
                @endphp
                <div class="py-3 flex items-center justify-between gap-2 text-[15px]">
                    <span class="font-bold text-teks">
                        {{ $item->jumlah }}× {{ $item->produk?->nama_produk ?? '-' }}
                    </span>
                    <div class="flex items-center gap-2 shrink-0">
                        <span class="text-[12px] text-teks-redup">
                            {{ $item->produk?->kode_produk }}
                        </span>
                        @if ($item->id_produk)
                            <a
                                href="{{ $artikelResep ? route('panduan.show', $artikelResep) : route('resep.show', $item->id_produk) }}"
                                class="sembunyi-cetak inline-flex items-center gap-1 text-[11px] font-semibold text-primer hover:underline"
                            >
                                <i data-lucide="book-open" class="w-3 h-3 shrink-0"></i>
                                <span>Lihat Resep</span>
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Catatan Pesanan --}}
    <div class="bg-latar rounded-xl p-3.5 text-[12px] text-teks">
        <div class="text-[11px] font-semibold text-teks-redup uppercase tracking-wider mb-1">
            CATATAN PESANAN
        </div>
        <div class="font-medium">
            {{ $transaksi->catatan ?: '-' }}
        </div>
    </div>
</div>
@endsection
