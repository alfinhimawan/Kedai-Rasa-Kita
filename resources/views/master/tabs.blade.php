@php
    $peran = auth()->user()?->peran?->value;
    $daftarTabMaster = [];

    if (in_array($peran, ['admin', 'manajer'], true)) {
        $daftarTabMaster[] = [
            'kode' => 'produk',
            'label' => 'Produk & Resep ('.($hitunganMaster['produk'] ?? 0).')',
            'url' => route('master.produk.index'),
        ];
    }

    if (in_array($peran, ['admin', 'manajer', 'staf_gudang'], true)) {
        $daftarTabMaster[] = [
            'kode' => 'bahan',
            'label' => 'Bahan Baku ('.($hitunganMaster['bahan'] ?? 0).')',
            'url' => route('master.bahan.index'),
        ];
    }

    if (in_array($peran, ['admin', 'staf_gudang'], true)) {
        $daftarTabMaster[] = [
            'kode' => 'pemasok',
            'label' => 'Pemasok ('.($hitunganMaster['pemasok'] ?? 0).')',
            'url' => route('master.pemasok.index'),
        ];
    }

    if (in_array($peran, ['admin', 'manajer'], true)) {
        $daftarTabMaster[] = [
            'kode' => 'kategori',
            'label' => 'Kategori Menu ('.($hitunganMaster['kategori'] ?? 0).')',
            'url' => route('master.kategori.index'),
        ];
    }
@endphp

<div class="mb-5 bg-[#E8E8ED] p-1 rounded-xl inline-flex flex-wrap items-center gap-1">
    @foreach ($daftarTabMaster as $tab)
        @php
            $aktif = ($tabAktif ?? '') === $tab['kode'];
        @endphp
        <a
            href="{{ $tab['url'] }}"
            class="px-4 py-1.5 rounded-lg text-[13px] transition {{ $aktif ? 'bg-white text-teks font-semibold shadow-xs' : 'text-teks-redup hover:text-teks font-medium' }}"
        >
            {{ $tab['label'] }}
        </a>
    @endforeach
</div>
