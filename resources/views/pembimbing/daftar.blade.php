@extends('layouts.pembimbing')

@section('judul', 'Peserta')
@section('subjudul', 'Klik nama untuk melihat logbook')

@section('konten')
<div class="mb-3 flex flex-wrap gap-2">
    <x-saring :href="route('pembimbing.peserta.daftar')" :aktif="! $arsip">Peserta berjalan</x-saring>
    <x-saring :href="route('pembimbing.peserta.daftar', ['arsip' => 1])" :aktif="$arsip">Sudah selesai magang</x-saring>
</div>

<div class="divide-y divide-garis rounded-2xl border border-garis bg-white">
    @forelse ($daftar as $p)
        <a href="{{ route('pembimbing.peserta', $p) }}" class="flex items-center gap-3 p-4">
            <x-avatar :user="$p->user" />
            <span class="min-w-0 flex-1">
                <strong class="block truncate">{{ $p->user->name }}</strong>
                <small class="block truncate text-abu">{{ $p->user->profil?->universitas }}</small>
                <small class="block text-abu">{{ $p->tanggal_mulai->translatedFormat('d M Y') }} - {{ $p->tanggal_selesai->translatedFormat('d M Y') }}</small>
            </span>
            <x-status :jenis="$p->selesai() ? 'selesai' : 'diterima'">{{ $p->selesai() ? 'Selesai' : 'Aktif' }}</x-status>
            <i class="bi bi-chevron-right text-abu"></i>
        </a>
    @empty
        <p class="p-6 text-center text-sm text-abu">Belum ada anak didik yang sudah mulai magang.</p>
    @endforelse
</div>
@endsection