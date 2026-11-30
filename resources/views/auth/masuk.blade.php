@extends('layouts.tamu')

@section('judul', 'Masuk ke Sistem')

@section('konten')
<div class="min-h-screen flex flex-col lg:flex-row">
    {{-- Panel kiri gelap --}}
    <div class="lg:w-1/2 bg-teks text-white p-10 lg:p-14 flex flex-col justify-between">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-primer flex items-center justify-center shadow-sm text-white">
                <svg data-lucide="coffee" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M10 2v2"/><path d="M14 2v2"/><path d="M16 8a1 1 0 0 1 1 1v8a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V9a1 1 0 0 1 1-1h14a4 4 0 1 1 0 8h-1"/><path d="M6 2v2"/>
                </svg>
            </div>
            <span class="text-[15px] font-semibold tracking-tight text-white/90">Kedai Rasa Kita</span>
        </div>

        <div class="my-12 lg:my-0">
            <h1 class="text-[36px] lg:text-[40px] font-bold tracking-tight text-white leading-tight mb-4">
                Kedai Rasa Kita.
            </h1>
            <p class="text-[#98989D] text-[15px] leading-relaxed max-w-md">
                Sistem Informasi Manajemen Terintegrasi untuk operasional kasir, stok, dan laporan dalam satu tempat.
            </p>
        </div>

        <div class="text-[#6E6E73] text-[12px]">
            © 2026 Kedai Rasa Kita • Sistem Informasi Operasional
        </div>
    </div>

    {{-- Panel kanan form login --}}
    <div class="flex-1 bg-latar flex items-center justify-center p-6 lg:p-12">
        <div class="w-full max-w-105 bg-white rounded-3xl border border-garis/80 shadow-[0_10px_35px_rgba(0,0,0,0.05)] p-8 lg:p-10">
            <h2 class="text-[24px] font-bold text-teks">Masuk ke Sistem</h2>
            <p class="text-[13px] text-teks-redup mt-1.5 mb-7">
                Silakan masuk menggunakan akun staf terdaftar.
            </p>

            @if ($errors->any())
                <div class="mb-5 rounded-xl bg-bahaya-muda border border-bahaya/25 px-4 py-3 flex items-start gap-2.5 text-bahaya text-[13px]">
                    <span class="w-4 h-4 rounded-full bg-bahaya text-white flex items-center justify-center text-[11px] font-bold shrink-0 mt-0.5">!</span>
                    <div>
                        @foreach ($errors->all() as $pesan)
                            <div>{{ $pesan }}</div>
                        @endforeach
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-[12px] font-semibold text-teks mb-1.5">
                        Alamat Surel
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-teks-redup pointer-events-none">
                            <i data-lucide="mail" class="w-4 h-4"></i>
                        </span>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            placeholder="kasir1@kedairasakita.id"
                            required
                            autofocus
                            class="w-full h-11 pl-10 pr-3.5 rounded-xl border border-garis bg-white text-[14px] text-teks placeholder:text-teks-redup/60 focus:outline-none focus:ring-2 focus:ring-primer/25 focus:border-primer"
                        >
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-[12px] font-semibold text-teks mb-1.5">
                        Kata Sandi
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-teks-redup pointer-events-none">
                            <i data-lucide="lock" class="w-4 h-4"></i>
                        </span>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            placeholder="••••••••••••"
                            required
                            class="w-full h-11 pl-10 pr-10 rounded-xl border border-garis bg-white text-[14px] text-teks placeholder:text-teks-redup/60 focus:outline-none focus:ring-2 focus:ring-primer/25 focus:border-primer"
                        >
                        <button
                            type="button"
                            onclick="const i = document.getElementById('password'); i.type = i.type === 'password' ? 'text' : 'password';"
                            class="absolute inset-y-0 right-0 px-3 flex items-center text-teks-redup hover:text-teks cursor-pointer"
                            aria-label="Tampilkan kata sandi"
                        >
                            <i data-lucide="eye" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>

                <div class="pt-2">
                    <button
                        type="submit"
                        class="w-full h-11 rounded-xl bg-primer hover:bg-[#0062C4] text-white font-semibold text-[14px] inline-flex items-center justify-center gap-2 transition cursor-pointer"
                    >
                        <i data-lucide="log-in" class="w-4 h-4 shrink-0"></i>
                        <span>Masuk</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
