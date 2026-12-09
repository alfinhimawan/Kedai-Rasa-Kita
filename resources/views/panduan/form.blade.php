@extends('layouts.app')

@section('judul', $artikel ? 'Ubah Panduan' : 'Tulis Panduan Baru')

@section('konten')
@php
    /**
     * @var \App\Models\ArtikelPengetahuan|null $artikel
     * @var \Illuminate\Support\Collection<int, \App\Models\Produk> $daftarProduk
     */
    $jenisTerpilih = old('jenis', $artikel?->jenis->value ?? 'sop_pelayanan');
    $produkTerpilih = old('id_produk', $artikel?->id_produk);
@endphp

<div class="max-w-3xl">
    <div class="flex flex-wrap items-center gap-3 mb-5">
        <a
            href="{{ $artikel ? route('panduan.show', $artikel) : route('panduan.index') }}"
            class="inline-flex items-center gap-1.5 text-[14px] font-medium text-primer hover:underline"
        >
            <i data-lucide="arrow-left" class="w-4 h-4 shrink-0"></i>
            <span>Kembali</span>
        </a>
        <h1 class="text-[24px] font-bold text-teks">
            {{ $artikel ? 'Ubah Panduan' : 'Tulis Panduan Baru' }}
        </h1>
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

    <div class="bg-white border border-garis rounded-2xl p-6">
        <form
            method="POST"
            action="{{ $artikel ? route('panduan.update', $artikel) : route('panduan.store') }}"
            class="space-y-4"
        >
            @csrf
            @if ($artikel)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="input-jenis-panduan" class="block text-[12px] font-semibold text-teks mb-1.5">
                        Jenis Panduan
                    </label>
                    <select
                        id="input-jenis-panduan"
                        name="jenis"
                        required
                        class="w-full h-10 px-3 rounded-xl border border-garis bg-white text-[13px] text-teks focus:outline-none focus:ring-2 focus:ring-primer/25 focus:border-primer"
                    >
                        @foreach (\App\Enums\JenisArtikel::cases() as $opsiJenis)
                            <option value="{{ $opsiJenis->value }}" @selected($jenisTerpilih === $opsiJenis->value)>
                                {{ $opsiJenis->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div id="wadah-produk-panduan" class="{{ $jenisTerpilih === 'resep' ? '' : 'hidden' }}">
                    <label for="input-produk-panduan" class="block text-[12px] font-semibold text-teks mb-1.5">
                        Produk Terkait (khusus Resep)
                    </label>
                    <select
                        id="input-produk-panduan"
                        name="id_produk"
                        {{ $jenisTerpilih === 'resep' ? 'required' : 'disabled' }}
                        class="w-full h-10 px-3 rounded-xl border border-garis bg-white text-[13px] text-teks focus:outline-none focus:ring-2 focus:ring-primer/25 focus:border-primer"
                    >
                        <option value="">Pilih produk...</option>
                        @foreach ($daftarProduk as $p)
                            <option value="{{ $p->id_produk }}" @selected((int) $produkTerpilih === (int) $p->id_produk)>
                                [{{ $p->kode_produk }}] {{ $p->nama_produk }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="input-judul-panduan" class="block text-[12px] font-semibold text-teks mb-1.5">
                    Judul Panduan (maks. 150 karakter)
                </label>
                <input
                    id="input-judul-panduan"
                    type="text"
                    name="judul"
                    maxlength="150"
                    value="{{ old('judul', $artikel?->judul) }}"
                    placeholder="Contoh: Cara mengatasi pembayaran QRIS gagal"
                    required
                    class="w-full h-10 px-3.5 rounded-xl border border-garis text-[13px] text-teks focus:outline-none focus:ring-2 focus:ring-primer/25 focus:border-primer"
                >
            </div>

            <div>
                <div class="flex items-center justify-between gap-2 mb-1.5">
                    <label for="input-isi-panduan" class="block text-[12px] font-semibold text-teks">
                        Isi Panduan (min. 20 karakter)
                    </label>
                    <span class="text-[11px] text-teks-redup">
                        Mendukung Markdown: <code class="px-1 py-0.5 rounded bg-latar">## Judul</code>, <code class="px-1 py-0.5 rounded bg-latar">1. Langkah</code>, <code class="px-1 py-0.5 rounded bg-latar">**tebal**</code>
                    </span>
                </div>
                <textarea
                    id="input-isi-panduan"
                    name="isi"
                    rows="11"
                    required
                    placeholder="Tulis langkah-langkah atau panduan secara jelas..."
                    class="w-full p-3.5 rounded-xl border border-garis text-[13px] text-teks leading-relaxed focus:outline-none focus:ring-2 focus:ring-primer/25 focus:border-primer"
                >{{ old('isi', $artikel?->isi) }}</textarea>
                <p id="catatan-resep-panduan" class="{{ $jenisTerpilih === 'resep' ? '' : 'hidden' }} text-[11.5px] text-teks-redup mt-1.5">
                    Untuk jenis Resep, cukup tulis langkah penyajian/pengolahan. Tabel takaran bahan akan ditampilkan otomatis dari Data Master Resep (AB-45).
                </p>
            </div>

            <div class="pt-2 flex items-center justify-end gap-2.5">
                <a
                    href="{{ $artikel ? route('panduan.show', $artikel) : route('panduan.index') }}"
                    class="h-10 px-5 rounded-xl bg-latar hover:bg-garis/80 text-teks font-semibold text-[13px] inline-flex items-center gap-1.5"
                >
                    <i data-lucide="x" class="w-4 h-4 shrink-0"></i>
                    <span>Batal</span>
                </a>
                <button
                    type="submit"
                    class="h-10 px-5 rounded-xl bg-primer hover:bg-[#0062C4] text-white font-semibold text-[13px] inline-flex items-center gap-1.5 transition cursor-pointer"
                >
                    <i data-lucide="save" class="w-4 h-4 shrink-0"></i>
                    <span>{{ $artikel ? 'Simpan Perubahan' : 'Simpan Panduan' }}</span>
                </button>
            </div>
        </form>
    </div>
</div>

@push('skrip')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const selectJenis = document.getElementById('input-jenis-panduan');
    const wadahProduk = document.getElementById('wadah-produk-panduan');
    const selectProduk = document.getElementById('input-produk-panduan');
    const catatanResep = document.getElementById('catatan-resep-panduan');
    if (!selectJenis || !wadahProduk || !selectProduk) return;

    function sinkronProduk() {
        const adalahResep = selectJenis.value === 'resep';
        wadahProduk.classList.toggle('hidden', !adalahResep);
        if (catatanResep) catatanResep.classList.toggle('hidden', !adalahResep);
        selectProduk.disabled = !adalahResep;
        selectProduk.required = adalahResep;
        if (!adalahResep) {
            selectProduk.value = '';
        }
    }

    selectJenis.addEventListener('change', sinkronProduk);
    sinkronProduk();
});
</script>
@endpush
@endsection
