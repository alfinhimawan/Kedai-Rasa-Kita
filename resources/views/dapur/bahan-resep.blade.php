@extends('layouts.app')

@section('judul', 'Data Bahan & Resep')

@section('konten')
@php
    /**
     * @var \Illuminate\Support\Collection<int, \App\Models\Produk> $daftarProduk
     * @var \Illuminate\Support\Collection<int, \App\Models\BahanBaku> $daftarBahan
     * @var int $jumlahMenipis
     */
@endphp

{{-- Header Halaman --}}
<div class="flex flex-wrap items-center justify-between gap-3 mb-5">
    <div>
        <h1 class="text-[24px] font-bold text-teks">Data Bahan & Resep</h1>
        <p class="text-[13px] text-teks-redup mt-0.5">
            Referensi baca-saja takaran resep produk aktif dan status ketersediaan bahan baku di dapur.
        </p>
    </div>

    <div class="flex items-center gap-2">
        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-[12px] font-semibold bg-primer-muda text-primer">
            <i data-lucide="coffee" class="w-3.5 h-3.5 shrink-0"></i>
            <span>{{ $daftarProduk->count() }} Produk Aktif</span>
        </span>
        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-[12px] font-semibold {{ $jumlahMenipis > 0 ? 'bg-bahaya-muda text-bahaya' : 'bg-sukses-muda text-sukses' }}">
            <i data-lucide="{{ $jumlahMenipis > 0 ? 'alert-triangle' : 'check-circle-2' }}" class="w-3.5 h-3.5 shrink-0"></i>
            <span>{{ $jumlahMenipis > 0 ? $jumlahMenipis . ' Bahan Menipis' : 'Semua Bahan Aman' }}</span>
        </span>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
    {{-- Kolom Kiri (7 kolom): Daftar Produk Aktif & Resepnya --}}
    <div class="lg:col-span-7 bg-white border border-garis rounded-2xl overflow-hidden">
        <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-garis">
            <h2 class="text-[16px] font-semibold text-teks inline-flex items-center gap-2">
                <i data-lucide="flask-conical" class="w-4.5 h-4.5 text-primer shrink-0"></i>
                <span>Produk Aktif & Takaran Resep</span>
            </h2>

            <div class="relative w-full sm:w-56">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-teks-redup pointer-events-none">
                    <i data-lucide="search" class="w-4 h-4"></i>
                </span>
                <input
                    type="text"
                    id="cari-resep-dapur"
                    placeholder="Cari produk atau bahan..."
                    class="w-full h-9 pl-9 pr-3 rounded-xl border border-garis bg-latar/60 text-[13px] text-teks placeholder:text-teks-redup/70 focus:outline-none focus:bg-white focus:ring-2 focus:ring-primer/25 focus:border-primer"
                >
            </div>
        </div>

        <div class="divide-y divide-garis/70">
            @forelse ($daftarProduk as $produk)
                @php
                    $artikelResep = $produk->artikelPengetahuan->firstWhere('jenis', \App\Enums\JenisArtikel::Resep);
                    $teksCari = strtolower(
                        $produk->kode_produk . ' ' .
                        $produk->nama_produk . ' ' .
                        ($produk->kategori?->nama_kategori ?? '') . ' ' .
                        $produk->resep->map(fn ($r) => $r->bahan?->nama_bahan ?? '')->implode(' ')
                    );
                @endphp
                <div class="p-5 hover:bg-latar/30 transition" data-item-resep data-cari="{{ $teksCari }}">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                        <div class="flex items-center gap-2">
                            <span class="px-2 py-0.5 rounded-md bg-latar border border-garis text-[11px] font-semibold text-teks-redup">
                                {{ $produk->kode_produk }}
                            </span>
                            <span class="text-[15px] font-semibold text-teks">{{ $produk->nama_produk }}</span>
                            @if ($produk->kategori)
                                <span class="text-[12px] text-teks-redup">• {{ $produk->kategori->nama_kategori }}</span>
                            @endif
                        </div>

                        <a
                            href="{{ ($artikelResep && \Illuminate\Support\Facades\Route::has('panduan.show')) ? route('panduan.show', $artikelResep) : route('resep.show', $produk) }}"
                            class="inline-flex items-center gap-1 text-[12px] font-semibold text-primer hover:underline"
                        >
                            <i data-lucide="book-open" class="w-3.5 h-3.5 shrink-0"></i>
                            <span>Lihat Resep</span>
                        </a>
                    </div>

                    @if ($produk->resep->isEmpty())
                        <div class="text-[12px] text-teks-redup italic">Belum ada rincian takaran bahan.</div>
                    @else
                        <div class="flex flex-wrap gap-2">
                            @foreach ($produk->resep as $baris)
                                @php
                                    $bahan = $baris->bahan;
                                    $menipis = $bahan?->apakahMenipis() ?? false;
                                @endphp
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg border text-[12px] {{ $menipis ? 'bg-bahaya-muda/70 border-bahaya/25 text-bahaya' : 'bg-latar/70 border-garis text-teks' }}">
                                    <span class="font-medium">{{ $bahan?->nama_bahan ?? '-' }}</span>
                                    <span class="font-bold">{{ \App\Support\Format::jumlah($baris->jumlah_takaran, $bahan?->satuan) }}</span>
                                </span>
                            @endforeach
                        </div>
                    @endif
                </div>
            @empty
                <div class="p-10 text-center text-[13px] text-teks-redup">
                    Belum ada produk aktif.
                </div>
            @endforelse
        </div>
    </div>

    {{-- Kolom Kanan (5 kolom): Daftar Bahan Baku & Status Stok (Baca Saja) --}}
    <div class="lg:col-span-5 bg-white border border-garis rounded-2xl overflow-hidden">
        <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-garis">
            <h2 class="text-[16px] font-semibold text-teks inline-flex items-center gap-2">
                <i data-lucide="package" class="w-4.5 h-4.5 text-primer shrink-0"></i>
                <span>Daftar Bahan Baku</span>
            </h2>

            <div class="relative w-full sm:w-44">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-teks-redup pointer-events-none">
                    <i data-lucide="search" class="w-3.5 h-3.5"></i>
                </span>
                <input
                    type="text"
                    id="cari-bahan-dapur"
                    placeholder="Cari bahan..."
                    class="w-full h-9 pl-8.5 pr-3 rounded-xl border border-garis bg-latar/60 text-[12.5px] text-teks placeholder:text-teks-redup/70 focus:outline-none focus:bg-white focus:ring-2 focus:ring-primer/25 focus:border-primer"
                >
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-garis text-[11px] font-semibold text-teks-redup uppercase tracking-wider">
                        <th class="py-3 px-4">BAHAN</th>
                        <th class="py-3 px-3 text-right">STOK</th>
                        <th class="py-3 px-4 text-right">STATUS</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-garis/70 text-[13px]">
                    @foreach ($daftarBahan as $bahan)
                        @php
                            $menipis = $bahan->apakahMenipis();
                        @endphp
                        <tr
                            data-baris-bahan-dapur
                            data-cari="{{ strtolower($bahan->kode_bahan . ' ' . $bahan->nama_bahan) }}"
                            class="hover:bg-latar/40 transition"
                        >
                            <td class="py-3 px-4">
                                <div class="font-semibold text-teks">{{ $bahan->nama_bahan }}</div>
                                <div class="text-[11px] text-teks-redup">
                                    {{ $bahan->kode_bahan }} • Min. {{ \App\Support\Format::jumlah($bahan->ambang_minimum, $bahan->satuan) }}
                                </div>
                            </td>
                            <td class="py-3 px-3 text-right font-bold {{ $menipis ? 'text-[#EB5757]' : 'text-teks' }}">
                                {{ \App\Support\Format::jumlah($bahan->stok_saat_ini, $bahan->satuan) }}
                            </td>
                            <td class="py-3 px-4 text-right">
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
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Catatan kaki --}}
<div class="mt-4 flex items-center gap-2 text-[12px] text-teks-redup">
    <i data-lucide="info" class="w-4 h-4 text-teks-redup shrink-0"></i>
    <span>Halaman ini bersifat baca saja untuk Staf Dapur. Perubahan resep dilakukan oleh Manajer atau Admin Sistem.</span>
</div>

@push('skrip')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const inputResep = document.getElementById('cari-resep-dapur');
    const itemsResep = document.querySelectorAll('[data-item-resep]');
    if (inputResep) {
        inputResep.addEventListener('input', () => {
            const q = inputResep.value.trim().toLowerCase();
            itemsResep.forEach((el) => {
                el.style.display = q === '' || el.dataset.cari.includes(q) ? '' : 'none';
            });
        });
    }

    const inputBahan = document.getElementById('cari-bahan-dapur');
    const barisBahan = document.querySelectorAll('[data-baris-bahan-dapur]');
    if (inputBahan) {
        inputBahan.addEventListener('input', () => {
            const q = inputBahan.value.trim().toLowerCase();
            barisBahan.forEach((tr) => {
                tr.style.display = q === '' || tr.dataset.cari.includes(q) ? '' : 'none';
            });
        });
    }
});
</script>
@endpush
@endsection
