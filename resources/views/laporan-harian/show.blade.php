@extends('layouts.app')

@section('judul', 'Laporan Harian ' . \App\Support\Format::tanggalSingkat($laporan->tanggal))

@section('konten')
@php
    $status = $laporan->status;
@endphp

<style>
    @media print {
        @page {
            size: A4;
            margin: 14mm;
        }
        body {
            background: #ffffff !important;
        }
        .area-cetak-kartu {
            break-inside: avoid;
            box-shadow: none !important;
        }
    }
</style>

{{-- Header & Navigasi --}}
<div class="flex flex-wrap items-center justify-between gap-4 mb-5 print:mb-4">
    <div>
        <div class="print:hidden mb-2">
            <a
                href="{{ route('laporan-harian.index') }}"
                class="inline-flex items-center gap-1.5 text-[12.5px] font-semibold text-teks-redup hover:text-primer transition"
            >
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                <span>Kembali ke Daftar Laporan Harian</span>
            </a>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <h1 class="text-[24px] font-bold text-teks">
                Laporan Harian — {{ \App\Support\Format::tanggalSidebar($laporan->tanggal) }}
            </h1>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-[12px] font-semibold {{ $status->kelasBadge() }}">
                {{ $status->label() }}
            </span>
        </div>
        <div class="text-[12.5px] text-teks-redup mt-1 flex flex-wrap items-center gap-x-4 gap-y-1">
            <span class="inline-flex items-center gap-1.5">
                <i data-lucide="user" class="w-3.5 h-3.5"></i>
                <span>Dibuat oleh: <strong class="text-teks">{{ $laporan->pembuat?->nama ?? '-' }}</strong></span>
            </span>
            @if ($laporan->peninjau)
                <span class="inline-flex items-center gap-1.5">
                    <i data-lucide="user-check" class="w-3.5 h-3.5 text-sukses"></i>
                    <span>Ditinjau oleh: <strong class="text-teks">{{ $laporan->peninjau->nama }}</strong></span>
                </span>
            @endif
        </div>
    </div>

    <div class="flex items-center gap-2.5 print:hidden">
        <button
            type="button"
            onclick="window.print()"
            class="inline-flex items-center gap-2 h-10 px-4 rounded-xl bg-white border border-garis hover:bg-latar text-teks text-[13px] font-semibold transition cursor-pointer"
        >
            <i data-lucide="printer" class="w-4 h-4"></i>
            <span>Cetak</span>
        </button>

        @if ($bisaKirim)
            <form
                method="POST"
                action="{{ route('laporan-harian.kirim', $laporan) }}"
                onsubmit="return confirm('Kirim laporan harian ini ke manajer? Setelah dikirim, kendala tidak dapat diubah.');"
            >
                @csrf
                @method('PATCH')
                <button
                    type="submit"
                    class="inline-flex items-center gap-2 h-10 px-4 rounded-xl bg-primer hover:bg-primer-hover text-white text-[13px] font-semibold shadow-xs transition cursor-pointer"
                >
                    <i data-lucide="send" class="w-4 h-4"></i>
                    <span>Kirim Laporan</span>
                </button>
            </form>
        @endif
    </div>
</div>

