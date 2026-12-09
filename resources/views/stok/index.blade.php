@extends('layouts.app')

@section('judul', 'Stok Bahan Baku & Kartu Mutasi')

@section('konten')
{{-- Header Judul + Tombol Buat Dokumen Pembelian untuk Staf Gudang --}}
<div class="flex flex-wrap items-center justify-between gap-3 mb-5">
    <h1 class="text-[24px] font-bold text-teks">Stok Bahan Baku & Kartu Mutasi</h1>

    @if (auth()->user()?->peran?->value === 'staf_gudang')
        <a
            href="{{ route('pembelian.create', ['otomatis_menipis' => 1]) }}"
            class="inline-flex items-center gap-2 h-10 px-4 rounded-xl bg-primer hover:bg-[#0062C4] text-white font-semibold text-[13px] transition"
        >
            <i data-lucide="plus-circle" class="w-4 h-4 shrink-0"></i>
            <span>Buat Dokumen Pembelian</span>
        </a>
    @endif
</div>

{{-- 3 Kartu Ringkasan --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-5">
    <div class="bg-white border border-garis rounded-2xl p-5">
        <div class="text-[12px] text-teks-redup mb-1.5 inline-flex items-center gap-1.5">
            <i data-lucide="boxes" class="w-4 h-4 text-primer shrink-0"></i>
            <span>Total Bahan Baku</span>
        </div>
        <div class="flex items-baseline gap-2">
            <span class="text-[22px] font-bold text-teks">{{ $totalBahan }} bahan</span>
            <span class="text-[12px] text-teks-redup">(Satuan: g, ml, pcs)</span>
        </div>
    </div>

    <div class="bg-white border border-garis rounded-2xl p-5">
        <div class="text-[12px] text-teks-redup mb-1.5 inline-flex items-center gap-1.5">
            <i data-lucide="check-circle-2" class="w-4 h-4 text-sukses shrink-0"></i>
            <span>Stok Kondisi Aman</span>
        </div>
        <div class="flex items-center gap-2.5">
            <span class="text-[22px] font-bold text-teks">{{ $jumlahAman }} bahan</span>
            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-sukses-muda text-sukses">
                Di atas ambang
            </span>
        </div>
    </div>

    <div class="bg-white border border-garis rounded-2xl p-5">
        <div class="text-[12px] text-teks-redup mb-1.5 inline-flex items-center gap-1.5">
            <i data-lucide="alert-triangle" class="w-4 h-4 text-bahaya shrink-0"></i>
            <span>Stok Menipis</span>
        </div>
        <div class="flex items-center gap-2.5">
            <span class="text-[22px] font-bold text-teks">{{ $jumlahMenipis }} bahan</span>
            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-bahaya-muda text-bahaya">
                Perlu belanja
            </span>
        </div>
        @if ($jumlahMenipis > 0 && ! empty($panduanBahanMenipis))
            <div class="mt-2.5 pt-2.5 border-t border-garis/70">
                <a
                    href="{{ route('panduan.show', $panduanBahanMenipis) }}"
                    target="_blank"
                    rel="noopener"
                    class="inline-flex items-center gap-1.5 text-[12px] font-semibold text-primer hover:underline"
                >
                    <i data-lucide="book-open" class="w-3.5 h-3.5 shrink-0"></i>
                    <span>Lihat panduan: {{ $panduanBahanMenipis->judul }}</span>
                </a>
            </div>
        @endif
    </div>
</div>

{{-- Tabel Saldo Stok Bahan Baku --}}
<div class="bg-white border border-garis rounded-2xl overflow-hidden mb-5">
    <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-garis">
        <h2 class="text-[16px] font-semibold text-teks inline-flex items-center gap-2">
            <i data-lucide="package" class="w-4.5 h-4.5 text-primer shrink-0"></i>
            <span>Saldo Stok Bahan Baku</span>
        </h2>

        <div class="relative w-full sm:w-64">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-teks-redup pointer-events-none">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
            </span>
            <input
                type="text"
                id="cari-bahan-stok"
                placeholder="Cari kode atau nama bahan..."
                class="w-full h-9 pl-9 pr-3 rounded-xl border border-garis bg-latar/60 text-[13px] text-teks placeholder:text-teks-redup/70 focus:outline-none focus:bg-white focus:ring-2 focus:ring-primer/25 focus:border-primer"
            >
        </div>
    </div>

    <div class="overflow-x-auto max-h-61.25 overflow-y-auto">
        <table class="w-full text-left border-collapse">
            <thead class="sticky top-0 bg-white z-10">
                <tr class="border-b border-garis text-[11px] font-semibold text-teks-redup tracking-wider">
                    <th class="py-3 px-5">Kode</th>
                    <th class="py-3 px-4">Nama Bahan</th>
                    <th class="py-3 px-4">Satuan</th>
                    <th class="py-3 px-4">Stok Saat Ini</th>
                    <th class="py-3 px-4">Ambang Min.</th>
                    <th class="py-3 px-4">Pemasok Utama</th>
                    <th class="py-3 px-4">Status</th>
                    <th class="py-3 px-5">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-garis/70 text-[13px]">
                @foreach ($daftarBahan as $bahan)
                    @php
                        $menipis = $bahan->apakahMenipis();
                        $sedangTerpilih = $bahanTerpilih && (int) $bahanTerpilih->id_bahan === (int) $bahan->id_bahan;
                    @endphp
                    <tr
                        data-baris-bahan
                        data-kode="{{ strtolower($bahan->kode_bahan) }}"
                        data-nama="{{ strtolower($bahan->nama_bahan) }}"
                        class="transition {{ $sedangTerpilih ? 'bg-primer-muda/35' : 'hover:bg-latar/40' }}"
                    >
                        <td class="py-3 px-5 text-teks-redup font-medium">
                            {{ $bahan->kode_bahan }}
                        </td>
                        <td class="py-3 px-4 font-semibold text-teks">
                            {{ $bahan->nama_bahan }}
                        </td>
                        <td class="py-3 px-4 text-teks">
                            {{ $bahan->satuan->value }}
                        </td>
                        <td class="py-3 px-4 font-bold {{ $menipis ? 'text-[#EB5757]' : 'text-teks' }}">
                            {{ \App\Support\Format::angka($bahan->stok_saat_ini) }}
                        </td>
                        <td class="py-3 px-4 text-teks">
                            {{ \App\Support\Format::angka($bahan->ambang_minimum) }}
                        </td>
                        <td class="py-3 px-4 text-teks-redup">
                            {{ $bahan->pemasokUtama?->nama_pemasok ?? '-' }}
                        </td>
                        <td class="py-3 px-4">
                            @if ($menipis)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-bahaya-muda text-bahaya">
                                    Menipis
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-sukses-muda text-sukses">
                                    Aman
                                </span>
                            @endif
                        </td>
                        <td class="py-3 px-5">
                            <a
                                href="{{ route('stok.show', $bahan) }}#kartu-stok"
                                class="inline-flex items-center gap-1.5 text-primer hover:underline font-medium"
                            >
                                <i data-lucide="history" class="w-3.5 h-3.5 shrink-0"></i>
                                <span>Lihat Kartu Stok</span>
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Panel Riwayat Perubahan Stok (DP4) --}}
@if ($bahanTerpilih)
    <div id="kartu-stok" class="bg-white border border-garis rounded-2xl overflow-hidden">
        <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-garis">
            <h2 class="text-[16px] font-semibold text-teks inline-flex items-center gap-2">
                <i data-lucide="history" class="w-4.5 h-4.5 text-primer shrink-0"></i>
                <span>
                    Riwayat Perubahan Stok (DP4):
                    <span class="font-normal text-teks-redup">
                        [{{ $bahanTerpilih->kode_bahan }}] {{ $bahanTerpilih->nama_bahan }}
                    </span>
                </span>
            </h2>

            <div>
                <select
                    aria-label="Pilih bahan baku untuk kartu stok"
                    onchange="if (this.value) window.location.href = this.value;"
                    class="h-9 px-3 rounded-xl border border-garis bg-white text-[13px] font-medium text-teks focus:outline-none focus:ring-2 focus:ring-primer/25 focus:border-primer"
                >
                    @foreach ($daftarBahanUrutKode as $opsiBahan)
                        <option
                            value="{{ route('stok.show', $opsiBahan) }}#kartu-stok"
                            @selected((int) $opsiBahan->id_bahan === (int) $bahanTerpilih->id_bahan)
                        >
                            [{{ $opsiBahan->kode_bahan }}] {{ $opsiBahan->nama_bahan }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-garis text-[11px] font-semibold text-teks-redup tracking-wider">
                        <th class="py-3 px-5">Waktu</th>
                        <th class="py-3 px-4">Jenis Mutasi</th>
                        <th class="py-3 px-4">Jumlah</th>
                        <th class="py-3 px-4">Stok Sesudah</th>
                        <th class="py-3 px-4">Referensi</th>
                        <th class="py-3 px-5">Pelaku</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-garis/70 text-[13px]">
                    @forelse ($daftarMutasi as $mutasi)
                        @php
                            $nilaiJenis = $mutasi->jenis->value;
                            $kelasJenis = match ($nilaiJenis) {
                                'penjualan' => 'bg-primer-muda text-primer',
                                'pembatalan' => 'bg-peringatan-muda text-peringatan',
                                'penerimaan' => 'bg-sukses-muda text-sukses',
                                default => 'bg-latar text-teks-redup border border-garis',
                            };

                            $angkaJumlah = (float) $mutasi->jumlah;
                            $tanda = $angkaJumlah > 0 ? '+' : '';
                            $teksJumlah = $tanda.\App\Support\Format::jumlah($angkaJumlah, $bahanTerpilih->satuan);
                            $kelasJumlah = $angkaJumlah < 0 ? 'text-[#EB5757]' : 'text-[#27AE60]';
                        @endphp
                        <tr class="hover:bg-latar/40 transition">
                            <td class="py-3.5 px-5 text-teks-redup">
                                {{ \App\Support\Format::tanggalWaktu($mutasi->waktu) }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $kelasJenis }}">
                                    {{ $mutasi->jenis->label() }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 font-semibold {{ $kelasJumlah }}">
                                {{ $teksJumlah }}
                            </td>
                            <td class="py-3.5 px-4 font-bold text-teks">
                                {{ \App\Support\Format::jumlah($mutasi->stok_sesudah, $bahanTerpilih->satuan) }}
                            </td>
                            <td class="py-3.5 px-4 text-teks-redup">
                                @if ($mutasi->transaksi)
                                    @can('view', $mutasi->transaksi)
                                        <a
                                            href="{{ route('transaksi.show', $mutasi->transaksi) }}"
                                            class="text-primer hover:underline font-medium"
                                        >
                                            {{ $mutasi->transaksi->nomor_transaksi }}
                                        </a>
                                    @else
                                        <span>{{ $mutasi->transaksi->nomor_transaksi }}</span>
                                    @endcan
                                @elseif ($mutasi->dokumenPembelian)
                                    @if (in_array(auth()->user()?->peran?->value, ['staf_gudang', 'manajer', 'admin'], true))
                                        <a
                                            href="{{ route('pembelian.index', ['dokumen' => $mutasi->id_dokumen]) }}"
                                            class="text-primer hover:underline font-medium"
                                        >
                                            {{ $mutasi->dokumenPembelian->nomor_dokumen }}
                                        </a>
                                    @else
                                        <span>{{ $mutasi->dokumenPembelian->nomor_dokumen }}</span>
                                    @endif
                                @else
                                    <span>{{ $mutasi->keterangan ?: '-' }}</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-5 text-teks">
                                {{ $mutasi->pengguna?->nama ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 px-5 text-center text-teks-redup">
                                Belum ada riwayat mutasi stok untuk bahan ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($daftarMutasi->hasPages())
            <div class="px-5 py-3.5 border-t border-garis flex items-center justify-between text-[12px] text-teks-redup">
                <div>
                    Menampilkan {{ $daftarMutasi->count() }} dari {{ $daftarMutasi->total() }} mutasi
                </div>
                <div class="flex items-center gap-1">
                    @for ($hal = 1; $hal <= $daftarMutasi->lastPage(); $hal++)
                        <a
                            href="{{ $daftarMutasi->url($hal) }}#kartu-stok"
                            class="w-7 h-7 rounded-lg flex items-center justify-center font-semibold {{ $hal === $daftarMutasi->currentPage() ? 'bg-primer text-white' : 'hover:bg-latar text-teks' }}"
                        >
                            {{ $hal }}
                        </a>
                    @endfor
                </div>
            </div>
        @endif
    </div>
@endif

@push('skrip')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const inputCari = document.getElementById('cari-bahan-stok');
    const barisBahan = document.querySelectorAll('[data-baris-bahan]');
    if (!inputCari) return;

    inputCari.addEventListener('input', () => {
        const q = inputCari.value.trim().toLowerCase();
        barisBahan.forEach((tr) => {
            const cocok = q === '' || tr.dataset.kode.includes(q) || tr.dataset.nama.includes(q);
            tr.style.display = cocok ? '' : 'none';
        });
    });
});
</script>
@endpush
@endsection
