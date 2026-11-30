<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('judul', 'TPS') — Kedai Rasa Kita</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-latar text-teks min-h-screen flex flex-col">
    @php
        $pengguna = auth()->user();
        $peran = $pengguna?->peran?->value;

        // Data indikator & notifikasi operasional live untuk Navbar
        $daftarStokMenipis = collect();
        $daftarPesananDiproses = collect();
        $daftarPembelianDiajukan = collect();
        $jmlStokMenipis = 0;
        $jmlPesananDiproses = 0;
        $jmlPembelianDiajukan = 0;
        $bisaAksesStok = in_array($peran, ['kasir', 'staf_gudang', 'manajer', 'admin'], true);
        $bisaAksesPembelian = in_array($peran, ['staf_gudang', 'manajer', 'admin'], true);
        $bisaAksesPesanan = in_array($peran, ['kasir', 'staf_dapur', 'manajer', 'admin'], true);

        if ($pengguna) {
            if ($bisaAksesStok) {
                $daftarStokMenipis = \App\Models\BahanBaku::whereColumn('stok_saat_ini', '<', 'ambang_minimum')
                    ->orderBy('kode_bahan')
                    ->get();
                $jmlStokMenipis = $daftarStokMenipis->count();
            }

            if ($bisaAksesPesanan) {
                $queryDiproses = \App\Models\TransaksiPenjualan::where('status', 'diproses')
                    ->when($peran === 'kasir', fn ($q) => $q->where('id_kasir', $pengguna->id_pengguna));
                $jmlPesananDiproses = (clone $queryDiproses)->count();
                $daftarPesananDiproses = $queryDiproses->orderByDesc('id_transaksi')->limit(5)->get();
            }

            if ($bisaAksesPembelian) {
                $daftarPembelianDiajukan = \App\Models\DokumenPembelian::with('pemasok')
                    ->where('status', 'diajukan')
                    ->orderByDesc('id_dokumen')
                    ->get();
                $jmlPembelianDiajukan = $daftarPembelianDiajukan->count();
            }
        }

        $totalNotifikasi = $jmlStokMenipis + $jmlPesananDiproses + $jmlPembelianDiajukan;
        $urlPesananDiproses = match ($peran) {
            'staf_dapur' => route('dapur.index'),
            'kasir', 'manajer', 'admin' => route('transaksi.index', ['status' => 'diproses']),
            default => '#',
        };

        $grupMenu = match ($peran) {
            'kasir' => [
                'Operasional' => [
                    ['label' => 'Transaksi Baru', 'route' => 'transaksi.create', 'pola' => 'transaksi.create', 'ikon' => 'tambah', 'aktif' => true],
                    ['label' => 'Daftar Transaksi', 'route' => 'transaksi.index', 'pola' => ['transaksi.index', 'transaksi.show'], 'ikon' => 'daftar', 'aktif' => true],
                ],
                'Inventori' => [
                    ['label' => 'Stok', 'route' => 'stok.index', 'pola' => 'stok.*', 'ikon' => 'stok', 'aktif' => true],
                ],
                'Laporan & Panduan' => [
                    ['label' => 'Laporan Harian', 'ikon' => 'dokumen', 'aktif' => false],
                    ['label' => 'Panduan (KMS)', 'ikon' => 'buku', 'aktif' => false],
                ],
            ],
            'staf_dapur' => [
                'Operasional Dapur' => [
                    ['label' => 'Antrean Pesanan', 'route' => 'dapur.index', 'pola' => 'dapur.*', 'ikon' => 'daftar', 'aktif' => true],
                ],
                'Resep & Panduan' => [
                    ['label' => 'Data Bahan & Resep', 'ikon' => 'tambah-polos', 'aktif' => false],
                    ['label' => 'Panduan (KMS)', 'ikon' => 'buku', 'aktif' => false],
                ],
            ],
            'staf_gudang' => [
                'Inventori & Pengadaan' => [
                    ['label' => 'Stok & Kartu Mutasi', 'route' => 'stok.index', 'pola' => 'stok.*', 'ikon' => 'stok', 'aktif' => true],
                    ['label' => 'Pembelian', 'route' => 'pembelian.index', 'pola' => 'pembelian.*', 'ikon' => 'keranjang', 'aktif' => true],
                ],
                'Data Master' => [
                    ['label' => 'Bahan & Pemasok', 'route' => 'master.bahan.index', 'pola' => 'master.*', 'ikon' => 'daun', 'aktif' => true],
                ],
                'Panduan' => [
                    ['label' => 'Panduan (KMS)', 'ikon' => 'buku', 'aktif' => false],
                ],
            ],
            'manajer' => [
                'Utama' => [
                    ['label' => 'Dashboard', 'route' => 'dashboard.index', 'pola' => 'dashboard.*', 'ikon' => 'grafik', 'aktif' => true],
                ],
                'Operasional & Pengadaan' => [
                    ['label' => 'Daftar Transaksi', 'route' => 'transaksi.index', 'pola' => 'transaksi.*', 'ikon' => 'daftar', 'aktif' => true],
                    ['label' => 'Pembelian', 'route' => 'pembelian.index', 'pola' => 'pembelian.*', 'ikon' => 'keranjang', 'aktif' => true],
                    ['label' => 'Stok', 'route' => 'stok.index', 'pola' => 'stok.*', 'ikon' => 'stok', 'aktif' => true],
                ],
                'Data Master' => [
                    ['label' => 'Data Master & Resep', 'route' => 'master.produk.index', 'pola' => 'master.*', 'ikon' => 'master', 'aktif' => true],
                ],
                'Laporan & Panduan' => [
                    ['label' => 'Laporan Harian', 'ikon' => 'dokumen', 'aktif' => false],
                    ['label' => 'Panduan (KMS)', 'ikon' => 'buku', 'aktif' => false],
                ],
            ],
            'admin' => [
                'Utama' => [
                    ['label' => 'Dashboard', 'route' => 'dashboard.index', 'pola' => 'dashboard.*', 'ikon' => 'grafik', 'aktif' => true],
                ],
                'Operasional & Inventori' => [
                    ['label' => 'Daftar Transaksi', 'route' => 'transaksi.index', 'pola' => 'transaksi.*', 'ikon' => 'daftar', 'aktif' => true],
                    ['label' => 'Stok & Mutasi', 'route' => 'stok.index', 'pola' => 'stok.*', 'ikon' => 'stok', 'aktif' => true],
                    ['label' => 'Pembelian', 'route' => 'pembelian.index', 'pola' => 'pembelian.*', 'ikon' => 'keranjang', 'aktif' => true],
                ],
                'Master & Administrasi' => [
                    ['label' => 'Data Master & Resep', 'route' => 'master.produk.index', 'pola' => 'master.*', 'ikon' => 'master', 'aktif' => true],
                    ['label' => 'Pengguna & Peran', 'route' => 'pengguna.index', 'pola' => 'pengguna.*', 'ikon' => 'pengguna', 'aktif' => true],
                ],
                'Panduan' => [
                    ['label' => 'Panduan (KMS)', 'ikon' => 'buku', 'aktif' => false],
                ],
            ],
            default => [],
        };
    @endphp

    <div class="flex flex-1 min-h-screen">
        {{-- Sidebar Full-Height (Logo di Atas, Menu Berkategori di Tengah, Profil di Bawah) --}}
        @if ($pengguna)
            <aside
                id="sidebar-utama"
                data-collapsed="false"
                class="group/sidebar sticky top-0 h-screen w-64 data-[collapsed=true]:w-18 shrink-0 bg-white border-r border-garis flex flex-col justify-between transition-all duration-200 select-none z-30"
            >
                {{-- Tombol Collapse Sidebar (<< / >>) --}}
                <button
                    type="button"
                    id="btn-toggle-sidebar"
                    title="Perkecil / Perlebar Navigasi"
                    class="absolute -right-3 top-5 z-40 w-6 h-6 rounded-full bg-white border border-garis shadow-xs flex items-center justify-center text-teks-redup hover:text-primer hover:border-primer/40 transition cursor-pointer"
                >
                    <svg id="ikon-collapse-kiri" data-lucide="chevrons-left" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m11 17-5-5 5-5"/><path d="m18 17-5-5 5-5"/>
                    </svg>
                    <svg id="ikon-collapse-kanan" data-lucide="chevrons-right" class="w-3.5 h-3.5 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m6 17 5-5-5-5"/><path d="m13 17 5-5-5-5"/>
                    </svg>
                </button>

                <div class="flex flex-col flex-1 min-h-0">
                    {{-- Header Brand & Logo di Dalam Sidebar --}}
                    <div class="h-16 px-4 border-b border-garis flex items-center shrink-0">
                        <a
                            id="sidebar-brand"
                            href="{{ \App\Support\Format::berandaPeran($pengguna->peran) }}"
                            class="flex items-center gap-3 w-full min-w-0"
                        >
                            <div class="w-9 h-9 rounded-xl bg-primer flex items-center justify-center text-white shadow-xs shrink-0">
                                <svg data-lucide="coffee" class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M10 2v2"/><path d="M14 2v2"/><path d="M16 8a1 1 0 0 1 1 1v8a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V9a1 1 0 0 1 1-1h14a4 4 0 1 1 0 8h-1"/><path d="M6 2v2"/>
                                </svg>
                            </div>
                            <div class="sidebar-teks min-w-0">
                                <div class="font-bold text-[15px] text-teks tracking-tight truncate leading-tight">
                                    Kedai Rasa Kita
                                </div>
                                <div class="text-[11px] text-teks-redup truncate">
                                    Sistem Operasional
                                </div>
                            </div>
                        </a>
                    </div>

                    {{-- Menu Navigasi Berkategori --}}
                    <nav class="flex-1 overflow-y-auto p-3.5 space-y-4">
                        @foreach ($grupMenu as $namaKategori => $daftarItem)
                            <div class="{{ ! $loop->first ? 'pt-2.5 border-t border-garis/70' : '' }}">
                                <div class="sidebar-teks px-3 pb-1.5 text-[10.5px] font-semibold uppercase tracking-wider text-teks-redup/80">
                                    {{ $namaKategori }}
                                </div>

                                <div class="space-y-1">
                                    @foreach ($daftarItem as $item)
                                        @php
                                            $sedangAktif = false;
                                            if ($item['aktif'] && isset($item['pola'])) {
                                                $pola = (array) $item['pola'];
                                                foreach ($pola as $p) {
                                                    if (request()->routeIs($p)) {
                                                        $sedangAktif = true;
                                                        break;
                                                    }
                                                }
                                            }
                                        @endphp

                                        @if ($item['aktif'])
                                            <a
                                                href="{{ route($item['route']) }}"
                                                class="group/item relative flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-[13.5px] transition {{ $sedangAktif ? 'bg-primer text-white font-semibold shadow-xs' : 'text-teks hover:bg-latar font-medium' }}"
                                            >
                                                <span class="shrink-0">
                                                    @include('components.ikon-menu', ['ikon' => $item['ikon'], 'aktif' => $sedangAktif])
                                                </span>
                                                <span class="sidebar-teks truncate">{{ $item['label'] }}</span>

                                                {{-- Tooltip saat sidebar diperkecil --}}
                                                <span class="sidebar-tooltip hidden pointer-events-none absolute left-full ml-3 px-2.5 py-1 rounded-lg bg-primer text-white text-[12px] font-medium whitespace-nowrap shadow-md opacity-0 group-hover/item:opacity-100 transition-opacity z-50">
                                                    {{ $item['label'] }}
                                                </span>
                                            </a>
                                        @else
                                            <div
                                                class="group/item relative flex items-center justify-between gap-2 px-3 py-2 rounded-xl text-[13.5px] text-teks-redup/75 cursor-not-allowed"
                                                title="Segera hadir"
                                            >
                                                <div class="flex items-center gap-2.5 truncate">
                                                    <span class="shrink-0">
                                                        @include('components.ikon-menu', ['ikon' => $item['ikon'], 'aktif' => false])
                                                    </span>
                                                    <span class="sidebar-teks truncate">{{ $item['label'] }}</span>
                                                </div>
                                                <span class="sidebar-teks px-1.5 py-0.5 text-[10px] font-medium bg-latar border border-garis rounded text-teks-redup shrink-0">
                                                    Segera
                                                </span>

                                                {{-- Tooltip saat sidebar diperkecil --}}
                                                <span class="sidebar-tooltip hidden pointer-events-none absolute left-full ml-3 px-2.5 py-1 rounded-lg bg-teks text-white text-[12px] font-medium whitespace-nowrap shadow-md opacity-0 group-hover/item:opacity-100 transition-opacity z-50">
                                                    {{ $item['label'] }} (Segera)
                                                </span>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </nav>
                </div>

                {{-- Kartu Profil Pengguna di Bawah Sidebar --}}
                <div class="p-3 border-t border-garis bg-latar/50">
                    <div class="group/profil relative bg-white border border-garis rounded-xl p-2.5 flex items-center gap-2.5 shadow-2xs">
                        <div class="relative shrink-0">
                            <div class="w-8 h-8 rounded-full bg-primer-muda text-primer flex items-center justify-center text-[12px] font-bold">
                                {{ mb_strtoupper(mb_substr($pengguna->nama, 0, 1)) }}
                            </div>
                            <span class="absolute -bottom-0.5 -right-0.5 w-2.5 h-2.5 rounded-full bg-sukses ring-2 ring-white"></span>
                        </div>
                        <div class="sidebar-teks min-w-0 flex-1">
                            <div class="text-[12.5px] font-semibold text-teks truncate leading-tight">
                                {{ $pengguna->nama }}
                            </div>
                            <div class="text-[11px] text-teks-redup truncate mt-0.5">
                                {{ $pengguna->email }}
                            </div>
                        </div>

                        {{-- Tooltip profil saat sidebar diperkecil --}}
                        <div class="sidebar-tooltip hidden pointer-events-none absolute left-full bottom-0 ml-3 px-3 py-2 rounded-xl bg-teks text-white text-[11.5px] whitespace-nowrap shadow-md opacity-0 group-hover/profil:opacity-100 transition-opacity z-50">
                            <div class="font-semibold">{{ $pengguna->nama }}</div>
                            <div class="text-white/75">{{ $pengguna->email }}</div>
                        </div>
                    </div>
                </div>
            </aside>
        @endif

        {{-- Kolom Kanan: Navbar Operasional Live + Area Konten Utama --}}
        <div class="flex-1 flex flex-col min-w-0 bg-latar/60">
            {{-- Navbar Operasional Live --}}
            <header class="h-16 bg-white/90 backdrop-blur-md border-b border-garis px-6 lg:px-8 flex items-center justify-between gap-4 shrink-0 sticky top-0 z-20">
                {{-- Kiri: Indikator Operasional Live yang Bisa Diklik --}}
                <div class="flex flex-wrap items-center gap-2 min-w-0">
                    @if ($pengguna && $bisaAksesPesanan)
                        <a
                            href="{{ $urlPesananDiproses }}"
                            class="inline-flex items-center gap-2 h-8 px-3 rounded-lg border text-[12px] font-semibold transition {{ $jmlPesananDiproses > 0 ? 'bg-peringatan-muda border-peringatan/25 text-peringatan hover:bg-peringatan-muda/80' : 'bg-latar border-garis/80 text-teks-redup hover:text-teks hover:bg-garis/40' }}"
                            title="Lihat pesanan yang sedang diproses"
                        >
                            <svg data-lucide="clock" class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                            </svg>
                            <span>{{ $jmlPesananDiproses }} Pesanan Diproses</span>
                        </a>
                    @endif

                    @if ($pengguna && $bisaAksesStok)
                        <a
                            href="{{ route('stok.index') }}"
                            class="inline-flex items-center gap-2 h-8 px-3 rounded-lg border text-[12px] font-semibold transition {{ $jmlStokMenipis > 0 ? 'bg-bahaya-muda border-bahaya/25 text-bahaya hover:bg-bahaya-muda/80' : 'bg-sukses-muda/70 border-sukses/20 text-sukses hover:bg-sukses-muda' }}"
                            title="Lihat status stok bahan baku"
                        >
                            @if ($jmlStokMenipis > 0)
                                <svg data-lucide="alert-triangle" class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3"/><path d="M12 9v4"/><path d="M12 17h.01"/>
                                </svg>
                                <span>{{ $jmlStokMenipis }} Bahan Menipis</span>
                            @else
                                <svg data-lucide="check-circle-2" class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/>
                                </svg>
                                <span>Stok Bahan Aman</span>
                            @endif
                        </a>
                    @endif

                    @if ($pengguna && $bisaAksesPembelian)
                        <a
                            href="{{ route('pembelian.index', ['status' => 'diajukan']) }}"
                            class="inline-flex items-center gap-2 h-8 px-3 rounded-lg border text-[12px] font-semibold transition {{ $jmlPembelianDiajukan > 0 ? 'bg-primer-muda border-primer/25 text-primer hover:bg-primer-muda/80' : 'bg-latar border-garis/80 text-teks-redup hover:text-teks hover:bg-garis/40' }}"
                            title="Lihat pengajuan pembelian menunggu persetujuan"
                        >
                            <svg data-lucide="shopping-cart" class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/>
                            </svg>
                            <span>{{ $jmlPembelianDiajukan }} Menunggu Persetujuan</span>
                        </a>
                    @endif
                </div>

                {{-- Kanan: Lonceng Notifikasi Operasional & Tombol Keluar --}}
                @if ($pengguna)
                    <div class="flex items-center gap-2.5 shrink-0">
                        {{-- Dropdown Lonceng Notifikasi --}}
                        <div class="relative">
                            <button
                                type="button"
                                id="btn-notifikasi-navbar"
                                title="Pusat Notifikasi Operasional"
                                class="relative inline-flex items-center justify-center w-9 h-9 rounded-xl bg-white border border-garis hover:bg-latar text-teks transition cursor-pointer"
                            >
                                <svg data-lucide="bell" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M10.268 21a2 2 0 0 0 3.464 0"/><path d="M3.262 15.326A1 1 0 0 0 4 17h16a1 1 0 0 0 .74-1.673C19.41 13.956 18 12.499 18 8A6 6 0 0 0 6 8c0 4.499-1.411 5.956-2.738 7.326"/>
                                </svg>
                                @if ($totalNotifikasi > 0)
                                    <span class="absolute -top-1 -right-1 min-w-4.5 h-4.5 px-1 rounded-full bg-bahaya-tombol text-white text-[10px] font-bold flex items-center justify-center ring-2 ring-white">
                                        {{ $totalNotifikasi }}
                                    </span>
                                @endif
                            </button>

                            {{-- Panel Dropdown Notifikasi --}}
                            <div
                                id="panel-notifikasi-navbar"
                                class="hidden absolute right-0 mt-2 w-85 bg-white border border-garis rounded-2xl shadow-xl z-50 overflow-hidden"
                            >
                                <div class="px-4 py-3 border-b border-garis flex items-center justify-between bg-latar/50">
                                    <span class="text-[13px] font-bold text-teks">Notifikasi Operasional</span>
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $totalNotifikasi > 0 ? 'bg-primer-muda text-primer' : 'bg-sukses-muda text-sukses' }}">
                                        {{ $totalNotifikasi > 0 ? $totalNotifikasi . ' Perlu Tindakan' : 'Semua Aman' }}
                                    </span>
                                </div>

                                <div class="max-h-80 overflow-y-auto divide-y divide-garis/70 text-[12.5px]">
                                    @if ($totalNotifikasi === 0)
                                        <div class="p-6 text-center text-teks-redup">
                                            <div class="w-9 h-9 rounded-full bg-sukses-muda text-sukses flex items-center justify-center mx-auto mb-2">
                                                <svg data-lucide="check-circle-2" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/>
                                                </svg>
                                            </div>
                                            <div class="font-semibold text-teks">Operasional Terkendali</div>
                                            <div class="text-[11.5px] mt-0.5">Tidak ada stok menipis atau antrean tertunda.</div>
                                        </div>
                                    @else
                                        {{-- Notifikasi Stok Menipis --}}
                                        @foreach ($daftarStokMenipis as $bMenipis)
                                            <a
                                                href="{{ route('stok.show', $bMenipis) }}"
                                                class="flex items-start justify-between gap-2.5 px-4 py-3 hover:bg-latar/60 transition"
                                            >
                                                <div class="min-w-0">
                                                    <div class="font-semibold text-bahaya flex items-center gap-1.5">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-bahaya shrink-0"></span>
                                                        <span class="truncate">Stok Menipis: [{{ $bMenipis->kode_bahan }}] {{ $bMenipis->nama_bahan }}</span>
                                                    </div>
                                                    <div class="text-[11.5px] text-teks-redup mt-0.5">
                                                        Sisa {{ \App\Support\Format::jumlah($bMenipis->stok_saat_ini, $bMenipis->satuan) }} (Min. {{ \App\Support\Format::jumlah($bMenipis->ambang_minimum, $bMenipis->satuan) }})
                                                    </div>
                                                </div>
                                                <span class="text-[11px] font-semibold text-primer shrink-0">Kartu Stok ›</span>
                                            </a>
                                        @endforeach

                                        {{-- Notifikasi Pembelian Menunggu Persetujuan --}}
                                        @foreach ($daftarPembelianDiajukan as $dokAjuan)
                                            <a
                                                href="{{ route('pembelian.index', ['dokumen' => $dokAjuan->id_dokumen]) }}"
                                                class="flex items-start justify-between gap-2.5 px-4 py-3 hover:bg-latar/60 transition"
                                            >
                                                <div class="min-w-0">
                                                    <div class="font-semibold text-primer flex items-center gap-1.5">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-primer shrink-0"></span>
                                                        <span class="truncate">Pengajuan {{ $dokAjuan->nomor_dokumen }}</span>
                                                    </div>
                                                    <div class="text-[11.5px] text-teks-redup mt-0.5 truncate">
                                                        {{ $dokAjuan->pemasok?->nama_pemasok ?? '-' }} • Menunggu persetujuan
                                                    </div>
                                                </div>
                                                <span class="text-[11px] font-semibold text-primer shrink-0">Tinjau ›</span>
                                            </a>
                                        @endforeach

                                        {{-- Notifikasi Pesanan Sedang Diproses --}}
                                        @foreach ($daftarPesananDiproses as $trxProses)
                                            <a
                                                href="{{ $peran === 'staf_dapur' ? route('dapur.index') : route('transaksi.show', $trxProses) }}"
                                                class="flex items-start justify-between gap-2.5 px-4 py-3 hover:bg-latar/60 transition"
                                            >
                                                <div class="min-w-0">
                                                    <div class="font-semibold text-peringatan flex items-center gap-1.5">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-peringatan shrink-0"></span>
                                                        <span class="truncate">Pesanan {{ $trxProses->nomor_transaksi }}</span>
                                                    </div>
                                                    <div class="text-[11.5px] text-teks-redup mt-0.5">
                                                        {{ $trxProses->jenis_layanan->label() }} • {{ \App\Support\Format::rupiah($trxProses->total_harga) }}
                                                    </div>
                                                </div>
                                                <span class="text-[11px] font-semibold text-primer shrink-0">Buka ›</span>
                                            </a>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Tombol Keluar --}}
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button
                                type="submit"
                                title="Keluar dari sesi"
                                class="inline-flex items-center gap-1.5 h-9 px-3.5 rounded-xl bg-white border border-garis hover:bg-bahaya-muda hover:border-bahaya/30 text-[12.5px] text-teks-redup hover:text-bahaya font-semibold transition cursor-pointer"
                            >
                                <svg data-lucide="log-out" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/>
                                </svg>
                                <span>Keluar</span>
                            </button>
                        </form>
                    </div>
                @endif
            </header>

            {{-- Area konten utama --}}
            <main class="flex-1 p-6 lg:p-8 overflow-x-auto">
                @if (session('sukses'))
                    <div class="mb-5 rounded-xl bg-sukses-muda border border-sukses/25 px-4 py-3 flex items-center gap-2.5 text-sukses text-[13px] font-medium">
                        <svg data-lucide="check-circle-2" class="w-4 h-4 text-sukses shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/>
                        </svg>
                        <span>{{ session('sukses') }}</span>
                    </div>
                @endif

                @if (session('galat'))
                    <div class="mb-5 rounded-xl bg-bahaya-muda border border-bahaya/25 px-4 py-3 flex items-center gap-2.5 text-bahaya text-[13px] font-medium">
                        <svg data-lucide="alert-circle" class="w-4 h-4 text-bahaya shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/>
                        </svg>
                        <span>{{ session('galat') }}</span>
                    </div>
                @endif

                @yield('konten')
            </main>
        </div>
    </div>

    @stack('skrip')
</body>
</html>
