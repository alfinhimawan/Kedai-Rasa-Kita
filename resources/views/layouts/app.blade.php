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

    {{-- Topbar --}}
    <header class="h-15 bg-white border-b border-garis px-6 flex items-center justify-between shrink-0 sticky top-0 z-30">
        <div class="flex items-center">
            <a href="{{ $pengguna ? \App\Support\Format::berandaPeran($pengguna->peran) : url('/') }}" class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-primer flex items-center justify-center text-white shadow-xs">
                    <svg data-lucide="coffee" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M10 2v2"/><path d="M14 2v2"/><path d="M16 8a1 1 0 0 1 1 1v8a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V9a1 1 0 0 1 1-1h14a4 4 0 1 1 0 8h-1"/><path d="M6 2v2"/>
                    </svg>
                </div>
                <span class="font-semibold text-[16px] text-teks">Kedai Rasa Kita</span>
            </a>
            <span class="h-4 w-px bg-garis mx-3.5"></span>
            <span class="text-[13px] text-teks-redup hidden sm:inline">Sistem Informasi Manajemen Terintegrasi</span>
        </div>

        @if ($pengguna)
            <div class="flex items-center">
                <div class="bg-latar border border-garis/80 rounded-full pl-1.5 pr-3.5 py-1 flex items-center gap-2 text-[13px]">
                    <span class="w-6 h-6 rounded-full bg-garis flex items-center justify-center text-[11px] font-semibold text-teks-redup">
                        {{ mb_strtoupper(mb_substr($pengguna->nama, 0, 1)) }}
                    </span>
                    <span class="text-teks">
                        <span class="text-teks-redup">{{ $pengguna->peran->label() }}:</span>
                        <strong class="font-semibold">{{ $pengguna->nama }}</strong>
                    </span>
                </div>
                <span class="h-4 w-px bg-garis mx-3.5"></span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-[13px] text-teks-redup hover:text-teks font-medium cursor-pointer">
                        Keluar
                    </button>
                </form>
            </div>
        @endif
    </header>

    <div class="flex flex-1 min-h-[calc(100vh-60px)]">
        {{-- Sidebar --}}
        @if ($pengguna)
            <aside
                id="sidebar-utama"
                data-collapsed="false"
                class="group/sidebar relative w-64 data-[collapsed=true]:w-18 shrink-0 bg-latar border-r border-garis p-3.5 flex flex-col justify-between transition-all duration-200 select-none"
            >
                {{-- Tombol Collapse Sidebar (<< / >>) --}}
                <button
                    type="button"
                    id="btn-toggle-sidebar"
                    title="Perkecil / Perlebar Navigasi"
                    class="absolute -right-3 top-4 z-20 w-6 h-6 rounded-full bg-white border border-garis shadow-xs flex items-center justify-center text-teks-redup hover:text-primer hover:border-primer/40 transition cursor-pointer"
                >
                    <svg id="ikon-collapse-kiri" data-lucide="chevrons-left" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m11 17-5-5 5-5"/><path d="m18 17-5-5 5-5"/>
                    </svg>
                    <svg id="ikon-collapse-kanan" data-lucide="chevrons-right" class="w-3.5 h-3.5 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m6 17 5-5-5-5"/><path d="m13 17 5-5-5-5"/>
                    </svg>
                </button>

                <nav class="space-y-4">
                    @foreach ($grupMenu as $namaKategori => $daftarItem)
                        <div class="{{ ! $loop->first ? 'pt-2 border-t border-garis/70' : '' }}">
                            <div class="sidebar-teks px-3.5 pb-1.5 text-[11px] font-semibold uppercase tracking-wider text-teks-redup/85">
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
                                            class="group/item relative flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-[13.5px] transition {{ $sedangAktif ? 'bg-primer-muda text-primer font-semibold' : 'text-teks hover:bg-black/4 font-medium' }}"
                                        >
                                            <span class="shrink-0">
                                                @include('components.ikon-menu', ['ikon' => $item['ikon'], 'aktif' => $sedangAktif])
                                            </span>
                                            <span class="sidebar-teks truncate">{{ $item['label'] }}</span>

                                            {{-- Tooltip saat sidebar diperkecil --}}
                                            <span class="sidebar-tooltip hidden pointer-events-none absolute left-full ml-3 px-2.5 py-1 rounded-lg bg-primer text-white text-[12px] font-medium whitespace-nowrap shadow-md opacity-0 group-hover/item:opacity-100 transition-opacity z-40">
                                                {{ $item['label'] }}
                                            </span>
                                        </a>
                                    @else
                                        <div
                                            class="group/item relative flex items-center justify-between gap-2 px-3.5 py-2 rounded-xl text-[13.5px] text-teks-redup/75 cursor-not-allowed"
                                            title="Segera hadir"
                                        >
                                            <div class="flex items-center gap-2.5 truncate">
                                                <span class="shrink-0">
                                                    @include('components.ikon-menu', ['ikon' => $item['ikon'], 'aktif' => false])
                                                </span>
                                                <span class="sidebar-teks truncate">{{ $item['label'] }}</span>
                                            </div>
                                            <span class="sidebar-teks px-1.5 py-0.5 text-[10px] font-medium bg-white border border-garis rounded text-teks-redup shrink-0">
                                                Segera
                                            </span>

                                            {{-- Tooltip saat sidebar diperkecil --}}
                                            <span class="sidebar-tooltip hidden pointer-events-none absolute left-full ml-3 px-2.5 py-1 rounded-lg bg-teks text-white text-[12px] font-medium whitespace-nowrap shadow-md opacity-0 group-hover/item:opacity-100 transition-opacity z-40">
                                                {{ $item['label'] }} (Segera)
                                            </span>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </nav>

                {{-- Kartu Profil Pengguna & Tanggal Operasional di Bawah Sidebar --}}
                <div class="pt-3 mt-6 border-t border-garis">
                    <div class="group/profil relative bg-white border border-garis rounded-xl p-2.5 flex items-center gap-2.5">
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
                            <div class="text-[11px] text-teks-redup truncate">
                                {{ $pengguna->email }}
                            </div>
                            <div class="text-[10.5px] text-teks-redup/80 mt-0.5">
                                {{ \App\Support\Format::tanggalSidebar() }}
                            </div>
                        </div>

                        {{-- Tooltip profil saat sidebar diperkecil --}}
                        <div class="sidebar-tooltip hidden pointer-events-none absolute left-full bottom-0 ml-3 px-3 py-2 rounded-xl bg-teks text-white text-[11.5px] whitespace-nowrap shadow-md opacity-0 group-hover/profil:opacity-100 transition-opacity z-40">
                            <div class="font-semibold">{{ $pengguna->nama }}</div>
                            <div class="text-white/75">{{ $pengguna->email }}</div>
                            <div class="text-white/60 text-[10.5px] mt-0.5">{{ \App\Support\Format::tanggalSidebar() }}</div>
                        </div>
                    </div>
                </div>
            </aside>
        @endif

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

    @stack('skrip')
</body>
</html>
