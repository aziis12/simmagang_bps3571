@extends('layouts.'.auth()->user()->role)

@section('judul', 'Notifikasi')
@section('subjudul', 'Pemberitahuan untuk kamu')

@section('konten')
<x-kartu>
    <div class="flex flex-wrap items-center justify-between gap-2">
        <h3 class="text-lg font-bold">Semua Notifikasi</h3>
        <div class="flex flex-wrap gap-2">
            <form method="POST" action="{{ route('push.uji') }}">
                @csrf
                <x-tombol gaya="garis" kecil>Kirim notifikasi uji</x-tombol>
            </form>
            <form method="POST" action="{{ route('notifikasi.baca-semua') }}">
                @csrf
                @method('PUT')
                <x-tombol gaya="garis" kecil>Tandai semua dibaca</x-tombol>
            </form>
        </div>
    </div>

    @forelse ($daftar as $item)
        <a href="{{ route('notifikasi.buka', $item) }}" @class([
            'mt-2.5 block rounded-xl border px-3 py-3.5 text-teks',
            'border-garis' => $item->dibaca_pada,
            'border-biru bg-biru-muda' => ! $item->dibaca_pada,
        ])>
            <strong>{{ $item->judul }}</strong>
            <p class="text-abu">{{ $item->isi }}</p>
            <small class="text-abu">{{ $item->created_at->diffForHumans() }}</small>
        </a>
    @empty
        <p class="mt-2 text-abu">Belum ada notifikasi.</p>
    @endforelse
</x-kartu>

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