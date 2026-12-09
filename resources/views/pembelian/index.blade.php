@extends('layouts.app')

@section('judul', 'Dokumen Pembelian & Penerimaan Bahan')

@section('konten')
@php
    $peran = auth()->user()?->peran?->value;
    $adalahGudang = $peran === 'staf_gudang';
    $adalahManajer = $peran === 'manajer';

    $daftarTab = [
        '' => ['label' => 'Semua', 'ikon' => 'layers'],
        'diajukan' => ['label' => 'Diajukan', 'ikon' => 'clock'],
        'disetujui' => ['label' => 'Disetujui', 'ikon' => 'check-circle-2'],
        'ditolak' => ['label' => 'Ditolak', 'ikon' => 'x-circle'],
        'diterima' => ['label' => 'Diterima', 'ikon' => 'package-check'],
    ];
@endphp

{{-- Header & Tombol Ajukan Pembelian Baru --}}
<div class="flex flex-wrap items-center justify-between gap-3 mb-5">
    <h1 class="text-[24px] font-bold text-teks">Dokumen Pembelian & Penerimaan Bahan</h1>

    @if ($adalahGudang)
        <a
            href="{{ route('pembelian.create') }}"
            class="inline-flex items-center gap-2 h-10 px-4 rounded-xl bg-primer hover:bg-[#0062C4] text-white font-semibold text-[13px] transition"
        >
            <i data-lucide="plus-circle" class="w-4 h-4 shrink-0"></i>
            <span>Ajukan Pembelian Baru</span>
        </a>
    @endif
</div>

