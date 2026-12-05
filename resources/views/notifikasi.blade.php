@extends('layouts.'.auth()->user()->role)

@section('judul', 'Notifikasi Web')
@section('subjudul', 'Pemberitahuan untuk kamu')

@section('konten')
<x-kartu judul="Notifikasi di HP (opsional)">
    <p class="text-abu">Supaya tetap dapat kabar walau web ditutup. Tekan Nyalakan, lalu pilih Izinkan.</p>
    <p id="status-push" class="mt-2 font-semibold"></p>

    <div class="mt-3 flex flex-wrap gap-2">
        <x-tombol type="button" id="tombol-push" kecil>Nyalakan</x-tombol>
        <form method="POST" action="{{ route('push.uji') }}">
            @csrf
            <x-tombol gaya="garis" kecil>Tes Notifikasi</x-tombol>
        </form>
    </div>
</x-kartu>

<x-kartu judul="Semua Notifikasi">
    @forelse ($daftar as $item)
        <a href="{{ route('notifikasi.buka', $item) }}" @class([
            'mt-2.5 block rounded-xl border px-3 py-3.5 text-teks',
            'border-garis' => $item->dibaca_pada,
            'border-biru bg-biru-muda' => ! $item->dibaca_pada,
        ])>
            <strong>{{ $item->judul }}</strong>
            <p class="text-abu">{{ $item->isi }}</p>
            <small class="text-abu">{{ $item->created_at->locale('id')->diffForHumans() }}</small>
        </a>
    @empty
        <p class="text-abu">Belum ada notifikasi.</p>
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