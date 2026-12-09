@extends('layouts.app')

@section('judul', 'Transaksi Penjualan Baru')

@section('konten')
@php
    $katalogJson = $daftarProduk->mapWithKeys(fn ($p) => [
        $p->id_produk => [
            'id_produk' => $p->id_produk,
            'kode_produk' => $p->kode_produk,
            'nama_produk' => $p->nama_produk,
            'harga_jual' => (float) $p->harga_jual,
        ],
    ]);

    $keranjangAwal = old('items', []);
    $layananAwal = old('jenis_layanan', 'makan_di_tempat');
    $metodeAwal = old('metode_bayar', 'qris');
@endphp

{{-- Header judul + nomor perkiraan (Elemen 2) --}}
<div class="flex flex-wrap items-center gap-3 mb-5">
    <h1 class="text-[24px] font-bold text-teks">Transaksi Penjualan Baru</h1>
    <span class="px-3 py-1 rounded-full bg-[#E8E8ED] text-teks-redup text-[12px] font-medium">
        {{ $nomorPerkiraan }}
    </span>
</div>

<form
    id="form-transaksi-baru"
    method="POST"
    action="{{ route('transaksi.store') }}"
    data-katalog='@json($katalogJson)'
    data-keranjang-awal='@json($keranjangAwal)'