{{-- Kartu Ringkasan Otomatis (AB-54) --}}
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-5">
    <div class="area-cetak-kartu bg-white border border-garis rounded-2xl p-5">
        <div class="text-[12.5px] text-teks-redup mb-1 inline-flex items-center gap-1.5">
            <i data-lucide="receipt" class="w-4 h-4 text-primer shrink-0"></i>
            <span>Jumlah transaksi</span>
        </div>
        <div class="text-[24px] font-bold text-teks leading-tight">
            {{ $ringkasan['jumlah_transaksi'] }} transaksi
        </div>
        <div class="text-[11.5px] text-teks-redup mt-1">
            Tidak termasuk dibatalkan
        </div>
    </div>

    <div class="area-cetak-kartu bg-white border border-garis rounded-2xl p-5">
        <div class="text-[12.5px] text-teks-redup mb-1 inline-flex items-center gap-1.5">
            <i data-lucide="wallet" class="w-4 h-4 text-sukses shrink-0"></i>
            <span>Pendapatan harian</span>
        </div>
        <div class="text-[24px] font-bold text-teks leading-tight">
            {{ \App\Support\Format::rupiah($ringkasan['pendapatan']) }}
        </div>
        <div class="text-[11.5px] text-teks-redup mt-1">
            Sinkron dengan LM1 Dashboard
        </div>
    </div>

    <div class="area-cetak-kartu bg-white border border-garis rounded-2xl p-5">
        <div class="text-[12.5px] text-teks-redup mb-1 inline-flex items-center gap-1.5">
            <i data-lucide="x-circle" class="w-4 h-4 text-bahaya shrink-0"></i>
            <span>Transaksi dibatalkan</span>
        </div>
        <div class="text-[24px] font-bold text-teks leading-tight">
            {{ $ringkasan['jumlah_dibatalkan'] }} transaksi
        </div>
        <div class="text-[11.5px] text-teks-redup mt-1">
            Pada tanggal laporan
        </div>
    </div>

    <div class="area-cetak-kartu bg-white border border-garis rounded-2xl p-5">
        <div class="text-[12.5px] text-teks-redup mb-1 inline-flex items-center gap-1.5">
            <i data-lucide="alert-triangle" class="w-4 h-4 {{ $ringkasan['jumlah_bahan_menipis'] > 0 ? 'text-bahaya' : 'text-sukses' }} shrink-0"></i>
            <span>Bahan berstatus Menipis</span>
        </div>
        <div class="text-[24px] font-bold {{ $ringkasan['jumlah_bahan_menipis'] > 0 ? 'text-bahaya' : 'text-teks' }} leading-tight">
            {{ $ringkasan['jumlah_bahan_menipis'] }} bahan
        </div>
        <div class="text-[11.5px] text-teks-redup mt-1">
            Kondisi stok saat ini
        </div>
    </div>
</div>