@if ($errors->any())
    <div class="mb-5 rounded-xl bg-bahaya-muda border border-bahaya/25 px-4 py-3 flex items-start gap-2.5 text-bahaya text-[13px]">
        <i data-lucide="alert-circle" class="w-4 h-4 text-bahaya shrink-0 mt-0.5"></i>
        <div class="space-y-1">
            @foreach ($errors->all() as $pesan)
                <div>{{ $pesan }}</div>
            @endforeach
        </div>
    </div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
    {{-- Kolom Kiri: Daftar Dokumen Pembelian (DP3) --}}
    <div class="lg:col-span-6 bg-white border border-garis rounded-2xl overflow-hidden">
        <div class="p-5 border-b border-garis">
            <h2 class="text-[16px] font-semibold text-teks mb-3.5 inline-flex items-center gap-2">
                <i data-lucide="file-text" class="w-4.5 h-4.5 text-primer shrink-0"></i>
                <span>Daftar Dokumen Pembelian (DP3)</span>
            </h2>

            {{-- Tab Filter Status --}}
            <div class="flex flex-wrap items-center gap-1.5">
                @foreach ($daftarTab as $kodeStatus => $infoTab)
                    @php
                        $aktif = $statusFilter === $kodeStatus;
                    @endphp
                    <a
                        href="{{ route('pembelian.index', $kodeStatus !== '' ? ['status' => $kodeStatus] : []) }}"
                        class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-[12px] transition {{ $aktif ? 'bg-primer text-white font-semibold' : 'bg-latar text-teks hover:bg-garis/60 font-medium' }}"
                    >
                        <i data-lucide="{{ $infoTab['ikon'] }}" class="w-3.5 h-3.5 shrink-0"></i>
                        <span>{{ $infoTab['label'] }} ({{ $hitunganTab[$kodeStatus] ?? 0 }})</span>
                    </a>
                @endforeach
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-garis text-[11px] font-semibold text-teks-redup tracking-wider">
                        <th class="py-3 px-4">No. Dokumen</th>
                        <th class="py-3 px-3">Pemasok</th>
                        <th class="py-3 px-3">Total</th>
                        <th class="py-3 px-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-garis/70 text-[13px]">
                    @forelse ($daftarDokumen as $dok)
                        @php
                            $terpilih = $dokumenTerpilih && (int) $dokumenTerpilih->id_dokumen === (int) $dok->id_dokumen;
                            $nilaiStatus = $dok->status->value;
                            // AB-40: Nilai dokumen sebelum diterima vs setelah diterima
                            $totalDokumen = $nilaiStatus === 'diterima'
                                ? $dok->detail->sum(fn ($d) => (float) $d->jumlah_diterima * (float) $d->harga_aktual)
                                : $dok->detail->sum(fn ($d) => (float) $d->jumlah_diajukan * (float) $d->perkiraan_harga);

                            $kelasStatus = match ($nilaiStatus) {
                                'diajukan' => 'bg-peringatan-muda text-peringatan',
                                'disetujui' => 'bg-primer-muda text-primer',
                                'ditolak' => 'bg-bahaya-muda text-bahaya',
                                'diterima' => 'bg-sukses-muda text-sukses',
                                default => 'bg-latar text-teks-redup',
                            };
                        @endphp
                        <tr
                            data-url="{{ route('pembelian.index', array_merge(request()->query(), ['dokumen' => $dok->id_dokumen])) }}"
                            onclick="window.location.href = this.dataset.url;"
                            class="cursor-pointer transition {{ $terpilih ? 'bg-primer-muda/40 border-l-4 border-l-primer' : 'hover:bg-latar/40' }}"
                        >
                            <td class="py-3.5 px-4 font-semibold text-teks">
                                {{ $dok->nomor_dokumen }}
                            </td>
                            <td class="py-3.5 px-3 text-teks-redup">
                                {{ $dok->pemasok?->nama_pemasok ?? '-' }}
                            </td>
                            <td class="py-3.5 px-3 font-medium text-teks">
                                {{ \App\Support\Format::rupiah($totalDokumen) }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $kelasStatus }}">
                                    {{ $dok->status->label() }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-10 px-4 text-center text-teks-redup">
                                Belum ada dokumen pembelian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-5 py-3.5 border-t border-garis flex items-center justify-between text-[12px] text-teks-redup">
            <div>
                Menampilkan {{ $daftarDokumen->count() }} dokumen pembelian
            </div>
            @if ($daftarDokumen->hasPages())
                <div class="flex items-center gap-1">
                    @for ($hal = 1; $hal <= $daftarDokumen->lastPage(); $hal++)
                        <a
                            href="{{ $daftarDokumen->url($hal) }}"
                            class="w-7 h-7 rounded-lg flex items-center justify-center font-semibold {{ $hal === $daftarDokumen->currentPage() ? 'bg-primer text-white' : 'hover:bg-latar text-teks' }}"
                        >
                            {{ $hal }}
                        </a>
                    @endfor
                </div>
            @endif
        </div>
    </div>

    {{-- Kolom Kanan: Panel Detail & Penerimaan Barang --}}
    <div class="lg:col-span-6 bg-white border border-garis rounded-2xl p-6">
        @if (! $dokumenTerpilih)
            <div class="py-16 text-center text-[13px] text-teks-redup">
                Pilih salah satu dokumen pembelian di sebelah kiri untuk melihat detailnya.
            </div>
        @else
            @php
                $statusPilih = $dokumenTerpilih->status->value;
            @endphp
            <h2 class="text-[16px] font-semibold text-teks mb-5">
                Detail & Penerimaan Barang: {{ $dokumenTerpilih->nomor_dokumen }}
            </h2>

            {{-- Stepper 3 Langkah --}}
            <div class="flex items-center justify-between px-4 mb-6">
                {{-- 1. Diajukan --}}
                <div class="flex flex-col items-center">
                    <div class="w-6 h-6 rounded-full bg-primer text-white flex items-center justify-center">
                        <svg data-lucide="check" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 6 9 17l-5-5"/>
                        </svg>
                    </div>
                    <span class="text-[11px] font-semibold text-primer mt-1">1. Diajukan</span>
                </div>

                <div class="flex-1 h-px bg-garis mx-3"></div>

                {{-- 2. Disetujui / Ditolak --}}
                <div class="flex flex-col items-center">
                    @if ($statusPilih === 'ditolak')
                        <div class="w-6 h-6 rounded-full bg-bahaya-tombol text-white flex items-center justify-center">
                            <svg data-lucide="x" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M18 6 6 18"/><path d="m6 6 12 12"/>
                            </svg>
                        </div>
                        <span class="text-[11px] font-semibold text-bahaya mt-1">2. Ditolak</span>
                    @elseif (in_array($statusPilih, ['disetujui', 'diterima'], true))
                        <div class="w-6 h-6 rounded-full bg-primer text-white flex items-center justify-center">
                            <svg data-lucide="check" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 6 9 17l-5-5"/>
                            </svg>
                        </div>
                        <span class="text-[11px] font-semibold text-primer mt-1">2. Disetujui</span>
                    @else
                        <div class="w-6 h-6 rounded-full border-2 border-primer flex items-center justify-center">
                            <span class="w-2 h-2 rounded-full bg-primer"></span>
                        </div>
                        <span class="text-[11px] font-semibold text-primer mt-1">2. Persetujuan</span>
                    @endif
                </div>

                <div class="flex-1 h-px bg-garis mx-3"></div>

                {{-- 3. Penerimaan --}}
                <div class="flex flex-col items-center">
                    @if ($statusPilih === 'diterima')
                        <div class="w-6 h-6 rounded-full bg-sukses text-white flex items-center justify-center">
                            <svg data-lucide="check" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 6 9 17l-5-5"/>
                            </svg>
                        </div>
                        <span class="text-[11px] font-semibold text-sukses mt-1">3. Diterima</span>
                    @elseif ($statusPilih === 'disetujui')
                        <div class="w-6 h-6 rounded-full border-2 border-primer flex items-center justify-center">
                            <span class="w-2 h-2 rounded-full bg-primer"></span>
                        </div>
                        <span class="text-[11px] font-semibold text-primer mt-1">3. Penerimaan</span>
                    @else
                        <div class="w-6 h-6 rounded-full border-2 border-garis text-teks-redup flex items-center justify-center text-[10px]">
                            3
                        </div>
                        <span class="text-[11px] font-medium text-teks-redup mt-1">3. Penerimaan</span>
                    @endif
                </div>
            </div>

            {{-- Informasi Dokumen --}}
            <div class="grid grid-cols-2 gap-y-3 gap-x-6 text-[13px] pb-4 border-b border-garis">
                <div>
                    <div class="text-[12px] text-teks-redup">Pemasok:</div>
                    <div class="font-semibold text-teks">{{ $dokumenTerpilih->pemasok?->nama_pemasok ?? '-' }}</div>
                </div>
                <div>
                    <div class="text-[12px] text-teks-redup">Penyetuju:</div>
                    <div class="font-semibold text-teks">{{ $dokumenTerpilih->penyetuju?->nama ?? '-' }}</div>
                </div>
                <div class="col-span-2">
                    <div class="text-[12px] text-teks-redup">Catatan:</div>
                    <div class="font-medium text-teks">
                        {{ $dokumenTerpilih->catatan_keputusan ? '"' . $dokumenTerpilih->catatan_keputusan . '"' : '-' }}
                    </div>
                </div>
            </div>

            {{-- Tabel Bahan Pembelian --}}
            <table class="w-full text-left border-collapse mt-4">
                <thead>
                    <tr class="border-b border-garis text-[11px] font-semibold text-teks-redup tracking-wider">
                        <th class="py-2.5">Nama Bahan</th>
                        <th class="py-2.5 text-right">Jumlah</th>
                        <th class="py-2.5 text-right">Harga / Satuan</th>
                        <th class="py-2.5 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-garis/70 text-[13px]">
                    @foreach ($dokumenTerpilih->detail as $baris)
                        @php
                            $pakaiAktual = $statusPilih === 'diterima';
                            $satuanBaris = $baris->bahan?->satuan->value ?? '';
                            $jmlTampil = $pakaiAktual ? $baris->jumlah_diterima : $baris->jumlah_diajukan;
                            $hargaTampil = $pakaiAktual ? $baris->harga_aktual : $baris->perkiraan_harga;
                            $subtotalBaris = (float) $jmlTampil * (float) $hargaTampil;
                        @endphp
                        <tr>
                            <td class="py-3">
                                <div class="font-semibold text-teks">{{ $baris->bahan?->nama_bahan ?? '-' }}</div>
                                <div class="text-[11px] text-teks-redup">Kode: {{ $baris->bahan?->kode_bahan }}</div>
                            </td>
                            <td class="py-3 text-right text-teks">
                                {{ \App\Support\Format::jumlah($jmlTampil, $baris->bahan?->satuan) }}
                            </td>
                            <td class="py-3 text-right text-teks">
                                {{ \App\Support\Format::rupiah($hargaTampil) }}@if ($satuanBaris !== '')<span class="text-teks-redup text-[11.5px]">/{{ $satuanBaris }}</span>@endif
                            </td>
                            <td class="py-3 text-right font-bold text-teks">
                                {{ \App\Support\Format::rupiah($subtotalBaris) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{-- Panel Keputusan Manajer (Saat status Diajukan) --}}
            @if ($adalahManajer && $statusPilih === 'diajukan')
                <div class="mt-6 bg-latar rounded-xl p-4">
                    <div class="text-[13px] font-semibold text-teks mb-2.5">
                        Keputusan Manajer
                    </div>
                    <form id="form-keputusan-manajer" method="POST" action="{{ route('pembelian.setujui', $dokumenTerpilih) }}">
                        @csrf
                        @method('PATCH')

                        <label for="input-catatan-keputusan" class="block text-[12px] text-teks-redup mb-1">
                            Catatan keputusan (wajib diisi bila menolak)
                        </label>
                        <input
                            id="input-catatan-keputusan"
                            type="text"
                            name="catatan_keputusan"
                            maxlength="255"
                            value="{{ old('catatan_keputusan') }}"
                            placeholder="Contoh: Disetujui untuk stok akhir pekan"
                            class="w-full h-10 px-3.5 rounded-lg border border-garis bg-white text-[13px] text-teks mb-3"
                        >

                        <div class="flex items-center gap-3">
                            <button
                                type="submit"
                                id="btn-setujui-pembelian"
                                formaction="{{ route('pembelian.setujui', $dokumenTerpilih) }}"
                                class="flex-1 h-10 rounded-xl bg-primer hover:bg-[#0062C4] text-white font-semibold text-[13px] inline-flex items-center justify-center gap-1.5 transition cursor-pointer"
                            >
                                <i data-lucide="check" class="w-4 h-4 shrink-0"></i>
                                <span>Setujui</span>
                            </button>
                            <button
                                type="submit"
                                id="btn-tolak-pembelian"
                                formaction="{{ route('pembelian.tolak', $dokumenTerpilih) }}"
                                class="flex-1 h-10 rounded-xl bg-white border border-bahaya-tombol text-bahaya-tombol hover:bg-bahaya-muda/40 font-semibold text-[13px] inline-flex items-center justify-center gap-1.5 transition cursor-pointer"
                            >
                                <i data-lucide="x" class="w-4 h-4 shrink-0"></i>
                                <span>Tolak</span>
                            </button>
                        </div>
                    </form>
                </div>
            @endif

            {{-- Panel Penerimaan Barang Staf Gudang (Saat status Disetujui) --}}
            @if ($adalahGudang && $statusPilih === 'disetujui')
                <div class="mt-6 bg-latar rounded-xl p-4">
                    <div class="mb-3.5 text-[12px] text-teks-redup flex items-start gap-2">
                        <i data-lucide="info" class="w-4 h-4 text-primer shrink-0 mt-0.5"></i>
                        <span>
                            Jumlah dan harga memakai satuan terkecil bahan. Isi awal mengikuti pengajuan dan dapat diubah sesuai nota pemasok.
                        </span>
                    </div>

                    <form method="POST" action="{{ route('pembelian.terima', $dokumenTerpilih) }}" id="form-terima-pembelian">
                        @csrf
                        @method('PATCH')

                        <div class="space-y-4">
                            @foreach ($dokumenTerpilih->detail as $baris)
                                @php
                                    $bahan = $baris->bahan;
                                    $satuan = $bahan?->satuan->value ?? '';
                                    $stokLama = (float) ($bahan?->stok_saat_ini ?? 0);
                                    $ambang = (float) ($bahan?->ambang_minimum ?? 0);
                                    $jmlAwal = (float) $baris->jumlah_diajukan;
                                    $hargaAwal = (float) $baris->perkiraan_harga;
                                    $stokBaruAwal = $stokLama + $jmlAwal;
                                    $statusBaruAwal = $stokBaruAwal < $ambang ? 'Menipis' : 'Aman';
                                @endphp
                                <div
                                    data-baris-penerimaan
                                    data-nama="{{ $bahan?->nama_bahan }}"
                                    data-satuan="{{ $satuan }}"
                                    data-stok-lama="{{ $stokLama }}"
                                    data-ambang="{{ $ambang }}"
                                >
                                    <div class="text-[12.5px] font-semibold text-teks mb-2">
                                        [{{ $bahan?->kode_bahan }}] {{ $bahan?->nama_bahan }}
                                    </div>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <div>
                                            <label class="block text-[11px] font-medium text-teks-redup mb-1">
                                                Jumlah Diterima
                                            </label>
                                            <div class="relative flex items-center">
                                                <input
                                                    type="number"
                                                    step="any"
                                                    min="0.01"
                                                    name="detail[{{ $baris->id_detail_pembelian }}][jumlah_diterima]"
                                                    value="{{ old("detail.{$baris->id_detail_pembelian}.jumlah_diterima", $jmlAwal) }}"
                                                    required
                                                    class="input-jml-terima w-full h-10 pl-3 pr-12 rounded-lg border border-garis bg-white text-[13px] font-semibold text-teks focus:outline-none focus:ring-2 focus:ring-primer/25 focus:border-primer"
                                                >
                                                <span class="pointer-events-none absolute right-3 text-[11.5px] font-semibold text-teks-redup">
                                                    {{ $satuan }}
                                                </span>
                                            </div>
                                        </div>

                                        <div>
                                            <label class="block text-[11px] font-medium text-teks-redup mb-1">
                                                Harga Aktual per Satuan (Rp)
                                            </label>
                                            <div class="relative flex items-center">
                                                <input
                                                    type="number"
                                                    step="any"
                                                    min="0"
                                                    name="detail[{{ $baris->id_detail_pembelian }}][harga_aktual]"
                                                    value="{{ old("detail.{$baris->id_detail_pembelian}.harga_aktual", $hargaAwal) }}"
                                                    required
                                                    class="input-harga-terima w-full h-10 pl-3 pr-14 rounded-lg border border-garis bg-white text-[13px] font-semibold text-teks focus:outline-none focus:ring-2 focus:ring-primer/25 focus:border-primer"
                                                >
                                                <span class="pointer-events-none absolute right-3 text-[11.5px] font-semibold text-teks-redup">
                                                    /{{ $satuan }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="pratinjau-stok-terima mt-2 text-[12px] font-medium text-sukses flex items-center gap-1.5">
                                        <span class="w-2 h-2 rounded-full bg-sukses shrink-0"></span>
                                        <span class="teks-pratinjau">
                                            Stok {{ $bahan?->nama_bahan }} akan bertambah: {{ \App\Support\Format::jumlah($stokLama, $satuan) }} → {{ \App\Support\Format::jumlah($stokBaruAwal, $satuan) }} (Status: {{ $statusBaruAwal }})
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <button
                            type="submit"
                            id="btn-konfirmasi-terima"
                            class="w-full h-11 mt-4 rounded-xl bg-primer hover:bg-[#0062C4] text-white font-semibold text-[13px] inline-flex items-center justify-center gap-2 transition cursor-pointer"
                        >
                            <i data-lucide="package-check" class="w-4 h-4 shrink-0"></i>
                            <span>Konfirmasi Barang Diterima & Tambah Stok</span>
                        </button>

                        @if (! empty($panduanPenerimaan))
                            <div class="mt-3 text-center">
                                <a
                                    href="{{ route('panduan.show', $panduanPenerimaan) }}"
                                    target="_blank"
                                    rel="noopener"
                                    class="inline-flex items-center gap-1.5 text-[12px] font-medium text-primer hover:underline"
                                >
                                    <i data-lucide="book-open" class="w-3.5 h-3.5 shrink-0"></i>
                                    <span>Panduan: {{ $panduanPenerimaan->judul }}</span>
                                </a>
                            </div>
                        @endif
                    </form>
                </div>
            @endif
        @endif
    </div>
</div>

@push('skrip')
<script>
document.addEventListener('DOMContentLoaded', () => {
    function formatAngkaId(n) {
        const num = Number(n) || 0;
        if (Math.floor(num) === num) {
            return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }
        return num.toFixed(2).replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, '.').replace(/,?0+$/, '');
    }

    document.querySelectorAll('[data-baris-penerimaan]').forEach((wadah) => {
        const inputJml = wadah.querySelector('.input-jml-terima');
        const teksEl = wadah.querySelector('.teks-pratinjau');
        if (!inputJml || !teksEl) return;

        const nama = wadah.dataset.nama;
        const satuan = wadah.dataset.satuan;
        const stokLama = Number(wadah.dataset.stokLama) || 0;
        const ambang = Number(wadah.dataset.ambang) || 0;

        inputJml.addEventListener('input', () => {
            const tambah = Number(inputJml.value) || 0;
            const stokBaru = stokLama + tambah;
            const status = stokBaru < ambang ? 'Menipis' : 'Aman';
            teksEl.textContent = `Stok ${nama} akan bertambah: ${formatAngkaId(stokLama)} ${satuan} → ${formatAngkaId(stokBaru)} ${satuan} (Status: ${status})`;
        });
    });
});
</script>
@endpush
@endsection
