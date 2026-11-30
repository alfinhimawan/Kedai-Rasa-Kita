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

        $daftarMenu = match ($peran) {
            'kasir' => [
                ['label' => 'Transaksi Baru', 'route' => 'transaksi.create', 'pola' => 'transaksi.create', 'ikon' => 'tambah', 'aktif' => true],
                ['label' => 'Daftar Transaksi', 'route' => 'transaksi.index', 'pola' => ['transaksi.index', 'transaksi.show'], 'ikon' => 'daftar', 'aktif' => true],
                ['label' => 'Stok', 'route' => 'stok.index', 'pola' => 'stok.*', 'ikon' => 'stok', 'aktif' => true],
                ['label' => 'Laporan Harian', 'ikon' => 'dokumen', 'aktif' => false],
                ['label' => 'Panduan (KMS)', 'ikon' => 'buku', 'aktif' => false],
            ],
            'staf_dapur' => [
                ['label' => 'Antrean Pesanan', 'route' => 'dapur.index', 'pola' => 'dapur.*', 'ikon' => 'daftar', 'aktif' => true],
                ['label' => 'Data Bahan & Resep', 'ikon' => 'tambah-polos', 'aktif' => false],
                ['label' => 'Panduan (KMS)', 'ikon' => 'buku', 'aktif' => false],
            ],
            'staf_gudang' => [
                ['label' => 'Stok & Kartu Mutasi', 'route' => 'stok.index', 'pola' => 'stok.*', 'ikon' => 'stok', 'aktif' => true],
                ['label' => 'Pembelian', 'route' => 'pembelian.index', 'pola' => 'pembelian.*', 'ikon' => 'keranjang', 'aktif' => true],
                ['label' => 'Bahan & Pemasok', 'route' => 'master.bahan.index', 'pola' => 'master.*', 'ikon' => 'daun', 'aktif' => true],
                ['label' => 'Panduan (KMS)', 'ikon' => 'buku', 'aktif' => false],
            ],
            'manajer' => [
                ['label' => 'Dashboard', 'route' => 'dashboard.index', 'pola' => 'dashboard.*', 'ikon' => 'grafik', 'aktif' => true],
                ['label' => 'Daftar Transaksi', 'route' => 'transaksi.index', 'pola' => 'transaksi.*', 'ikon' => 'daftar', 'aktif' => true],
                ['label' => 'Pembelian', 'route' => 'pembelian.index', 'pola' => 'pembelian.*', 'ikon' => 'keranjang', 'aktif' => true],
                ['label' => 'Stok', 'route' => 'stok.index', 'pola' => 'stok.*', 'ikon' => 'stok', 'aktif' => true],
                ['label' => 'Data Master & Resep', 'route' => 'master.produk.index', 'pola' => 'master.*', 'ikon' => 'master', 'aktif' => true],
                ['label' => 'Laporan Harian', 'ikon' => 'dokumen', 'aktif' => false],
                ['label' => 'Panduan (KMS)', 'ikon' => 'buku', 'aktif' => false],
            ],
            'admin' => [
                ['label' => 'Dashboard', 'route' => 'dashboard.index', 'pola' => 'dashboard.*', 'ikon' => 'grafik', 'aktif' => true],
                ['label' => 'Daftar Transaksi', 'route' => 'transaksi.index', 'pola' => 'transaksi.*', 'ikon' => 'daftar', 'aktif' => true],
                ['label' => 'Data Master & Resep', 'route' => 'master.produk.index', 'pola' => 'master.*', 'ikon' => 'master', 'aktif' => true],
                ['label' => 'Stok & Mutasi', 'route' => 'stok.index', 'pola' => 'stok.*', 'ikon' => 'stok', 'aktif' => true],
                ['label' => 'Pembelian', 'route' => 'pembelian.index', 'pola' => 'pembelian.*', 'ikon' => 'keranjang', 'aktif' => true],
                ['label' => 'Pengguna & Peran', 'route' => 'pengguna.index', 'pola' => 'pengguna.*', 'ikon' => 'pengguna', 'aktif' => true],
                ['label' => 'Panduan (KMS)', 'ikon' => 'buku', 'aktif' => false],
            ],
            default => [],
        };
    @endphp

    {{-- Topbar --}}
    <header class="h-15 bg-white border-b border-garis px-6 flex items-center justify-between shrink-0 sticky top-0 z-30">
        <div class="flex items-center">
            <a href="{{ $pengguna ? \App\Support\Format::berandaPeran($pengguna->peran) : url('/') }}" class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-aksen-logo flex items-center justify-center text-white">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M7 3a1 1 0 0 1 1 1v1a1 1 0 1 1-2 0V4a1 1 0 0 1 1-1Zm4 0a1 1 0 0 1 1 1v1a1 1 0 1 1-2 0V4a1 1 0 0 1 1-1Zm4 0a1 1 0 0 1 1 1v1a1 1 0 1 1-2 0V4a1 1 0 0 1 1-1ZM4 8h13a4 4 0 0 1 0 8h-1.1A5.002 5.002 0 0 1 11 20H8a5 5 0 0 1-5-5V9a1 1 0 0 1 1-1Zm13 2h-1v4h1a2 2 0 1 0 0-4Z"/>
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
            <aside class="w-60 shrink-0 bg-latar border-r border-garis p-3.5 flex flex-col justify-between">
                <nav class="space-y-1">
                    @foreach ($daftarMenu as $item)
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
                                class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-lg text-[14px] transition {{ $sedangAktif ? 'bg-primer-muda text-primer font-semibold' : 'text-teks hover:bg-black/3 font-medium' }}"
                            >
                                @include('components.ikon-menu', ['ikon' => $item['ikon'], 'aktif' => $sedangAktif])
                                <span>{{ $item['label'] }}</span>
                            </a>
                        @else
                            <div
                                class="flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-lg text-[14px] text-teks-redup/80 cursor-not-allowed select-none"
                                title="Segera hadir"
                            >
                                <div class="flex items-center gap-2.5 truncate">
                                    @include('components.ikon-menu', ['ikon' => $item['ikon'], 'aktif' => false])
                                    <span class="truncate">{{ $item['label'] }}</span>
                                </div>
                                <span class="px-1.5 py-0.5 text-[10px] font-medium bg-white border border-garis rounded text-teks-redup shrink-0">
                                    Segera
                                </span>
                            </div>
                        @endif
                    @endforeach
                </nav>

                {{-- Kartu tanggal & modul --}}
                <div class="bg-white border border-garis rounded-xl p-3 mt-6">
                    <div class="text-[12px] font-medium text-teks mb-2">
                        {{ \App\Support\Format::tanggalSidebar() }}
                    </div>
                    <div class="flex items-center gap-1.5">
                        @foreach (['TPS', 'OAS', 'KMS', 'MIS'] as $modul)
                            <span class="px-1.5 py-0.5 text-[10px] font-medium text-teks-redup bg-latar border border-garis/80 rounded">
                                {{ $modul }}
                            </span>
                        @endforeach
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
