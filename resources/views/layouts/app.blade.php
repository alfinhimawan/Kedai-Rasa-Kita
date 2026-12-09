<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('judul', 'TPS') — Kedai Rasa Kita</title>
    <link rel="icon" type="image/png" sizes="128x128" href="{{ asset('favicon.png') }}?v=3">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=3">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=3">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}?v=3">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-latar text-teks min-h-screen flex flex-col">
    @php
        /** @var \App\Models\Pengguna|null $pengguna */
        $pengguna = auth()->user();
        $peran = $pengguna?->peran?->value;

        // Notifikasi operasional & indeks pencarian cepat per peran (K-26)
        $notifService = app(\App\Services\NotifikasiService::class);
        $notifikasi = $pengguna
            ? $notifService->untuk($pengguna)
            : ['chip' => [], 'item' => [], 'jumlah_tindakan' => 0];
        $indeksPencarian = $pengguna
            ? $notifService->indeksPencarian($pengguna)
            : [];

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
                    ['label' => 'Panduan (KMS)', 'route' => 'panduan.index', 'pola' => 'panduan.*', 'ikon' => 'buku', 'aktif' => true],
                ],
            ],
            'staf_dapur' => [
                'Operasional Dapur' => [
                    ['label' => 'Antrean Pesanan', 'route' => 'dapur.index', 'pola' => 'dapur.index', 'ikon' => 'daftar', 'aktif' => true],
                ],
                'Resep & Panduan' => [
                    ['label' => 'Data Bahan & Resep', 'route' => 'dapur.bahan-resep', 'pola' => 'dapur.bahan-resep', 'ikon' => 'master', 'aktif' => true],
                    ['label' => 'Panduan (KMS)', 'route' => 'panduan.index', 'pola' => 'panduan.*', 'ikon' => 'buku', 'aktif' => true],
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
                    ['label' => 'Panduan (KMS)', 'route' => 'panduan.index', 'pola' => 'panduan.*', 'ikon' => 'buku', 'aktif' => true],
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
                    ['label' => 'Panduan (KMS)', 'route' => 'panduan.index', 'pola' => 'panduan.*', 'ikon' => 'buku', 'aktif' => true],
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
                    ['label' => 'Panduan (KMS)', 'route' => 'panduan.index', 'pola' => 'panduan.*', 'ikon' => 'buku', 'aktif' => true],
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
                {{-- Kiri: Search Bar Cepat Global (⌘K) --}}
                @php
                    $kelasTitik = [
                        'bahaya' => 'bg-bahaya',
                        'peringatan' => 'bg-peringatan',
                        'primer' => 'bg-primer',
                    ];
                    $kelasJudul = [
                        'bahaya' => 'text-bahaya',
                        'peringatan' => 'text-peringatan',
                        'primer' => 'text-primer',
                    ];
                @endphp
                <div
                    id="wadah-cari-navbar"
                    data-indeks-cari='@json($indeksPencarian)'
                    class="relative w-full max-w-md"
                >
                    <div class="relative flex items-center">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-teks-redup pointer-events-none">
                            <i data-lucide="search" class="w-4 h-4"></i>
                        </span>
                        <input
                            type="text"
                            id="input-cari-navbar"
                            autocomplete="off"
                            placeholder="Cari transaksi, produk, atau bahan..."
                            class="w-full h-9 pl-9.5 pr-20 rounded-xl border border-garis bg-latar/70 hover:bg-latar focus:bg-white text-[13px] text-teks placeholder:text-teks-redup/80 focus:outline-none focus:ring-2 focus:ring-primer/20 focus:border-primer transition"
                        >
                        <span class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none">
                            <kbd
                                id="kbd-cari-navbar"
                                title="Pintasan keyboard: Ctrl+K (Windows/Linux) atau ⌘K (Mac)"
                                class="px-1.5 py-0.5 text-[10px] font-semibold text-teks-redup bg-white border border-garis rounded-md shadow-2xs"
                            >
                                Ctrl / ⌘ K
                            </kbd>
                        </span>
                    </div>

                    {{-- Dropdown Hasil Pencarian Cepat --}}
                    <div
                        id="panel-hasil-cari-navbar"
                        class="hidden absolute left-0 right-0 mt-2 bg-white border border-garis rounded-2xl shadow-xl z-50 overflow-hidden"
                    >
                        <div id="isi-hasil-cari-navbar" class="max-h-80 overflow-y-auto divide-y divide-garis/60 text-[12.5px]"></div>
                    </div>
                </div>

                {{-- Kanan: Lonceng Notifikasi & Tombol Keluar --}}
                @if ($pengguna)
                    <div class="flex items-center gap-2.5 shrink-0">
                        <div class="relative">
                            <button
                                type="button"
                                id="btn-notifikasi-navbar"
                                title="Notifikasi"
                                class="relative inline-flex items-center justify-center w-9 h-9 rounded-xl bg-white border border-garis hover:bg-latar text-teks transition cursor-pointer"
                            >
                                <i data-lucide="bell" class="w-4 h-4 pointer-events-none"></i>
                                {{-- Angka merah hanya menghitung item yang perlu tindakan --}}
                                @if ($notifikasi['jumlah_tindakan'] > 0)
                                    <span class="absolute -top-1 -right-1 min-w-4.5 h-4.5 px-1 rounded-full bg-bahaya-tombol text-white text-[10px] font-bold flex items-center justify-center ring-2 ring-white pointer-events-none">
                                        {{ $notifikasi['jumlah_tindakan'] }}
                                    </span>
                                @endif
                            </button>

                            <div
                                id="panel-notifikasi-navbar"
                                class="hidden absolute right-0 mt-2 w-90 bg-white border border-garis rounded-2xl shadow-xl z-50 overflow-hidden"
                            >
                                <div class="px-4 py-3 border-b border-garis flex items-center justify-between bg-latar/50">
                                    <span class="text-[13px] font-bold text-teks">Notifikasi</span>
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $notifikasi['jumlah_tindakan'] > 0 ? 'bg-primer-muda text-primer' : 'bg-sukses-muda text-sukses' }}">
                                        {{ $notifikasi['jumlah_tindakan'] > 0 ? $notifikasi['jumlah_tindakan'] . ' perlu tindakan' : 'Tidak ada tindakan' }}
                                    </span>
                                </div>

                                <div class="max-h-96 overflow-y-auto text-[12.5px]">
                                    @forelse (collect($notifikasi['item'])->groupBy('jenis')->sortKeysDesc() as $jenis => $daftar)
                                        <div class="px-4 pt-3 pb-1 text-[10.5px] font-semibold uppercase tracking-wider text-teks-redup/80">
                                            {{ $jenis === 'tindakan' ? 'Perlu Tindakan' : 'Informasi' }}
                                        </div>
                                        <div class="divide-y divide-garis/70">
                                            @foreach ($daftar as $n)
                                                <a href="{{ $n['url'] }}" class="flex items-start justify-between gap-2.5 px-4 py-2.5 hover:bg-latar/60 transition">
                                                    <div class="min-w-0">
                                                        <div class="font-semibold flex items-center gap-1.5 {{ $kelasJudul[$n['warna']] }}">
                                                            <span class="w-1.5 h-1.5 rounded-full shrink-0 {{ $kelasTitik[$n['warna']] }}"></span>
                                                            <span class="truncate">{{ $n['judul'] }}</span>
                                                        </div>
                                                        <div class="text-[11.5px] text-teks-redup mt-0.5 truncate">{{ $n['keterangan'] }}</div>
                                                    </div>
                                                    <span class="text-[11px] font-semibold text-primer shrink-0 pt-0.5">{{ $n['aksi'] }} ›</span>
                                                </a>
                                            @endforeach
                                        </div>
                                    @empty
                                        <div class="p-6 text-center text-teks-redup">
                                            <div class="w-9 h-9 rounded-full bg-sukses-muda text-sukses flex items-center justify-center mx-auto mb-2">
                                                <i data-lucide="check-circle-2" class="w-5 h-5"></i>
                                            </div>
                                            <div class="font-semibold text-teks">Semua beres</div>
                                            <div class="text-[11.5px] mt-0.5">Tidak ada notifikasi untuk peran Anda.</div>
                                        </div>
                                    @endforelse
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
