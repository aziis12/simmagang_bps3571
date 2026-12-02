@extends('layouts.'.auth()->user()->role)

@section('judul', 'Notifikasi')
@section('subjudul', 'Pemberitahuan untuk kamu')

@section('konten')
<div class="kartu">
    <div class="kepala-baris">
        <h3>Semua Notifikasi</h3>
        <div class="aksi">
            <form method="POST" action="{{ route('push.uji') }}">
                @csrf
                <button type="submit" class="tombol garis kecil">Kirim notifikasi uji</button>
            </form>
            <form method="POST" action="{{ route('notifikasi.baca-semua') }}">
                @csrf
                @method('PUT')
                <button type="submit" class="tombol garis kecil">Tandai semua dibaca</button>
            </form>
        </div>
    </div>

    @forelse ($daftar as $item)
        <a href="{{ route('notifikasi.buka', $item) }}" class="notif {{ $item->dibaca_pada ? '' : 'baru' }}">
            <strong>{{ $item->judul }}</strong>
            <p>{{ $item->isi }}</p>
            <small>{{ $item->created_at->diffForHumans() }}</small>
        </a>
    @empty
        <p>Belum ada notifikasi.</p>
    @endforelse
</div>

@if ($daftar->hasPages())
    <div class="aksi">
        @if ($daftar->previousPageUrl())
            <a href="{{ $daftar->previousPageUrl() }}" class="tombol garis">Sebelumnya</a>
        @endif
        @if ($daftar->nextPageUrl())
            <a href="{{ $daftar->nextPageUrl() }}" class="tombol garis">Berikutnya</a>
        @endif
    </div>
@endif
@endsection