@extends(auth()->check() ? 'layouts.app' : 'layouts.tamu')

@section('judul', 'Akses Ditolak')

@section('konten')
<div class="flex items-center justify-center py-16">
    <div class="bg-white border border-garis rounded-2xl p-8 max-w-md w-full text-center shadow-xs">
        <div class="w-12 h-12 rounded-full bg-bahaya-muda text-bahaya flex items-center justify-center mx-auto mb-4">
            <i data-lucide="shield-alert" class="w-6 h-6"></i>
        </div>
        <h1 class="text-[22px] font-bold text-teks mb-2">Akses Ditolak</h1>
        <p class="text-[14px] text-teks-redup mb-6">
            Anda tidak memiliki izin untuk membuka halaman ini.
        </p>
        <a
            href="{{ auth()->check() ? \App\Support\Format::berandaPeran(auth()->user()->peran) : route('login') }}"
            class="inline-flex items-center justify-center gap-2 h-10 px-5 rounded-lg bg-primer hover:bg-[#0062C4] text-white font-semibold text-[14px] transition"
        >
            <i data-lucide="arrow-left" class="w-4 h-4 shrink-0"></i>
            <span>Kembali ke Beranda</span>
        </a>
    </div>
</div>
@endsection
