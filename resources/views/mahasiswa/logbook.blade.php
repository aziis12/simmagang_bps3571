@extends('layouts.mahasiswa')

@section('judul', 'Logbook')
@section('subjudul', today()->translatedFormat('l, d F Y'))

@section('konten')
<x-kartu judul="Logbook Hari Ini">
    @if ($hariIni?->status === 'disetujui')
        <p class="text-abu">Logbook hari ini sudah disetujui.</p>
    @elseif ($hariIni?->status === 'perbaikan')
        <p class="text-abu">Logbook hari ini perlu diperbaiki. Lihat di bagian Riwayat.</p>
    @elseif ($halangan)
        <p class="text-abu">{{ $halangan }}</p>
    @else
        <form method="POST" action="{{ route('mahasiswa.logbook.simpan') }}">
            @csrf
            <x-textarea label="Kegiatan" name="kegiatan" rows="5" minlength="10" maxlength="2000" required>{{ old('id') ? $hariIni?->kegiatan : old('kegiatan', $hariIni?->kegiatan) }}</x-textarea>
            <x-tombol>{{ $hariIni ? 'Simpan Perubahan' : 'Simpan' }}</x-tombol>
        </form>
        <p class="mt-3 text-sm text-abu">Hanya untuk hari ini, ditutup pukul 24.00.</p>
    @endif
</x-kartu>

<x-kartu judul="Riwayat">
    @forelse ($logbook as $item)
        <div class="mt-3.5 border-t border-garis pt-3.5">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <strong>{{ $item->tanggal->translatedFormat('l, d F Y') }}</strong>
                <x-status :jenis="$item->status" />
            </div>
            <p class="my-2 whitespace-pre-line wrap-anywhere text-abu">{{ $item->kegiatan }}</p>

            @if ($item->status === 'perbaikan')
                <x-catatan>Catatan admin: {{ $item->catatan_admin }}</x-catatan>

                <form method="POST" action="{{ route('mahasiswa.logbook.perbaiki', $item) }}">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="id" value="{{ $item->id }}">
                    <x-textarea label="Perbaikan" name="kegiatan" rows="4" minlength="10" maxlength="2000" required>{{ old('id') == $item->id ? old('kegiatan') : $item->kegiatan }}</x-textarea>
                    <x-tombol>Kirim Perbaikan</x-tombol>
                </form>
            @endif
        </div>
    @empty
        <p class="text-abu">Belum ada logbook.</p>
    @endforelse
</x-kartu>
@endsection