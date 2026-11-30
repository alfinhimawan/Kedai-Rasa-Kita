@extends('layouts.app')

@section('judul', 'Detail Transaksi ' . $transaksi->nomor_transaksi)

@section('konten')
@php
    $nilaiStatus = $transaksi->status->value;
    $kelasStatus = match ($nilaiStatus) {
        'selesai' => 'bg-sukses-muda text-sukses',
        'dibatalkan' => 'bg-bahaya-muda text-bahaya',
        default => 'bg-primer-muda text-primer',
    };

    $bolehUbahBayar = Gate::allows('ubahPembayaran', $transaksi);
    $bolehSelesai = Gate::allows('selesai', $transaksi);
    $bolehBatal = Gate::allows('batal', $transaksi);
    $bukaPanelBatal = $errors->has('alasan') || old('_aksi') === 'batal';
    $bukaPanelBayar = $errors->has('metode_bayar') || $errors->has('catatan') || old('_aksi') === 'pembayaran';
@endphp

{{-- Header Navigasi + Judul + Lencana Status + Tombol Cetak (Elemen 1) --}}
<div class="flex flex-wrap items-center justify-between gap-3 mb-5">
    <div class="flex flex-wrap items-center gap-3">
        <a
            href="{{ route('transaksi.index') }}"
            class="text-[14px] font-medium text-primer hover:underline inline-flex items-center gap-1 mr-1"
        >
            <i data-lucide="arrow-left" class="w-4 h-4 shrink-0"></i>
            <span>Daftar Transaksi</span>
        </a>
        <h1 class="text-[24px] font-bold text-teks">
            Detail Transaksi {{ $transaksi->nomor_transaksi }}
        </h1>
        <span class="inline-flex items-center px-3 py-1 rounded-full text-[12px] font-semibold {{ $kelasStatus }}">
            {{ $transaksi->status->label() }}
        </span>
    </div>

    <div class="flex items-center gap-2">
        <a
            href="{{ route('transaksi.nota', $transaksi) }}"
            class="h-9 px-3.5 rounded-xl bg-white border border-garis hover:bg-latar text-[13px] font-semibold text-teks inline-flex items-center gap-1.5 transition"
        >
            <svg data-lucide="printer" class="w-4 h-4 text-teks-redup" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 9V3a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v6"/><rect x="6" y="14" width="12" height="8" rx="1"/>
            </svg>
            <span>Cetak Nota</span>
        </a>
        <a
            href="{{ route('transaksi.order-slip', $transaksi) }}"
            class="h-9 px-3.5 rounded-xl bg-white border border-garis hover:bg-latar text-[13px] font-semibold text-teks inline-flex items-center gap-1.5 transition"
        >
            <svg data-lucide="file-text" class="w-4 h-4 text-teks-redup" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/>
            </svg>
            <span>Cetak Order Slip</span>
        </a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
    {{-- Kolom Kiri (8 kolom): Informasi, Rincian Item, Pembaruan --}}
    <div class="lg:col-span-8 space-y-5">
        {{-- Kartu Informasi Transaksi (Elemen 2) --}}
        <div class="bg-white border border-garis rounded-2xl p-6">
            <h2 class="text-[16px] font-semibold text-teks mb-4 inline-flex items-center gap-2">
                <i data-lucide="info" class="w-4.5 h-4.5 text-primer shrink-0"></i>
                <span>Informasi transaksi</span>
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-y-4 gap-x-6 text-[13px]">
                <div>
                    <div class="text-[12px] text-teks-redup mb-0.5 inline-flex items-center gap-1">
                        <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                        <span>Waktu</span>
                    </div>
                    <div class="font-semibold text-teks">{{ \App\Support\Format::tanggalWaktu($transaksi->waktu_transaksi) }}</div>
                </div>
                <div>
                    <div class="text-[12px] text-teks-redup mb-0.5 inline-flex items-center gap-1">
                        <i data-lucide="user" class="w-3.5 h-3.5"></i>
                        <span>Kasir</span>
                    </div>
                    <div class="font-semibold text-teks">{{ $transaksi->kasir?->nama ?? '-' }}</div>
                </div>
                <div>
                    <div class="text-[12px] text-teks-redup mb-0.5 inline-flex items-center gap-1">
                        <i data-lucide="{{ $transaksi->jenis_layanan->value === 'makan_di_tempat' ? 'utensils' : 'shopping-bag' }}" class="w-3.5 h-3.5"></i>
                        <span>Jenis layanan</span>
                    </div>
                    <div class="font-semibold text-teks">{{ $transaksi->jenis_layanan->label() }}</div>
                </div>
                <div>
                    <div class="text-[12px] text-teks-redup mb-0.5 inline-flex items-center gap-1">
                        <i data-lucide="{{ match ($transaksi->metode_bayar->value) { 'tunai' => 'banknote', 'qris' => 'qr-code', default => 'landmark' } }}" class="w-3.5 h-3.5"></i>
                        <span>Metode bayar</span>
                    </div>
                    <div class="font-semibold text-teks">{{ $transaksi->metode_bayar->label() }}</div>
                </div>
                <div class="sm:col-span-2">
                    <div class="text-[12px] text-teks-redup mb-0.5 inline-flex items-center gap-1">
                        <i data-lucide="message-square" class="w-3.5 h-3.5"></i>
                        <span>Catatan</span>
                    </div>
                    <div class="font-semibold text-teks">{{ $transaksi->catatan ?: '-' }}</div>
                </div>
            </div>
        </div>

        {{-- Kartu Rincian Item (Elemen 3 & 4) --}}
        <div class="bg-white border border-garis rounded-2xl p-6">
            <h2 class="text-[16px] font-semibold text-teks mb-4 inline-flex items-center gap-2">
                <i data-lucide="receipt-text" class="w-4.5 h-4.5 text-primer shrink-0"></i>
                <span>Rincian item</span>
            </h2>

            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-garis text-[11px] font-semibold text-teks-redup uppercase tracking-wider">
                        <th class="pb-2.5">ITEM</th>
                        <th class="pb-2.5 text-center w-20">QTY</th>
                        <th class="pb-2.5 text-right w-32">HARGA</th>
                        <th class="pb-2.5 text-right w-36">SUBTOTAL</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-garis/70 text-[13px]">
                    @foreach ($transaksi->detail as $baris)
                        @php
                            $subtotal = (int) $baris->jumlah * (float) $baris->harga_satuan;
                        @endphp
                        <tr>
                            <td class="py-3 font-medium text-teks">
                                {{ $baris->produk?->nama_produk ?? '-' }}
                            </td>
                            <td class="py-3 text-center text-teks">
                                {{ $baris->jumlah }}
                            </td>
                            <td class="py-3 text-right text-teks">
                                {{ \App\Support\Format::rupiah($baris->harga_satuan) }}
                            </td>
                            <td class="py-3 text-right text-teks">
                                {{ \App\Support\Format::rupiah($subtotal) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="border-t border-garis">
                        <td colspan="3" class="pt-3.5 text-[15px] font-bold text-teks">Total</td>
                        <td class="pt-3.5 text-right text-[16px] font-bold text-teks">
                            {{ \App\Support\Format::rupiah($totalTransaksi) }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        {{-- Panel Pembaruan (Elemen 6, 7, 8, 9) --}}
        @if ($nilaiStatus === 'diproses')
            @if ($bolehUbahBayar || $bolehSelesai || $bolehBatal)
                <div class="bg-white border border-garis rounded-2xl p-6">
                    <div class="flex items-baseline gap-2 mb-4">
                        <h2 class="text-[16px] font-semibold text-teks">Pembaruan</h2>
                        <span class="text-[12px] text-teks-redup">(hanya saat status Diproses)</span>
                    </div>

                    @if ($errors->any())
                        <div class="mb-4 rounded-xl bg-bahaya-muda border border-bahaya/25 px-3.5 py-3 flex items-start gap-2.5 text-bahaya text-[13px]">
                            <span class="w-4 h-4 rounded-full bg-bahaya text-white flex items-center justify-center text-[11px] font-bold shrink-0 mt-0.5">!</span>
                            <div class="space-y-1">
                                @foreach ($errors->all() as $pesan)
                                    <div>{{ $pesan }}</div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        @if ($bolehUbahBayar)
                            <button
                                type="button"
                                onclick="document.getElementById('panel-ubah-bayar').classList.toggle('hidden'); document.getElementById('panel-batal')?.classList.add('hidden');"
                                class="h-10 px-4 rounded-xl bg-white border border-garis hover:bg-latar text-teks font-semibold text-[13px] inline-flex items-center justify-center gap-2 transition cursor-pointer"
                            >
                                <svg data-lucide="square-pen" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.375 2.625a1 1 0 0 1 3 3l-9.013 9.014a2 2 0 0 1-.853.505l-2.873.84a.5.5 0 0 1-.62-.62l.84-2.873a2 2 0 0 1 .506-.852z"/>
                                </svg>
                                <span>Ubah bayar / catatan</span>
                            </button>
                        @endif

                        @if ($bolehSelesai)
                            <form method="POST" action="{{ route('transaksi.selesai', $transaksi) }}">
                                @csrf
                                @method('PATCH')
                                <button
                                    type="submit"
                                    class="w-full h-10 px-4 rounded-xl bg-primer hover:bg-[#0062C4] text-white font-semibold text-[13px] inline-flex items-center justify-center gap-2 transition cursor-pointer"
                                >
                                    <svg data-lucide="check" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M20 6 9 17l-5-5"/>
                                    </svg>
                                    <span>Tandai Selesai</span>
                                </button>
                            </form>
                        @endif

                        @if ($bolehBatal)
                            <button
                                type="button"
                                id="btn-buka-batal"
                                onclick="document.getElementById('panel-batal').classList.remove('hidden'); document.getElementById('panel-ubah-bayar')?.classList.add('hidden');"
                                class="h-10 px-4 rounded-xl bg-white border border-bahaya-tombol/70 hover:bg-bahaya-muda/40 text-bahaya-tombol font-semibold text-[13px] inline-flex items-center justify-center gap-2 transition cursor-pointer"
                            >
                                <svg data-lucide="x" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M18 6 6 18"/><path d="m6 6 12 12"/>
                                </svg>
                                <span>Batalkan Transaksi</span>
                            </button>
                        @endif
                    </div>

                    {{-- Panel Ubah Metode Bayar & Catatan (Elemen 6) --}}
                    @if ($bolehUbahBayar)
                        <div id="panel-ubah-bayar" class="{{ $bukaPanelBayar ? '' : 'hidden' }} mt-4 rounded-xl bg-latar/70 border border-garis p-4">
                            <div class="text-[13px] font-semibold text-teks mb-3">Ubah metode bayar dan catatan</div>
                            <form method="POST" action="{{ route('transaksi.pembayaran', $transaksi) }}" class="space-y-3">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="_aksi" value="pembayaran">

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label for="ubah-metode" class="block text-[12px] text-teks-redup mb-1">Metode bayar</label>
                                        <select
                                            id="ubah-metode"
                                            name="metode_bayar"
                                            class="w-full h-10 px-3 rounded-lg border border-garis bg-white text-[13px] text-teks focus:outline-none focus:ring-2 focus:ring-primer/25 focus:border-primer"
                                        >
                                            <option value="tunai" @selected(old('metode_bayar', $transaksi->metode_bayar->value) === 'tunai')>Tunai</option>
                                            <option value="qris" @selected(old('metode_bayar', $transaksi->metode_bayar->value) === 'qris')>QRIS</option>
                                            <option value="transfer" @selected(old('metode_bayar', $transaksi->metode_bayar->value) === 'transfer')>Transfer</option>
                                        </select>
                                    </div>

                                    <div>
                                        <label for="ubah-catatan" class="block text-[12px] text-teks-redup mb-1">Catatan</label>
                                        <input
                                            id="ubah-catatan"
                                            type="text"
                                            name="catatan"
                                            maxlength="255"
                                            value="{{ old('catatan', $transaksi->catatan) }}"
                                            placeholder="Catatan pesanan (opsional)..."
                                            class="w-full h-10 px-3 rounded-lg border border-garis bg-white text-[13px] text-teks focus:outline-none focus:ring-2 focus:ring-primer/25 focus:border-primer"
                                        >
                                    </div>
                                </div>

                                <div class="flex items-center justify-end gap-2 pt-1">
                                    <button
                                        type="button"
                                        onclick="document.getElementById('panel-ubah-bayar').classList.add('hidden')"
                                        class="h-9 px-4 rounded-lg bg-white border border-garis text-[13px] font-semibold text-teks cursor-pointer"
                                    >
                                        Batal
                                    </button>
                                    <button
                                        type="submit"
                                        class="h-9 px-4 rounded-lg bg-primer hover:bg-[#0062C4] text-[13px] font-semibold text-white cursor-pointer"
                                    >
                                        Simpan
                                    </button>
                                </div>
                            </form>
                        </div>
                    @endif

                    {{-- Jendela Konfirmasi Pembatalan (Elemen 9) --}}
                    @if ($bolehBatal)
                        <div id="panel-batal" class="{{ $bukaPanelBatal ? '' : 'hidden' }} mt-4 rounded-xl bg-[#FDF2F2] border border-bahaya/25 p-4">
                            <div class="text-[13px] font-semibold text-teks mb-2">
                                Jendela konfirmasi pembatalan
                            </div>
                            <form method="POST" action="{{ route('transaksi.batal', $transaksi) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="_aksi" value="batal">

                                <label for="input-alasan-batal" class="block text-[12px] text-teks-redup mb-1.5">
                                    Alasan pembatalan (wajib diisi)
                                </label>
                                <input
                                    id="input-alasan-batal"
                                    type="text"
                                    name="alasan"
                                    maxlength="255"
                                    value="{{ old('alasan') }}"
                                    placeholder="Masukkan alasan pembatalan..."
                                    class="w-full h-10 px-3.5 rounded-lg border border-garis bg-white text-[13px] text-teks focus:outline-none focus:ring-2 focus:ring-bahaya/25 focus:border-bahaya"
                                >

                                <div class="mt-3 flex flex-wrap items-center justify-between gap-3">
                                    <div class="flex items-center gap-1.5 text-[12px] text-teks-redup">
                                        <span class="w-4 h-4 rounded-full bg-teks-redup/25 text-teks-redup flex items-center justify-center text-[10px] font-bold shrink-0">i</span>
                                        <span>Stok bahan dikembalikan • status final: Dibatalkan</span>
                                    </div>

                                    <div class="flex items-center gap-2">
                                        <button
                                            type="button"
                                            onclick="document.getElementById('panel-batal').classList.add('hidden')"
                                            class="h-9 px-4 rounded-lg bg-white border border-garis text-[13px] font-semibold text-teks hover:bg-latar cursor-pointer"
                                        >
                                            Kembali
                                        </button>
                                        <button
                                            type="submit"
                                            class="h-9 px-4 rounded-lg bg-bahaya-tombol hover:bg-bahaya text-[13px] font-semibold text-white cursor-pointer"
                                        >
                                            Konfirmasi
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    @endif
                </div>
            @endif
        @else
            <div class="bg-white border border-garis rounded-2xl p-5 text-[13px] text-teks-redup">
                Transaksi berstatus <strong class="font-semibold text-teks">{{ $transaksi->status->label() }}</strong> bersifat final dan tidak dapat diubah.
            </div>
        @endif
    </div>

    {{-- Kolom Kanan (4 kolom): Riwayat Status & Kotak Aturan (Elemen 5) --}}
    <div class="lg:col-span-4 space-y-5">
        <div class="bg-white border border-garis rounded-2xl p-6">
            <h2 class="text-[16px] font-semibold text-teks mb-5 inline-flex items-center gap-2">
                <i data-lucide="history" class="w-4.5 h-4.5 text-primer shrink-0"></i>
                <span>Riwayat status</span>
            </h2>

            <div class="relative pl-6 space-y-6">
                @foreach ($transaksi->logStatus as $index => $log)
                    @php
                        $statusLog = $log->status_baru->value;
                        $warnaTitik = match ($statusLog) {
                            'selesai' => 'bg-sukses',
                            'dibatalkan' => 'bg-bahaya-tombol',
                            default => 'bg-primer',
                        };
                        $adaBerikutnya = ! $loop->last || $nilaiStatus === 'diproses';
                    @endphp
                    <div class="relative">
                        @if ($adaBerikutnya)
                            <span class="absolute -left-4.75 top-4 -bottom-6.5 w-px bg-garis"></span>
                        @endif
                        <span class="absolute -left-5.75 top-1 w-2.5 h-2.5 rounded-full {{ $warnaTitik }}"></span>

                        <div class="text-[13px] font-semibold text-teks">
                            {{ $log->status_baru->label() }}
                        </div>
                        <div class="text-[12px] text-teks-redup mt-0.5">
                            {{ \App\Support\Format::tanggalWaktu($log->waktu_perubahan) }} • {{ $log->pengguna?->nama ?? '-' }}
                        </div>
                        @if ($log->keterangan)
                            <div class="mt-1.5 text-[12px] text-bahaya bg-bahaya-muda/70 border border-bahaya/20 rounded-lg px-2.5 py-1.5">
                                Alasan: {{ $log->keterangan }}
                            </div>
                        @endif
                    </div>
                @endforeach

                @if ($nilaiStatus === 'diproses')
                    <div class="relative">
                        <span class="absolute -left-5.75 top-1 w-2.5 h-2.5 rounded-full border-2 border-teks-redup/50 bg-white"></span>
                        <div class="text-[13px] font-semibold text-teks-redup">
                            Selesai / Dibatalkan
                        </div>
                        <div class="text-[12px] text-teks-redup/80 mt-0.5">
                            Menunggu pembaruan status
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- Kotak Aturan Sistem --}}
        <div class="bg-white border border-garis rounded-xl p-4 text-[12px] text-teks-redup leading-relaxed">
            <strong class="font-semibold text-teks">Aturan Sistem (KF16):</strong>
            Pembatalan wajib menyertakan alasan, mengembalikan saldo stok sesuai resep, dan bersifat final.
        </div>
    </div>
</div>
@endsection
