@extends('layouts.app')

@section('judul', 'Nota Pembayaran ' . $transaksi->nomor_transaksi)

@section('konten')
@php
    $dibatalkan = $transaksi->status->value === 'dibatalkan';
@endphp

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
    <a
        href="{{ route('transaksi.show', $transaksi) }}"
        class="text-[13px] font-medium text-primer hover:underline"
    >
        ‹ Detail Transaksi
    </a>

    @if (! $dibatalkan)
        <button
            type="button"
            onclick="window.print()"
            class="h-9 px-4 rounded-xl bg-primer hover:bg-[#0062C4] text-white font-semibold text-[13px] inline-flex items-center gap-1.5 transition cursor-pointer"
        >
            <svg data-lucide="printer" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 9V3a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v6"/><rect x="6" y="14" width="12" height="8" rx="1"/>
            </svg>
            <span>Cetak Nota</span>
        </button>
    @endif
</div>

{{-- Struk Nota ±80 mm --}}
<div class="max-w-95 mx-auto bg-white border border-garis rounded-2xl p-6 shadow-xs relative overflow-hidden">
    @if ($dibatalkan)
        <div class="mb-4 rounded-xl bg-bahaya-muda border-2 border-bahaya px-4 py-2.5 text-center">
            <div class="text-[18px] font-extrabold tracking-widest text-bahaya">DIBATALKAN</div>
            <div class="text-[11px] text-bahaya mt-0.5">
                Transaksi ini telah dibatalkan dan bukan bukti pembayaran yang sah.
            </div>
        </div>
    @endif

    <div class="text-center border-b border-dashed border-garis pb-4 mb-4">
        <div class="text-[18px] font-bold text-teks">Kedai Rasa Kita</div>
        <div class="text-[11px] text-teks-redup mt-0.5">
            Nota Pembayaran Pelanggan (DP1)
        </div>
    </div>

    <div class="space-y-1.5 text-[12px] border-b border-dashed border-garis pb-4 mb-4">
        <div class="flex justify-between">
            <span class="text-teks-redup">No. Transaksi</span>
            <span class="font-semibold text-teks">{{ $transaksi->nomor_transaksi }}</span>
        </div>
        <div class="flex justify-between">
            <span class="text-teks-redup">Waktu</span>
            <span class="text-teks">{{ \App\Support\Format::tanggalWaktu($transaksi->waktu_transaksi) }}</span>
        </div>
        <div class="flex justify-between">
            <span class="text-teks-redup">Kasir</span>
            <span class="text-teks">{{ $transaksi->kasir?->nama ?? '-' }}</span>
        </div>
        <div class="flex justify-between">
            <span class="text-teks-redup">Jenis Layanan</span>
            <span class="text-teks">{{ $transaksi->jenis_layanan->label() }}</span>
        </div>
        <div class="flex justify-between">
            <span class="text-teks-redup">Metode Bayar</span>
            <span class="font-semibold text-teks">{{ $transaksi->metode_bayar->label() }}</span>
        </div>
        <div class="flex justify-between">
            <span class="text-teks-redup">Status</span>
            <span class="font-semibold {{ $dibatalkan ? 'text-bahaya' : 'text-teks' }}">
                {{ $transaksi->status->label() }}
            </span>
        </div>
    </div>

    {{-- Daftar Item --}}
    <div class="space-y-2.5 text-[12px] border-b border-dashed border-garis pb-4 mb-4">
        @foreach ($transaksi->detail as $item)
            @php
                $sub = (int) $item->jumlah * (float) $item->harga_satuan;
            @endphp
            <div>
                <div class="font-semibold text-teks">
                    {{ $item->produk?->nama_produk ?? '-' }}
                </div>
                <div class="flex justify-between text-teks-redup mt-0.5">
                    <span>{{ $item->jumlah }} × {{ \App\Support\Format::rupiah($item->harga_satuan) }}</span>
                    <span class="font-medium text-teks">{{ \App\Support\Format::rupiah($sub) }}</span>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Total --}}
    <div class="flex items-center justify-between text-[15px] font-bold text-teks pb-4 border-b border-dashed border-garis mb-4">
        <span>Total</span>
        <span>{{ \App\Support\Format::rupiah($totalTransaksi) }}</span>
    </div>

    @if ($transaksi->catatan)
        <div class="text-[11px] text-teks-redup mb-4">
            <strong class="text-teks">Catatan:</strong> {{ $transaksi->catatan }}
        </div>
    @endif

    <div class="text-center text-[11px] text-teks-redup">
        Terima kasih atas kunjungan Anda.
    </div>
</div>
@endsection
