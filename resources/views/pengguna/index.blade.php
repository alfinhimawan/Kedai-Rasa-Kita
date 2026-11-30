@extends('layouts.app')

@section('judul', 'Manajemen Pengguna & Peran')

@section('konten')
<div class="flex flex-wrap items-center justify-between gap-3 mb-5">
    <h1 class="text-[24px] font-bold text-teks">Manajemen Pengguna & Peran</h1>
</div>

@if ($errors->any())
    <div class="mb-5 rounded-xl bg-bahaya-muda border border-bahaya/25 px-4 py-3 text-bahaya text-[13px]">
        @foreach ($errors->all() as $pesan)
            <div>{{ $pesan }}</div>
        @endforeach
    </div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
    <div class="lg:col-span-8 bg-white border border-garis rounded-2xl overflow-hidden">
        <div class="p-5 border-b border-garis">
            <h2 class="text-[16px] font-semibold text-teks inline-flex items-center gap-2">
                <i data-lucide="users" class="w-4.5 h-4.5 text-primer shrink-0"></i>
                <span>Daftar Akun Pengguna</span>
            </h2>
        </div>

        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-garis text-[11px] font-semibold text-teks-redup uppercase tracking-wider">
                    <th class="py-3 px-5">NAMA</th>
                    <th class="py-3 px-4">EMAIL</th>
                    <th class="py-3 px-4">PERAN</th>
                    <th class="py-3 px-4">STATUS</th>
                    <th class="py-3 px-5 text-right">AKSI</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-garis/70 text-[13px]">
                @foreach ($daftarPengguna as $u)
                    <tr class="hover:bg-latar/40">
                        <td class="py-3.5 px-5 font-semibold text-teks">{{ $u->nama }}</td>
                        <td class="py-3.5 px-4 text-teks-redup">{{ $u->email }}</td>
                        <td class="py-3.5 px-4 text-teks">{{ $u->peran->label() }}</td>
                        <td class="py-3.5 px-4">
                            @if ($u->aktif)
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-sukses-muda text-sukses">
                                    Aktif
                                </span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-bahaya-muda text-bahaya">
                                    Nonaktif
                                </span>
                            @endif
                        </td>
                        <td class="py-3.5 px-5 text-right">
                            <a href="{{ route('pengguna.edit', $u) }}" class="inline-flex items-center gap-1 text-primer hover:underline font-medium">
                                <i data-lucide="square-pen" class="w-3.5 h-3.5 shrink-0"></i>
                                <span>Ubah</span>
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="lg:col-span-4 bg-white border border-garis rounded-2xl p-5">
        <h2 class="text-[16px] font-semibold text-teks mb-4">
            {{ $penggunaEdit ? 'Ubah Pengguna: ' . $penggunaEdit->nama : 'Tambah Pengguna Baru' }}
        </h2>

        <form
            method="POST"
            action="{{ $penggunaEdit ? route('pengguna.update', $penggunaEdit) : route('pengguna.store') }}"
            class="space-y-3.5"
        >
            @csrf
            @if ($penggunaEdit)
                @method('PUT')
            @endif

            <div>
                <label class="block text-[12px] font-semibold text-teks mb-1">Nama Lengkap</label>
                <input
                    type="text"
                    name="nama"
                    maxlength="100"
                    value="{{ old('nama', $penggunaEdit?->nama) }}"
                    required
                    class="w-full h-10 px-3 rounded-xl border border-garis text-[13px] text-teks"
                >
            </div>

            <div>
                <label class="block text-[12px] font-semibold text-teks mb-1">Alamat Surel</label>
                <input
                    type="email"
                    name="email"
                    maxlength="100"
                    value="{{ old('email', $penggunaEdit?->email) }}"
                    required
                    class="w-full h-10 px-3 rounded-xl border border-garis text-[13px] text-teks"
                >
            </div>

            @php
                $sedangEditAdmin = $penggunaEdit && $penggunaEdit->peran === \App\Enums\Peran::Admin;
                $opsiPeranTersedia = collect(\App\Enums\Peran::cases())->reject(
                    fn (\App\Enums\Peran $p) => ! $sedangEditAdmin && $p === \App\Enums\Peran::Admin
                );
            @endphp

            <div>
                <label class="block text-[12px] font-semibold text-teks mb-1">Peran</label>
                @if ($sedangEditAdmin)
                    <input type="hidden" name="peran" value="admin">
                    <select
                        disabled
                        class="w-full h-10 px-3 rounded-xl border border-garis bg-latar text-[13px] text-teks-redup cursor-not-allowed"
                    >
                        <option selected>Admin Sistem</option>
                    </select>
                @else
                    <select
                        name="peran"
                        class="w-full h-10 px-3 rounded-xl border border-garis bg-white text-[13px] text-teks"
                    >
                        @foreach ($opsiPeranTersedia as $opsiPeran)
                            <option
                                value="{{ $opsiPeran->value }}"
                                @selected(old('peran', $penggunaEdit?->peran->value) === $opsiPeran->value)
                            >
                                {{ $opsiPeran->label() }}
                            </option>
                        @endforeach
                    </select>
                @endif
            </div>

            <div>
                <label class="block text-[12px] font-semibold text-teks mb-1">
                    Kata Sandi {{ $penggunaEdit ? '(kosongkan bila tidak diubah)' : '(min. 8 karakter)' }}
                </label>
                <input
                    type="password"
                    name="password"
                    {{ $penggunaEdit ? '' : 'required' }}
                    class="w-full h-10 px-3 rounded-xl border border-garis text-[13px] text-teks"
                >
            </div>

            <div class="pt-1">
                @if ($sedangEditAdmin)
                    <input type="hidden" name="aktif" value="1">
                    <label class="inline-flex items-center gap-2 text-[13px] font-medium text-teks-redup cursor-not-allowed">
                        <input
                            type="checkbox"
                            checked
                            disabled
                            class="w-4 h-4 rounded text-primer"
                        >
                        <span>Akun Aktif (akun Admin Sistem tidak dapat dinonaktifkan)</span>
                    </label>
                @else
                    <label class="inline-flex items-center gap-2 text-[13px] font-medium text-teks cursor-pointer">
                        <input
                            type="checkbox"
                            name="aktif"
                            value="1"
                            @checked(old('aktif', $penggunaEdit?->aktif ?? true))
                            class="w-4 h-4 rounded text-primer"
                        >
                        <span>Akun Aktif</span>
                    </label>
                @endif
            </div>

            <div class="flex items-center justify-end gap-2 pt-2">
                @if ($penggunaEdit)
                    <a href="{{ route('pengguna.index') }}" class="h-10 px-4 rounded-xl bg-latar text-[13px] font-semibold text-teks inline-flex items-center">
                        Batal
                    </a>
                @endif
                <button type="submit" class="h-10 px-5 rounded-xl bg-primer hover:bg-[#0062C4] text-white font-semibold text-[13px] inline-flex items-center gap-1.5 cursor-pointer">
                    <i data-lucide="{{ $penggunaEdit ? 'save' : 'user-plus' }}" class="w-4 h-4 shrink-0"></i>
                    <span>{{ $penggunaEdit ? 'Simpan Perubahan' : 'Tambah Pengguna' }}</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
