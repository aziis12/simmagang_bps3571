@extends('layouts.'.auth()->user()->role)

@section('judul', 'Notifikasi')
@section('subjudul', 'Pemberitahuan untuk kamu')

@section('konten')
<div class="mb-3">
    @forelse ($daftar as $item)
        <a href="{{ route('notifikasi.buka', $item) }}" @class([
            'mb-2 flex gap-3 rounded-2xl border p-3.5 text-teks',
            'border-garis bg-white' => $item->dibaca_pada,
            'border-biru bg-biru-muda' => ! $item->dibaca_pada,
        ])>
            <span class="mt-1.5 size-2 flex-none rounded-full {{ $item->dibaca_pada ? 'bg-transparent' : 'bg-biru' }}"></span>
            <span class="min-w-0 flex-1">
                <strong class="block text-sm">{{ $item->judul }}</strong>
                <span class="block text-sm text-abu">{{ $item->isi }}</span>
                <small class="text-xs text-abu">{{ $item->created_at->locale('id')->diffForHumans() }}</small>
            </span>
        </a>
    @empty
        <x-kartu>
            <p class="text-center text-sm text-abu">Belum ada notifikasi.</p>
        </x-kartu>
    @endforelse
</div>

@if ($daftar->hasPages())
    <div class="flex flex-wrap gap-2">
        @if ($daftar->previousPageUrl())
            <x-tombol gaya="garis" :href="$daftar->previousPageUrl()">Sebelumnya</x-tombol>
        @endif
        @if ($daftar->nextPageUrl())
            <x-tombol gaya="garis" :href="$daftar->nextPageUrl()">Berikutnya</x-tombol>
        @endif
    </div>
@endif
@endsection