{{-- Rincian Metode Bayar & 3 Produk Terlaris --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-5">
    <div class="area-cetak-kartu bg-white border border-garis rounded-2xl p-5">
        <h2 class="text-[15.5px] font-semibold text-teks mb-3 inline-flex items-center gap-2">
            <i data-lucide="credit-card" class="w-4 h-4 text-primer shrink-0"></i>
            <span>Rincian per Metode Bayar</span>
        </h2>

        <table class="w-full text-left border-collapse text-[13px]">
            <thead>
                <tr class="border-b border-garis text-[11px] font-semibold uppercase tracking-wider text-teks-redup">
                    <th class="pb-2">Metode</th>
                    <th class="pb-2 text-center">Transaksi</th>
                    <th class="pb-2 text-right">Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-garis/70">
                @foreach ($ringkasan['rincian_metode'] as $metode)
                    <tr>
                        <td class="py-2.5 font-medium text-teks">{{ $metode['label'] }}</td>
                        <td class="py-2.5 text-center text-teks-redup">{{ $metode['jumlah_transaksi'] }}</td>
                        <td class="py-2.5 text-right font-semibold text-teks">
                            {{ \App\Support\Format::rupiah($metode['total']) }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="area-cetak-kartu bg-white border border-garis rounded-2xl p-5">
        <h2 class="text-[15.5px] font-semibold text-teks mb-3 inline-flex items-center gap-2">
            <i data-lucide="award" class="w-4 h-4 text-primer shrink-0"></i>
            <span>3 Produk Terlaris</span>
        </h2>

        @if ($ringkasan['produk_terlaris']->isEmpty())
            <div class="py-6 text-center text-[13px] text-teks-redup">
                Belum ada produk terjual pada tanggal ini.
            </div>
        @else
            <table class="w-full text-left border-collapse text-[13px]">
                <thead>
                    <tr class="border-b border-garis text-[11px] font-semibold uppercase tracking-wider text-teks-redup">
                        <th class="pb-2 w-8">#</th>
                        <th class="pb-2">Produk</th>
                        <th class="pb-2 text-right">Terjual</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-garis/70">
                    @foreach ($ringkasan['produk_terlaris'] as $idx => $prod)
                        <tr>
                            <td class="py-2.5 text-teks-redup font-medium">{{ $idx + 1 }}</td>
                            <td class="py-2.5 font-medium text-teks">
                                <span class="text-teks-redup font-mono text-[12px] mr-1.5">{{ $prod->kode_produk }}</span>
                                {{ $prod->nama_produk }}
                            </td>
                            <td class="py-2.5 text-right font-semibold text-teks">
                                {{ $prod->total_terjual }} porsi
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>

{{-- Daftar Kendala Operasional (AB-52, AB-55, AB-56) --}}
<div class="area-cetak-kartu bg-white border border-garis rounded-2xl p-5 mb-5">
    <div class="flex items-center justify-between gap-2 mb-3">
        <h2 class="text-[16px] font-semibold text-teks inline-flex items-center gap-2">
            <i data-lucide="clipboard-list" class="w-4.5 h-4.5 text-primer shrink-0"></i>
            <span>Catatan Kendala Operasional ({{ $laporan->kendala->count() }})</span>
        </h2>
    </div>

    @if ($laporan->kendala->isEmpty())
        <div class="rounded-xl bg-latar/70 border border-garis/80 px-4 py-4 text-[13px] text-teks-redup">
            Tidak ada kendala.
        </div>
    @else
        <div class="divide-y divide-garis border border-garis rounded-xl overflow-hidden">
            @foreach ($laporan->kendala as $kendala)
                <div class="p-4 flex items-start justify-between gap-4 bg-white">
                    <div class="min-w-0 flex-1">
                        <p class="text-[13.5px] text-teks leading-relaxed">
                            {{ $kendala->uraian }}
                        </p>

                        {{-- AB-52: Tautan panduan masalah pada kendala --}}
                        @if ($kendala->artikel)
                            <div class="mt-2">
                                <a
                                    href="{{ route('panduan.show', $kendala->artikel) }}"
                                    target="_blank"
                                    rel="noopener"
                                    class="inline-flex items-center gap-1.5 text-[12.5px] font-semibold text-primer hover:underline"
                                >
                                    <i data-lucide="book-open" class="w-3.5 h-3.5 shrink-0"></i>
                                    <span>Panduan terkait: {{ $kendala->artikel->judul }}</span>
                                </a>
                            </div>
                        @endif
                    </div>

                    @if ($bisaKelolaDraf)
                        <form
                            method="POST"
                            action="{{ route('laporan-harian.kendala.destroy', [$laporan, $kendala]) }}"
                            class="shrink-0 print:hidden"
                            onsubmit="return confirm('Hapus kendala ini dari laporan?');"
                        >
                            @csrf
                            @method('DELETE')
                            <button
                                type="submit"
                                title="Hapus kendala"
                                class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-bahaya-muda hover:bg-bahaya text-bahaya hover:text-white text-[12px] font-semibold transition cursor-pointer"
                            >
                                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                <span>Hapus</span>
                            </button>
                        </form>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    {{-- Form Tambah Kendala (hanya saat Draf dan kasir berhak mengelola) --}}
    @if ($bisaKelolaDraf)
        <div class="mt-5 pt-5 border-t border-garis print:hidden">
            <h3 class="text-[14px] font-semibold text-teks mb-3 inline-flex items-center gap-1.5">
                <i data-lucide="plus-circle" class="w-4 h-4 text-primer"></i>
                <span>Tambah Kendala</span>
            </h3>

            <form method="POST" action="{{ route('laporan-harian.kendala.store', $laporan) }}" class="space-y-3.5">
                @csrf

                <div>
                    <label for="uraian" class="block text-[12.5px] font-semibold text-teks mb-1.5">
                        Uraian Kendala <span class="text-bahaya">*</span>
                    </label>
                    <textarea
                        id="uraian"
                        name="uraian"
                        rows="3"
                        required
                        minlength="5"
                        maxlength="500"
                        placeholder="Tuliskan kendala yang terjadi selama operasional hari ini (5–500 karakter)..."
                        class="w-full px-3.5 py-2.5 rounded-xl border border-garis bg-white text-[13px] text-teks placeholder:text-teks-redup/80 focus:outline-none focus:ring-2 focus:ring-primer/25 focus:border-primer"
                    >{{ old('uraian') }}</textarea>
                    @error('uraian')
                        <p class="mt-1 text-[12px] text-bahaya font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="id_artikel" class="block text-[12.5px] font-semibold text-teks mb-1.5">
                        Tautkan ke panduan (opsional)
                    </label>
                    <select
                        id="id_artikel"
                        name="id_artikel"
                        class="w-full h-10 px-3 rounded-xl border border-garis bg-white text-[13px] text-teks focus:outline-none focus:ring-2 focus:ring-primer/25 focus:border-primer"
                    >
                        <option value="">— Tanpa tautan panduan —</option>
                        @foreach ($daftarPanduanMasalah as $panduan)
                            <option value="{{ $panduan->id_artikel }}" @selected((string) old('id_artikel') === (string) $panduan->id_artikel)>
                                {{ $panduan->judul }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_artikel')
                        <p class="mt-1 text-[12px] text-bahaya font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end">
                    <button
                        type="submit"
                        class="inline-flex items-center gap-2 h-10 px-4 rounded-xl bg-teks hover:bg-teks/90 text-white text-[13px] font-semibold transition cursor-pointer"
                    >
                        <i data-lucide="plus" class="w-4 h-4"></i>
                        <span>Simpan Kendala</span>
                    </button>
                </div>
            </form>
        </div>
    @endif
</div>

{{-- Bagian Tinjauan & Tindak Lanjut Manajer (AB-57) --}}
@if ($status === \App\Enums\StatusLaporan::Ditinjau)
    <div class="area-cetak-kartu bg-sukses-muda/40 border border-sukses/30 rounded-2xl p-5">
        <div class="flex items-center justify-between gap-2 mb-2">
            <h2 class="text-[16px] font-semibold text-sukses inline-flex items-center gap-2">
                <i data-lucide="clipboard-check" class="w-4.5 h-4.5 shrink-0"></i>
                <span>Tindak Lanjut Manajer</span>
            </h2>
            <span class="text-[12px] font-semibold text-sukses">
                Ditinjau oleh {{ $laporan->peninjau?->nama ?? '-' }}
            </span>
        </div>
        <p class="text-[13.5px] text-teks leading-relaxed whitespace-pre-line">
            {{ $laporan->tindak_lanjut }}
        </p>
    </div>
@elseif ($bisaTinjau)
    <div class="bg-white border border-garis rounded-2xl p-5 print:hidden">
        <h2 class="text-[16px] font-semibold text-teks mb-1 inline-flex items-center gap-2">
            <i data-lucide="clipboard-check" class="w-4.5 h-4.5 text-primer shrink-0"></i>
            <span>Tinjau Laporan Harian</span>
        </h2>
        <p class="text-[12.5px] text-teks-redup mb-4">
            Berikan catatan tindak lanjut untuk menyelesaikan peninjauan laporan ini. Status <strong>Ditinjau</strong> bersifat final.
        </p>

        <form method="POST" action="{{ route('laporan-harian.tinjau', $laporan) }}" class="space-y-3.5">
            @csrf
            @method('PATCH')

            <div>
                <label for="tindak_lanjut" class="block text-[12.5px] font-semibold text-teks mb-1.5">
                    Catatan Tindak Lanjut <span class="text-bahaya">*</span>
                </label>
                <textarea
                    id="tindak_lanjut"
                    name="tindak_lanjut"
                    rows="3"
                    required
                    minlength="5"
                    placeholder="Contoh: Tambah stok minimum susu atau koordinasikan jadwal shift..."
                    class="w-full px-3.5 py-2.5 rounded-xl border border-garis bg-white text-[13px] text-teks placeholder:text-teks-redup/80 focus:outline-none focus:ring-2 focus:ring-primer/25 focus:border-primer"
                >{{ old('tindak_lanjut') }}</textarea>
                @error('tindak_lanjut')
                    <p class="mt-1 text-[12px] text-bahaya font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end">
                <button
                    type="submit"
                    class="inline-flex items-center gap-2 h-10 px-4 rounded-xl bg-primer hover:bg-primer-hover text-white text-[13px] font-semibold shadow-xs transition cursor-pointer"
                >
                    <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                    <span>Simpan Tinjauan</span>
                </button>
            </div>
        </form>
    </div>
@elseif ($status === \App\Enums\StatusLaporan::Dikirim)
    <div class="area-cetak-kartu bg-primer-muda/40 border border-primer/25 rounded-2xl p-4 flex items-center gap-2.5 text-[13px] text-primer font-medium">
        <i data-lucide="clock" class="w-4 h-4 shrink-0"></i>
        <span>Laporan telah dikirim dan sedang menunggu tinjauan dari Manajer/Pemilik.</span>
    </div>
@endif
@endsection
