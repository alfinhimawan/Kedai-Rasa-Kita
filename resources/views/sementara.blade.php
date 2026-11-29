@extends('layouts.app')

@section('judul', $judul ?? 'Halaman')

@section('konten')
<div class="mb-6">
    <h1 class="text-[24px] font-semibold text-teks">{{ $judul ?? 'Halaman' }}</h1>
</div>
<div class="bg-white border border-garis rounded-2xl p-6 text-[14px] text-teks-redup">
    Segera dibuat.
</div>
@endsection
