@extends('layouts.app')

@section('judul', 'Daftar Transaksi')

@section('konten')
{{-- Header + tombol Transaksi Baru (Elemen 6) --}}
<div class="flex flex-wrap items-center justify-between gap-3 mb-5">
    <h1 class="text-[24px] font-bold text-teks">Daftar Transaksi</h1>

    @if ($adalahKasir)
        <a
            href="{{ route('transaksi.create') }}"
            class="inline-flex items-center gap-2 h-10 px-4 rounded-xl bg-primer hover:bg-[#0062C4] text-white font-semibold text-[13px] transition"
        >
            <i data-lucide="plus-circle" class="w-4 h-4 shrink-0"></i>
            <span>Transaksi Baru</span>
        </a>
    @endif
</div>

{{-- Kartu Filter & Tab Status (Elemen 2) --}}
<div class="bg-white border border-garis rounded-2xl p-5 mb-5">
    <form method="GET" action="{{ route('transaksi.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3.5 items-end">
        {{-- Rentang Tanggal --}}
        <div class="md:col-span-4">
            <label class="block text-[11px] font-semibold text-teks-redup uppercase tracking-wider mb-1.5">
                TANGGAL
            </label>
            <div class="flex items-center gap-1.5">
                <input
                    type="date"
                    name="tanggal_dari"
                    value="{{ $tanggalDari }}"
                    class="w-full h-10 px-2.5 rounded-xl border border-garis text-[13px] text-teks focus:outline-none focus:ring-2 focus:ring-primer/25 focus:border-primer"
                >
                <span class="text-teks-redup text-xs">–</span>
                <input
                    type="date"
                    name="tanggal_sampai"
                    value="{{ $tanggalSampai }}"
                    class="w-full h-10 px-2.5 rounded-xl border border-garis text-[13px] text-teks focus:outline-none focus:ring-2 focus:ring-primer/25 focus:border-primer"
                >
            </div>
        </div>

        {{-- Status --}}
        <div class="md:col-span-2">
            <label for="filter-status" class="block text-[11px] font-semibold text-teks-redup uppercase tracking-wider mb-1.5">
                STATUS
            </label>
            <select
                id="filter-status"
                name="status"
                class="w-full h-10 px-3 rounded-xl border border-garis bg-white text-[13px] text-teks focus:outline-none focus:ring-2 focus:ring-primer/25 focus:border-primer"
            >
                <option value="" @selected($statusFilter === '')>Semua</option>
                <option value="diproses" @selected($statusFilter === 'diproses')>Diproses</option>
                <option value="selesai" @selected($statusFilter === 'selesai')>Selesai</option>
                <option value="dibatalkan" @selected($statusFilter === 'dibatalkan')>Dibatalkan</option>
            </select>
        </div>

        {{-- Kasir --}}
        <div class="md:col-span-2">
            <label for="filter-kasir" class="block text-[11px] font-semibold text-teks-redup uppercase tracking-wider mb-1.5">
                KASIR
            </label>
            @if ($adalahKasir)
                <select
                    id="filter-kasir"
                    disabled
                    class="w-full h-10 px-3 rounded-xl border border-garis bg-latar text-[13px] text-teks-redup cursor-not-allowed"
                >
                    <option>{{ auth()->user()->nama }}</option>
                </select>
            @else
                <select
                    id="filter-kasir"
                    name="id_kasir"
                    class="w-full h-10 px-3 rounded-xl border border-garis bg-white text-[13px] text-teks focus:outline-none focus:ring-2 focus:ring-primer/25 focus:border-primer"
                >
                    <option value="">Semua</option>
                    @foreach ($daftarKasir as $kasir)
                        <option value="{{ $kasir->id_pengguna }}" @selected($idKasirFilter === (int) $kasir->id_pengguna)>
                            {{ $kasir->nama }}
                        </option>
                    @endforeach
                </select>
            @endif
        </div>

        {{-- Nomor Transaksi --}}
        <div class="md:col-span-3">
            <label for="filter-nomor" class="block text-[11px] font-semibold text-teks-redup uppercase tracking-wider mb-1.5">
                NOMOR TRANSAKSI
            </label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-teks-redup pointer-events-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                </span>
                <input
                    id="filter-nomor"
                    type="text"
                    name="nomor"
                    value="{{ $nomorFilter }}"
                    placeholder="Cari nomor..."
                    class="w-full h-10 pl-9 pr-3 rounded-xl border border-garis text-[13px] text-teks placeholder:text-teks-redup/70 focus:outline-none focus:ring-2 focus:ring-primer/25 focus:border-primer"
                >
            </div>
        </div>

        {{-- Tombol Terapkan --}}
        <div class="md:col-span-1">
            <button
                type="submit"
                class="w-full h-10 px-3 rounded-xl bg-teks hover:bg-black text-white font-semibold text-[13px] inline-flex items-center justify-center gap-1.5 transition cursor-pointer"
            >
                <i data-lucide="filter" class="w-3.5 h-3.5 shrink-0"></i>
                <span>Terapkan</span>
            </button>
        </div>
    </form>

    {{-- Tab Status --}}
    @php
        $daftarTab = [
            '' => ['label' => 'Semua', 'ikon' => 'layers'],
            'diproses' => ['label' => 'Diproses', 'ikon' => 'clock'],
            'selesai' => ['label' => 'Selesai', 'ikon' => 'check-circle-2'],
            'dibatalkan' => ['label' => 'Dibatalkan', 'ikon' => 'x-circle'],
        ];
    @endphp
    <div class="mt-4 bg-latar p-1 rounded-xl inline-flex flex-wrap items-center gap-1">
        @foreach ($daftarTab as $kodeStatus => $infoTab)
            @php
                $tabAktif = $statusFilter === $kodeStatus;
                $queryTab = array_merge(request()->query(), [
                    'tanggal_dari' => $tanggalDari,
                    'tanggal_sampai' => $tanggalSampai,
                    'status' => $kodeStatus,
                ]);
                unset($queryTab['page']);
            @endphp
            <a
                href="{{ route('transaksi.index', $queryTab) }}"
                class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg text-[13px] transition {{ $tabAktif ? 'bg-primer-muda text-primer font-semibold' : 'text-teks-redup hover:text-teks font-medium' }}"
            >
                <i data-lucide="{{ $infoTab['ikon'] }}" class="w-3.5 h-3.5 shrink-0"></i>
                <span>{{ $infoTab['label'] }} ({{ $hitunganTab[$kodeStatus] ?? 0 }})</span>
            </a>
        @endforeach
    </div>
