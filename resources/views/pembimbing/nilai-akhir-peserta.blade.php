@extends('layouts.pembimbing')

@section('judul', 'Nilai akhir')
@section('subjudul', $pengajuan->user->name)

@section('konten')
<a href="{{ route('pembimbing.nilai-akhir', ['arsip' => $bacaSaja ? 1 : null]) }}" class="mb-3 inline-flex items-center gap-1.5 text-sm font-semibold text-biru">
    <i class="bi bi-arrow-left"></i> Kembali ke daftar nilai akhir
</a>

<div class="mb-4 flex items-center gap-3 rounded-2xl border border-garis bg-white p-4">
    <x-avatar :user="$pengajuan->user" />
    <div class="min-w-0">
        <strong class="block truncate">{{ $pengajuan->user->name }}</strong>
        <small class="block truncate text-abu">{{ $pengajuan->user->profil?->universitas }}</small>
    </div>
</div>

<div class="max-w-2xl">
    @include('partials.nilai.pembimbing', ['bacaSaja' => $bacaSaja])
</div>
@endsection
