@extends('layouts.app')

@section('judul', 'Dashboard Manajemen')

@section('konten')
@php
    $opsiPeriode = [
        'hari_ini' => 'Hari ini',
        '7_hari' => '7 hari terakhir',
        '30_hari' => '30 hari terakhir',
    ];

    // Persiapan titik SVG untuk LM2 (Tren Pendapatan Harian)
    $nilaiMaksTren = max(100000, collect($lm2)->max('pendapatan') ?: 100000);
    // Bulatkan ke atas kelipatan 50.000
    $batasAtasY = ceil($nilaiMaksTren / 50000) * 50000;

    $lebarSvg = 860;
    $tinggiSvg = 185;
    $padKiri = 80;
    $padKanan = 28;
    $padAtas = 14;
    $padBawah = 26;
    $lebarPlot = $lebarSvg - $padKiri - $padKanan;
    $tinggiPlot = $tinggiSvg - $padAtas - $padBawah;

    $jmlTitik = count($lm2);
    $koordinat = [];
    foreach ($lm2 as $idx => $item) {
        $x = $padKiri + ($jmlTitik > 1 ? ($idx / ($jmlTitik - 1)) * $lebarPlot : $lebarPlot / 2);
        $rasioY = $batasAtasY > 0 ? ($item['pendapatan'] / $batasAtasY) : 0;
        $y = $padAtas + $tinggiPlot - ($rasioY * $tinggiPlot);
        $koordinat[] = [
            'x' => round($x, 1),
            'y' => round($y, 1),
            'label' => $item['label'],
            'pendapatan' => $item['pendapatan'],
        ];
    }

    $polylinePoints = collect($koordinat)->map(fn ($k) => "{$k['x']},{$k['y']}")->implode(' ');
    $xAwal = $koordinat[0]['x'] ?? $padKiri;
    $xAkhir = $koordinat[count($koordinat) - 1]['x'] ?? ($padKiri + $lebarPlot);
    $yDasar = $padAtas + $tinggiPlot;
    $areaPoints = "{$xAwal},{$yDasar} {$polylinePoints} {$xAkhir},{$yDasar}";

    $maksTerlaris = max(1, (int) ($lm3->max('total_terjual') ?? 1));
@endphp

{{-- Header & Filter Periode (KF27) --}}
<div class="flex flex-wrap items-center justify-between gap-4 mb-5">
    <h1 class="text-[24px] font-bold text-teks">Dashboard Manajemen</h1>

    <form method="GET" action="{{ route('dashboard.index') }}" class="flex items-center gap-2.5">
        <label for="pilih-periode" class="text-[13px] text-teks-redup">Periode:</label>
        <select
            id="pilih-periode"
            name="periode"
            onchange="this.form.submit()"
            class="h-10 px-3.5 rounded-xl border border-garis bg-white text-[13px] font-semibold text-teks focus:outline-none focus:ring-2 focus:ring-primer/25 focus:border-primer"
        >
            @foreach ($opsiPeriode as $kode => $label)
                <option value="{{ $kode }}" @selected($periode === $kode)>
                    {{ $label }}
                </option>
            @endforeach
        </select>
    </form>
</div>