</div>

{{-- Tabel Daftar Transaksi (Elemen 3, 4, 5, 7) --}}
<div class="bg-white border border-garis rounded-2xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-garis text-[11px] font-semibold text-teks-redup uppercase tracking-wider">
                    <th class="py-3.5 px-5">NO. TRANSAKSI</th>
                    <th class="py-3.5 px-4">WAKTU</th>
                    <th class="py-3.5 px-4">KASIR</th>
                    <th class="py-3.5 px-4">LAYANAN</th>
                    <th class="py-3.5 px-4">METODE</th>
                    <th class="py-3.5 px-4 text-right">TOTAL</th>
                    <th class="py-3.5 px-4">STATUS</th>
                    <th class="py-3.5 px-5 text-right">AKSI</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-garis/70 text-[13px]">
                @forelse ($daftarTransaksi as $trx)
                    @php
                        $totalBaris = $trx->detail->sum(fn ($d) => (int) $d->jumlah * (float) $d->harga_satuan);
                        $nilaiStatus = $trx->status->value;
                        $kelasStatus = match ($nilaiStatus) {
                            'selesai' => 'bg-sukses-muda text-sukses',
                            'dibatalkan' => 'bg-bahaya-muda text-bahaya',
                            default => 'bg-primer-muda text-primer',
                        };
                    @endphp
                    <tr class="hover:bg-latar/40 transition">
                        <td class="py-3.5 px-5 font-medium text-teks">
                            {{ $trx->nomor_transaksi }}
                        </td>
                        <td class="py-3.5 px-4 text-teks-redup">
                            {{ \App\Support\Format::tanggalWaktu($trx->waktu_transaksi) }}
                        </td>
                        <td class="py-3.5 px-4 text-teks">
                            {{ $trx->kasir?->nama ?? '-' }}
                        </td>
                        <td class="py-3.5 px-4 text-teks">
                            <span class="inline-flex items-center gap-1.5">
                                <i data-lucide="{{ $trx->jenis_layanan->value === 'makan_di_tempat' ? 'utensils' : 'shopping-bag' }}" class="w-3.5 h-3.5 text-teks-redup shrink-0"></i>
                                <span>{{ $trx->jenis_layanan->label() }}</span>
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-teks">
                            <span class="inline-flex items-center gap-1.5">
                                <i data-lucide="{{ match ($trx->metode_bayar->value) { 'tunai' => 'banknote', 'qris' => 'qr-code', default => 'landmark' } }}" class="w-3.5 h-3.5 text-teks-redup shrink-0"></i>
                                <span>{{ $trx->metode_bayar->label() }}</span>
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-right font-bold text-teks">
                            {{ \App\Support\Format::rupiah($totalBaris) }}
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $kelasStatus }}">
                                {{ $trx->status->label() }}
                            </span>
                        </td>
                        <td class="py-3.5 px-5 text-right">
                            <a
                                href="{{ route('transaksi.show', $trx) }}"
                                class="inline-flex items-center gap-1 text-primer hover:underline font-medium"
                            >
                                <span>Detail</span>
                                <i data-lucide="chevron-right" class="w-3.5 h-3.5 shrink-0"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="py-10 px-5 text-center text-teks-redup">
                            Belum ada transaksi yang sesuai dengan filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Footer Tabel & Paginasi (Elemen 7) --}}
    <div class="px-5 py-3.5 border-t border-garis flex flex-wrap items-center justify-between gap-3 text-[12px] text-teks-redup">
        <div>
            Menampilkan {{ $daftarTransaksi->count() }} dari {{ $daftarTransaksi->total() }} transaksi
        </div>

        <div class="flex items-center gap-1">
            @if ($daftarTransaksi->onFirstPage())
                <span class="w-7 h-7 rounded-lg flex items-center justify-center text-teks-redup/40">‹</span>
            @else
                <a href="{{ $daftarTransaksi->previousPageUrl() }}" class="w-7 h-7 rounded-lg flex items-center justify-center hover:bg-latar text-teks">‹</a>
            @endif

            @for ($hal = 1; $hal <= max(1, $daftarTransaksi->lastPage()); $hal++)
                <a
                    href="{{ $daftarTransaksi->url($hal) }}"
                    class="w-7 h-7 rounded-lg flex items-center justify-center font-semibold {{ $hal === $daftarTransaksi->currentPage() ? 'bg-primer text-white' : 'hover:bg-latar text-teks' }}"
                >
                    {{ $hal }}
                </a>
            @endfor

            @if ($daftarTransaksi->hasMorePages())
                <a href="{{ $daftarTransaksi->nextPageUrl() }}" class="w-7 h-7 rounded-lg flex items-center justify-center hover:bg-latar text-teks">›</a>
            @else
                <span class="w-7 h-7 rounded-lg flex items-center justify-center text-teks-redup/40">›</span>
            @endif
        </div>
    </div>
</div>

{{-- Catatan kaki --}}
<div class="mt-4 flex items-center gap-2 text-[12px] text-teks-redup">
    <i data-lucide="info" class="w-4 h-4 text-teks-redup shrink-0"></i>
    <span>Kasir melihat transaksi yang ia buat; Manajer/Pemilik melihat seluruh transaksi.</span>
</div>
@endsection
