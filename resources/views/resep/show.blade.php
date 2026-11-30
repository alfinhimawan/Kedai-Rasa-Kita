@extends('layouts.app')

@section('judul', 'Resep ' . $produk->nama_produk)

@section('konten')
<div class="max-w-2xl">
    <div class="flex flex-wrap items-center gap-3 mb-5">
        @if (auth()->user()?->peran?->value === 'staf_dapur')
            <a href="{{ route('dapur.index') }}" class="inline-flex items-center gap-1 text-[14px] font-medium text-primer hover:underline">
                <i data-lucide="arrow-left" class="w-4 h-4 shrink-0"></i>
                <span>Antrean Order Slip Dapur</span>
            </a>
        @else
            <a href="{{ url()->previous() }}" class="inline-flex items-center gap-1 text-[14px] font-medium text-primer hover:underline">
                <i data-lucide="arrow-left" class="w-4 h-4 shrink-0"></i>
                <span>Kembali</span>
            </a>
        @endif
        <h1 class="text-[24px] font-bold text-teks">
            Resep Produk: [{{ $produk->kode_produk }}] {{ $produk->nama_produk }}
        </h1>
    </div>

    <div class="bg-white border border-garis rounded-2xl overflow-hidden">
        <div class="p-5 border-b border-garis flex items-center justify-between">
            <div>
                <div class="text-[12px] text-teks-redup">Takaran Baku per 1 Porsi (KMS — PN1)</div>
                <div class="text-[16px] font-semibold text-teks mt-0.5">
                    {{ $produk->nama_produk }} ({{ $produk->kategori?->nama_kategori ?? '-' }})
                </div>
            </div>
            <span class="px-3 py-1 rounded-full text-[12px] font-semibold bg-primer-muda text-primer">
                {{ $produk->resep->count() }} bahan
            </span>
        </div>

        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-garis text-[11px] font-semibold text-teks-redup uppercase tracking-wider">
                    <th class="py-3 px-5">KODE BAHAN</th>
                    <th class="py-3 px-4">NAMA BAHAN BAKU</th>
                    <th class="py-3 px-5 text-right">TAKARAN PER PORSI</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-garis/70 text-[13px]">
                @forelse ($produk->resep as $baris)
                    <tr>
                        <td class="py-3.5 px-5 text-teks-redup font-medium">
                            {{ $baris->bahan?->kode_bahan ?? '-' }}
                        </td>
                        <td class="py-3.5 px-4 font-semibold text-teks">
                            {{ $baris->bahan?->nama_bahan ?? '-' }}
                        </td>
                        <td class="py-3.5 px-5 text-right font-bold text-teks">
                            {{ \App\Support\Format::jumlah($baris->jumlah_takaran, $baris->bahan?->satuan) }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="py-8 px-5 text-center text-teks-redup">
                            Produk ini belum memiliki resep.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
