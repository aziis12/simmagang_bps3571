@extends('layouts.admin')

@section('judul', 'Pengajuan')
@section('subjudul', 'Daftar pengajuan magang')

@section('konten')
<div class="mb-3 flex flex-wrap gap-2">
    <x-saring :href="route('admin.pengajuan.index')" :aktif="! $status">Semua</x-saring>

        @foreach (['diajukan' => 'Diajukan', 'diproses' => 'Diproses', 'booking' => 'Lolos seleksi', 'cek_berkas' => 'Cek berkas', 'diterima' => 'Berjalan', 'selesai' => 'Sudah selesai magang', 'ditolak' => 'Ditolak', 'hangus' => 'Hangus'] as $pilihan => $label)
        <x-saring :href="route('admin.pengajuan.index', ['status' => $pilihan])" :aktif="$status === $pilihan">
            {{ $label }}
        </x-saring>
    @endforeach
</div>

<x-kartu>
    @forelse ($daftar as $item)
        <a href="{{ route('admin.pengajuan.show', $item) }}" class="flex items-center gap-3 border-t border-garis py-3 first:border-0 first:pt-0 last:pb-0">
            <x-avatar :user="$item->user" ukuran="size-11" />
            <span class="min-w-0 flex-1">
                <strong class="block truncate">{{ $item->user->name }}</strong>
                <small class="block truncate text-abu">{{ $item->user->profil?->universitas }}</small>
                <small class="block text-abu">{{ $item->tanggal_mulai->format('d/m/Y') }} sampai {{ $item->tanggal_selesai->format('d/m/Y') }}</small>
            </span>
            <x-status :jenis="$item->labelStatus()" />
        </a>
    @empty
        <p class="text-sm text-abu">Tidak ada pengajuan.</p>
    @endforelse
</x-kartu>
@endsection