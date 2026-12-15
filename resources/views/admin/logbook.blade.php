@extends('layouts.admin')

@section('judul', 'Logbook')
@section('subjudul', 'Pilih mahasiswa untuk meninjau logbook')

@section('konten')
<div class="mb-3 flex flex-wrap gap-2">
    @foreach (['semua' => 'Semua', 'menunggu' => 'Menunggu tinjauan'] as $pilihan => $label)
        <x-saring :href="route('admin.logbook', ['saring' => $pilihan])" :aktif="$saring === $pilihan">
            {{ $label }} ({{ $jumlah[$pilihan] }})
        </x-saring>
    @endforeach
</div>

<x-kartu>
    @forelse ($daftar as $item)
        <a href="{{ route('admin.logbook.peserta', $item->pengajuan) }}" class="flex items-center gap-3 border-t border-garis py-3 first:border-0 first:pt-0 last:pb-0">
            <x-avatar :user="$item->pengajuan->user" ukuran="size-11" />
            <span class="min-w-0 flex-1">
                <strong class="block truncate">{{ $item->pengajuan->user->name }}</strong>
                <small class="block truncate text-abu">{{ $item->pengajuan->user->profil?->universitas }}</small>
                <small class="text-abu">{{ $item->total }} logbook, {{ $item->disetujui }} disetujui</small>
            </span>
            @if ($item->menunggu)
                <x-status jenis="menunggu">{{ $item->menunggu }} menunggu</x-status>
            @endif
            <i class="bi bi-chevron-right text-abu"></i>
        </a>
    @empty
        <p class="text-sm text-abu">Tidak ada mahasiswa pada filter ini.</p>
    @endforelse
</x-kartu>
@endsection