{{-- LM1 & LM6: Penjualan Hari Ini, Pendapatan Hari Ini, & Laporan Menunggu Tinjauan --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
    <div class="bg-white border border-garis rounded-2xl p-5">
        <div class="text-[13px] text-teks-redup mb-1 inline-flex items-center gap-1.5">
            <i data-lucide="receipt" class="w-4 h-4 text-primer shrink-0"></i>
            <span>Penjualan hari ini</span>
        </div>
        <div class="text-[26px] font-bold text-teks leading-tight">
            {{ $lm1['jumlah_transaksi'] }} transaksi
        </div>
        <div class="text-[12px] text-teks-redup mt-1">
            {{ \App\Support\Format::tanggalSidebar() }}
        </div>
    </div>

    <div class="bg-white border border-garis rounded-2xl p-5">
        <div class="text-[13px] text-teks-redup mb-1 inline-flex items-center gap-1.5">
            <i data-lucide="wallet" class="w-4 h-4 text-sukses shrink-0"></i>
            <span>Pendapatan hari ini</span>
        </div>
        <div class="text-[26px] font-bold text-teks leading-tight">
            {{ \App\Support\Format::rupiah($lm1['pendapatan']) }}
        </div>
        <div class="text-[12px] text-teks-redup mt-1">
            Tidak termasuk transaksi dibatalkan
        </div>
    </div>

    {{-- LM6: Laporan harian menunggu tinjauan --}}
    <a
        href="{{ route('laporan-harian.index', ['status' => 'dikirim']) }}"
        class="group bg-white border border-garis hover:border-primer/50 rounded-2xl p-5 transition flex flex-col justify-between"
    >
        <div>
            <div class="text-[13px] text-teks-redup mb-1 inline-flex items-center gap-1.5">
                <i data-lucide="file-text" class="w-4 h-4 {{ $lm6['menunggu_tinjauan'] > 0 ? 'text-primer' : 'text-teks-redup' }} shrink-0"></i>
                <span>Laporan harian menunggu tinjauan: {{ $lm6['menunggu_tinjauan'] }}</span>
            </div>
            <div class="text-[26px] font-bold {{ $lm6['menunggu_tinjauan'] > 0 ? 'text-primer' : 'text-teks' }} leading-tight">
                {{ $lm6['menunggu_tinjauan'] }} laporan
            </div>
        </div>
        <div class="text-[12px] text-primer font-semibold mt-1 inline-flex items-center gap-1 group-hover:underline">
            <span>Buka daftar laporan dikirim</span>
            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
        </div>
    </a>
</div>

{{-- LM2: Tren Pendapatan Harian --}}
<div class="bg-white border border-garis rounded-2xl p-5 mb-4">
    <div class="flex items-center justify-between gap-2 mb-3">
        <h2 class="text-[16px] font-semibold text-teks inline-flex items-center gap-2">
            <i data-lucide="trending-up" class="w-4.5 h-4.5 text-primer shrink-0"></i>
            <span>Tren pendapatan harian ({{ $periode === '7_hari' ? '7 hari terakhir' : '30 hari terakhir' }})</span>
        </h2>
    </div>

    <div class="w-full overflow-x-auto">
        <svg viewBox="0 0 {{ $lebarSvg }} {{ $tinggiSvg }}" class="w-full h-44">
            <defs>
                <linearGradient id="gradTren" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0%" stop-color="#0071E3" stop-opacity="0.20" />
                    <stop offset="100%" stop-color="#0071E3" stop-opacity="0.02" />
                </linearGradient>
            </defs>

            {{-- Garis Grid Horizontal & Label Y --}}
            @for ($step = 0; $step <= 4; $step++)
                @php
                    $nilaiY = ($batasAtasY / 4) * (4 - $step);
                    $posY = $padAtas + ($step / 4) * $tinggiPlot;
                @endphp
                <line
                    x1="{{ $padKiri }}"
                    y1="{{ $posY }}"
                    x2="{{ $lebarSvg - $padKanan }}"
                    y2="{{ $posY }}"
                    stroke="#E5E5EA"
                    stroke-width="1"
                />
                <text
                    x="{{ $padKiri - 10 }}"
                    y="{{ $posY + 4 }}"
                    text-anchor="end"
                    fill="#86868B"
                    font-size="11"
                >
                    {{ \App\Support\Format::rupiah($nilaiY) }}
                </text>
            @endfor

            {{-- Area dan Garis Tren --}}
            <polygon points="{{ $areaPoints }}" fill="url(#gradTren)" />
            <polyline
                fill="none"
                stroke="#0071E3"
                stroke-width="2.5"
                stroke-linecap="round"
                stroke-linejoin="round"
                points="{{ $polylinePoints }}"
            />

            {{-- Titik dengan nilai > 0 dan Label X --}}
            @foreach ($koordinat as $idx => $titik)
                @if ($titik['pendapatan'] > 0 || $idx === count($koordinat) - 1)
                    <circle
                        cx="{{ $titik['x'] }}"
                        cy="{{ $titik['y'] }}"
                        r="4"
                        fill="#0071E3"
                        stroke="#FFFFFF"
                        stroke-width="1.5"
                    />
                @endif

                @php
                    $tampilLabelX = $idx === 0
                        || $idx === count($koordinat) - 1
                        || ($jmlTitik > 10 ? ($idx % 7 === 0 && $idx < count($koordinat) - 3) : true);
                @endphp
                @if ($tampilLabelX)
                    <text
                        x="{{ $titik['x'] }}"
                        y="{{ $tinggiSvg - 6 }}"
                        text-anchor="middle"
                        fill="#86868B"
                        font-size="11"
                    >
                        {{ $titik['label'] }}
                    </text>
                @endif
            @endforeach
        </svg>
    </div>
</div>

{{-- Baris Bawah: LM3 (Produk Terlaris), LM4 (Stok Menipis), LM5 (Ringkasan Pembelian) --}}
<div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-stretch">
    {{-- LM3: Produk Terlaris --}}
    <div class="lg:col-span-4 bg-white border border-garis rounded-2xl p-5 flex flex-col justify-between">
        <div>
            <h2 class="text-[16px] font-semibold text-teks mb-3 inline-flex items-center gap-2">
                <i data-lucide="award" class="w-4.5 h-4.5 text-primer shrink-0"></i>
                <span>Produk terlaris</span>
            </h2>

            @if ($lm3->isEmpty())
                <div class="py-6 text-center text-[13px] text-teks-redup">
                    Belum ada produk terjual pada periode ini.
                </div>
            @else
                <div class="space-y-3">
                    @foreach ($lm3 as $index => $prod)
                        @php
                            $persen = min(100, round(((int) $prod->total_terjual / $maksTerlaris) * 100));
                        @endphp
                        <div class="flex items-start gap-3">
                            <span class="text-[12px] text-teks-redup w-3 pt-0.5">{{ $index + 1 }}</span>
                            <div class="flex-1">
                                <div class="flex items-center justify-between text-[13px] mb-1.5">
                                    <span class="font-medium text-teks">{{ $prod->nama_produk }}</span>
                                    <span class="font-bold text-teks">{{ $prod->total_terjual }}</span>
                                </div>
                                <svg viewBox="0 0 100 6" preserveAspectRatio="none" class="w-full h-1.5 bg-latar rounded-full overflow-hidden block">
                                    <rect x="0" y="0" width="{{ $persen }}" height="6" rx="3" fill="#0071E3" />
                                </svg>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- LM4: Stok Menipis --}}
    <div class="lg:col-span-4 bg-white border border-garis rounded-2xl p-5 flex flex-col justify-between">
        <div>
            <h2 class="text-[16px] font-semibold text-teks mb-3 inline-flex items-center gap-2">
                <i data-lucide="alert-triangle" class="w-4.5 h-4.5 text-bahaya shrink-0"></i>
                <span>Stok menipis</span>
            </h2>

            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-garis text-[11px] font-semibold text-teks-redup uppercase tracking-wider">
                        <th class="pb-2">BAHAN</th>
                        <th class="pb-2 text-right">SISA</th>
                        <th class="pb-2 text-right">MINIMUM</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-garis/70 text-[13px]">
                    @forelse ($lm4 as $bahan)
                        <tr>
                            <td class="py-3 font-medium text-teks">{{ $bahan->nama_bahan }}</td>
                            <td class="py-3 text-right font-bold text-[#EB5757]">
                                {{ \App\Support\Format::jumlah($bahan->stok_saat_ini, $bahan->satuan) }}
                            </td>
                            <td class="py-3 text-right text-teks-redup">
                                {{ \App\Support\Format::jumlah($bahan->ambang_minimum, $bahan->satuan) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-8 text-center text-teks-redup">
                                Seluruh stok bahan baku berada di atas ambang minimum (Aman).
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- LM5: Ringkasan Pembelian --}}
    <div class="lg:col-span-4 bg-white border border-garis rounded-2xl p-5 flex flex-col justify-between">
        <div>
            <h2 class="text-[16px] font-semibold text-teks mb-3 inline-flex items-center gap-2">
                <i data-lucide="shopping-cart" class="w-4.5 h-4.5 text-primer shrink-0"></i>
                <span>Ringkasan pembelian</span>
            </h2>

            <div class="space-y-3 text-[13px]">
                <div class="flex items-center justify-between">
                    <span class="text-teks">Diajukan</span>
                    <span class="font-bold text-teks">{{ $lm5['diajukan'] }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-teks">Disetujui</span>
                    <span class="font-bold text-teks">{{ $lm5['disetujui'] }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-teks">Diterima</span>
                    <span class="font-bold text-teks">{{ $lm5['diterima'] }}</span>
                </div>
            </div>
        </div>

        <div class="pt-4 mt-4 border-t border-garis flex items-center justify-between text-[13px]">
            <span class="text-teks-redup">Total belanja diterima</span>
            <span class="text-[15px] font-bold text-teks">
                {{ \App\Support\Format::rupiah($lm5['total_belanja_diterima']) }}
            </span>
        </div>
    </div>
</div>

{{-- Catatan kaki --}}
<div class="mt-4 flex items-center gap-2 text-[12px] text-teks-redup">
    <i data-lucide="info" class="w-4 h-4 text-teks-redup shrink-0"></i>
    <span>Seluruh nilai diambil dari data transaksi, stok, dan pembelian; transaksi berstatus Dibatalkan tidak dihitung.</span>
</div>
@endsection
