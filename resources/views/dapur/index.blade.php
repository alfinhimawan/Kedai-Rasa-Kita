@extends('layouts.app')

@section('judul', 'Antrean Order Slip Dapur')

@section('konten')
@php
    $daftarTab = [
        '' => ['label' => 'Semua Aktif', 'ikon' => 'layers'],
        'makan_di_tempat' => ['label' => 'Makan di tempat', 'ikon' => 'utensils'],
        'bawa_pulang' => ['label' => 'Bawa pulang', 'ikon' => 'shopping-bag'],
    ];
@endphp

{{-- Header & Tab Layanan --}}
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <h1 class="text-[24px] font-bold text-teks">Antrean Order Slip Dapur</h1>

    <div class="bg-[#E8E8ED] p-1 rounded-xl inline-flex flex-wrap items-center gap-1">
        @foreach ($daftarTab as $kodeLayanan => $infoTab)
            @php
                $aktif = $layananFilter === $kodeLayanan;
            @endphp
            <a
                href="{{ route('dapur.index', $kodeLayanan !== '' ? ['layanan' => $kodeLayanan] : []) }}"
                class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg text-[13px] transition {{ $aktif ? 'bg-white text-teks font-semibold shadow-xs' : 'text-teks-redup hover:text-teks font-medium' }}"
            >
                <i data-lucide="{{ $infoTab['ikon'] }}" class="w-3.5 h-3.5 shrink-0"></i>
                <span>{{ $infoTab['label'] }} ({{ $hitunganTab[$kodeLayanan] ?? 0 }})</span>
            </a>
        @endforeach
    </div>
</div>

{{-- Grid Kartu Antrean Pesanan --}}
@if ($daftarPesanan->isEmpty())
    <div class="bg-white border border-garis rounded-2xl p-12 text-center text-[14px] text-teks-redup">
        Tidak ada antrean pesanan yang sedang diproses.
    </div>
@else
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
        @foreach ($daftarPesanan as $pesanan)
            <div class="bg-white border border-garis rounded-2xl p-5 flex flex-col justify-between min-h-95">
                <div>
                    {{-- Header Kartu --}}
                    <div class="flex items-center justify-between gap-2 mb-1">
                        <span class="text-[16px] font-bold text-teks">
                            {{ $pesanan->nomor_transaksi }}
                        </span>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-primer-muda text-primer">
                            {{ $pesanan->status->label() }}
                        </span>
                    </div>

                    <div class="text-[12px] text-teks-redup mb-4">
                        {{ $pesanan->jenis_layanan->label() }} • {{ \App\Support\Format::jamWib($pesanan->waktu_transaksi) }} • {{ $pesanan->kasir?->nama ?? '-' }}
                    </div>

                    {{-- Daftar Item Pesanan --}}
                    <div class="divide-y divide-garis/70 border-t border-garis/70">
                        @foreach ($pesanan->detail as $item)
                            <div class="py-3 flex items-center justify-between gap-2 text-[14px]">
                                <span class="font-semibold text-teks">
                                    {{ $item->jumlah }}× {{ $item->produk?->nama_produk ?? '-' }}
                                </span>
                                @if ($item->id_produk)
                                    @php
                                        $artikelResep = $item->produk?->artikelPengetahuan?->firstWhere('jenis', \App\Enums\JenisArtikel::Resep);
                                    @endphp
                                    <a
                                        href="{{ $artikelResep ? route('panduan.show', $artikelResep) : route('resep.show', $item->id_produk) }}"
                                        class="inline-flex items-center gap-1 text-[12px] font-semibold text-primer hover:underline shrink-0"
                                    >
                                        <i data-lucide="{{ $artikelResep ? 'book-open' : 'flask-conical' }}" class="w-3.5 h-3.5 shrink-0"></i>
                                        <span>Lihat Resep</span>
                                    </a>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="mt-6 space-y-3">
                    {{-- Kotak Catatan --}}
                    <div class="bg-latar rounded-xl px-3.5 py-2.5 text-[12px] text-teks flex items-start gap-2">
                        <i data-lucide="message-square" class="w-3.5 h-3.5 text-teks-redup shrink-0 mt-0.5"></i>
                        <div><strong class="font-semibold">Catatan:</strong> {{ $pesanan->catatan ?: '-' }}</div>
                    </div>

                    {{-- Tombol Tandai Selesai --}}
                    <form method="POST" action="{{ route('transaksi.selesai', $pesanan) }}">
                        @csrf
                        @method('PATCH')
                        <button
                            type="submit"
                            class="w-full h-10 rounded-xl bg-primer hover:bg-[#0062C4] text-white font-semibold text-[13px] inline-flex items-center justify-center gap-2 transition cursor-pointer"
                        >
                            <i data-lucide="check-circle-2" class="w-4 h-4 shrink-0"></i>
                            <span>Tandai Selesai</span>
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
@endif

{{-- Catatan kaki --}}
<div class="mt-5 flex items-center gap-2 text-[12px] text-teks-redup">
    <i data-lucide="info" class="w-4 h-4 text-teks-redup shrink-0"></i>
    <span>Catatan Sistem (TR3): Mengubah status ke Selesai mencatat log status otomatis dan bersifat final tanpa mengubah saldo stok.</span>
</div>
@endsection