>
    @csrf
    <input type="hidden" name="jenis_layanan" id="input-jenis-layanan" value="{{ $layananAwal }}">
    <input type="hidden" name="metode_bayar" id="input-metode-bayar" value="{{ $metodeAwal }}">
    <div id="input-keranjang-hidden"></div>

    {{-- Baris Pilihan Jenis Layanan & Metode Bayar (Elemen 3 & 4) --}}
    <div class="bg-white border border-garis rounded-2xl p-5 mb-5 flex flex-wrap items-center gap-8">
        <div>
            <div class="text-[11px] font-semibold text-teks-redup uppercase tracking-wider mb-2">
                JENIS LAYANAN
            </div>
            <div class="bg-latar p-1 rounded-xl inline-flex items-center gap-1">
                <button type="button" data-layanan="makan_di_tempat" class="inline-flex items-center gap-1.5">
                    <i data-lucide="utensils" class="w-3.5 h-3.5 shrink-0"></i>
                    <span>Makan di tempat</span>
                </button>
                <button type="button" data-layanan="bawa_pulang" class="inline-flex items-center gap-1.5">
                    <i data-lucide="shopping-bag" class="w-3.5 h-3.5 shrink-0"></i>
                    <span>Bawa pulang</span>
                </button>
            </div>
        </div>

        <div>
            <div class="text-[11px] font-semibold text-teks-redup uppercase tracking-wider mb-2">
                METODE BAYAR
            </div>
            <div class="bg-latar p-1 rounded-xl inline-flex items-center gap-1">
                <button type="button" data-metode="tunai" class="inline-flex items-center gap-1.5">
                    <i data-lucide="banknote" class="w-3.5 h-3.5 shrink-0"></i>
                    <span>Tunai</span>
                </button>
                <button type="button" data-metode="qris" class="inline-flex items-center gap-1.5">
                    <i data-lucide="qr-code" class="w-3.5 h-3.5 shrink-0"></i>
                    <span>QRIS</span>
                </button>
                <button type="button" data-metode="transfer" class="inline-flex items-center gap-1.5">
                    <i data-lucide="landmark" class="w-3.5 h-3.5 shrink-0"></i>
                    <span>Transfer</span>
                </button>
            </div>
        </div>
    </div>

    {{-- Grid 2 Kolom: Pilih Produk (kiri) & Rincian Pesanan (kanan) --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        {{-- Kolom Kiri: Pilih Produk (Elemen 5 & 6) --}}
        <div class="lg:col-span-7 bg-white border border-garis rounded-2xl p-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                <h2 class="text-[17px] font-semibold text-teks inline-flex items-center gap-2">
                    <i data-lucide="coffee" class="w-4.5 h-4.5 text-primer shrink-0"></i>
                    <span>Pilih produk</span>
                </h2>
                <div class="relative w-full sm:w-64">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-teks-redup pointer-events-none">
                        <i data-lucide="search" class="w-4 h-4"></i>
                    </span>
                    <input
                        type="text"
                        id="cari-produk"
                        placeholder="Cari produk atau kategori..."
                        class="w-full h-9 pl-9 pr-3 rounded-xl border border-garis text-[13px] text-teks placeholder:text-teks-redup/70 focus:outline-none focus:ring-2 focus:ring-primer/25 focus:border-primer"
                    >
                </div>
            </div>

            {{-- Chip filter kategori --}}
            <div class="flex flex-wrap items-center gap-2 mb-4">
                <button
                    type="button"
                    data-chip-kategori="Semua"
                    class="px-3.5 py-1.5 rounded-full text-[12px] font-semibold bg-primer text-white border border-primer transition cursor-pointer"
                >
                    Semua
                </button>
                @foreach ($daftarKategori as $kat)
                    <button
                        type="button"
                        data-chip-kategori="{{ $kat->nama_kategori }}"
                        class="px-3.5 py-1.5 rounded-full text-[12px] font-medium bg-latar/70 text-teks border border-garis hover:bg-latar transition cursor-pointer"
                    >
                        {{ $kat->nama_kategori }}
                    </button>
                @endforeach
            </div>

            {{-- Daftar kartu produk --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                @foreach ($daftarProduk as $produk)
                    @php
                        $infoStok = $ketersediaan[$produk->id_produk] ?? ['status' => 'tersedia', 'label' => 'Tersedia'];
                        $habis = $infoStok['status'] === 'habis';
                        $kelasLencana = match ($infoStok['status']) {
                            'habis' => 'bg-bahaya-muda text-bahaya',
                            'menipis' => 'bg-peringatan-muda text-peringatan',
                            default => 'bg-sukses-muda text-sukses',
                        };
                    @endphp
                    <div
                        data-kartu-produk
                        data-nama="{{ $produk->nama_produk }}"
                        data-kode="{{ $produk->kode_produk }}"
                        data-kategori="{{ $produk->kategori?->nama_kategori }}"
                        class="border border-garis rounded-xl p-4 flex flex-col justify-between bg-white {{ $habis ? 'opacity-70' : '' }}"
                    >
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-1">
                                <span class="text-[11px] font-medium text-teks-redup">{{ $produk->kode_produk }}</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $kelasLencana }}">
                                    {{ $infoStok['label'] }}
                                </span>
                            </div>
                            <div class="text-[15px] font-semibold text-teks leading-snug">
                                {{ $produk->nama_produk }}
                            </div>
                            <div class="text-[13px] text-teks mt-0.5 mb-3">
                                {{ \App\Support\Format::rupiah($produk->harga_jual) }}
                            </div>
                        </div>

                        @if ($habis)
                            <button
                                type="button"
                                disabled
                                class="w-full h-8 rounded-lg bg-garis text-teks-redup text-[12px] font-semibold inline-flex items-center justify-center gap-1 cursor-not-allowed"
                            >
                                <i data-lucide="ban" class="w-3.5 h-3.5 shrink-0"></i>
                                <span>Habis</span>
                            </button>
                        @else
                            <button
                                type="button"
                                data-id-produk="{{ $produk->id_produk }}"
                                class="btn-tambah-produk w-full h-8 rounded-lg bg-primer hover:bg-[#0062C4] text-white text-[12px] font-semibold inline-flex items-center justify-center gap-1 transition cursor-pointer"
                            >
                                <i data-lucide="plus" class="w-3.5 h-3.5 shrink-0"></i>
                                <span>Tambah</span>
                            </button>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Kolom Kanan: Rincian Pesanan (Elemen 7, 8, 9, 10) --}}
        <div class="lg:col-span-5 bg-white border border-garis rounded-2xl p-5">
            <h2 class="text-[17px] font-semibold text-teks mb-4 inline-flex items-center gap-2">
                <i data-lucide="receipt-text" class="w-4.5 h-4.5 text-primer shrink-0"></i>
                <span>Rincian pesanan</span>
            </h2>

            <div class="flex items-center justify-between text-[11px] font-semibold text-teks-redup uppercase tracking-wider pb-2 border-b border-garis">
                <span class="flex-1">PRODUK</span>
                <span class="w-24 text-center">JML</span>
                <span class="w-28 text-right pr-5">SUBTOTAL</span>
            </div>

            <div id="daftar-keranjang" class="divide-y divide-garis/60"></div>

            {{-- Kotak Total (Elemen 8) --}}
            <div class="bg-latar rounded-xl px-4 py-3.5 mt-4 flex items-center justify-between">
                <span class="text-[14px] font-semibold text-teks">Total</span>
                <span id="total-pesanan" class="text-[22px] font-bold text-teks">Rp0</span>
            </div>

            {{-- Catatan Pesanan --}}
            <div class="mt-3.5">
                <input
                    type="text"
                    name="catatan"
                    id="catatan-pesanan"
                    value="{{ old('catatan') }}"
                    maxlength="255"
                    placeholder="Catatan pesanan (opsional)..."
                    class="w-full h-10 px-3.5 rounded-xl border border-garis text-[13px] text-teks placeholder:text-teks-redup/70 focus:outline-none focus:ring-2 focus:ring-primer/25 focus:border-primer"
                >
            </div>

            {{-- Area Pesan Galat (Elemen 10) & Tautan Panduan (AB-48) --}}
            @if ($errors->any())
                <div class="mt-3.5 rounded-xl bg-bahaya-muda border border-bahaya/25 px-3.5 py-3 flex items-start gap-2.5 text-bahaya text-[13px]">
                    <i data-lucide="alert-circle" class="w-4 h-4 text-bahaya shrink-0 mt-0.5"></i>
                    <div class="space-y-1.5 flex-1">
                        @foreach ($errors->all() as $pesan)
                            <div>{{ $pesan }}</div>
                        @endforeach

                        @if ($errors->has('stok') && ! empty($panduanStokKurang))
                            <div class="pt-1.5 border-t border-bahaya/20">
                                <a
                                    href="{{ route('panduan.show', $panduanStokKurang) }}"
                                    target="_blank"
                                    rel="noopener"
                                    class="inline-flex items-center gap-1.5 font-semibold text-primer hover:underline"
                                >
                                    <i data-lucide="book-open" class="w-3.5 h-3.5 shrink-0"></i>
                                    <span>Lihat panduan: {{ $panduanStokKurang->judul }}</span>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            {{-- Tombol Batal & Simpan (Elemen 9) --}}
            <div class="mt-4 flex items-center justify-end gap-2.5">
                <button
                    type="button"
                    id="btn-batal-pesanan"
                    class="h-10 px-4 rounded-xl bg-latar hover:bg-garis/80 text-teks font-semibold text-[13px] inline-flex items-center gap-1.5 transition cursor-pointer"
                >
                    <i data-lucide="rotate-ccw" class="w-3.5 h-3.5 shrink-0"></i>
                    <span>Batal</span>
                </button>
                <button
                    type="submit"
                    class="h-10 px-5 rounded-xl bg-primer hover:bg-[#0062C4] text-white font-semibold text-[13px] inline-flex items-center gap-1.5 transition cursor-pointer"
                >
                    <i data-lucide="check" class="w-4 h-4 shrink-0"></i>
                    <span>Simpan Transaksi</span>
                </button>
            </div>
        </div>
    </div>

    {{-- Catatan kaki --}}
    <div class="mt-4 flex items-center gap-2 text-[12px] text-teks-redup">
        <i data-lucide="info" class="w-4 h-4 text-teks-redup shrink-0"></i>
        <span>Setelah disimpan: status = Diproses, stok bahan berkurang menurut resep, nota dan order slip tersedia.</span>
    </div>
</form>
@endsection
