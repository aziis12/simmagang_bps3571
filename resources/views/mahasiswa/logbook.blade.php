@extends('layouts.mahasiswa')

@section('judul', 'Logbook')
@section('subjudul', today()->translatedFormat('l, d F Y'))

@section('konten')
<x-kartu judul="Logbook hari ini">
    @if ($hariIni?->status === 'disetujui')
        <p class="text-sm text-abu">Logbook hari ini sudah disetujui.</p>
    @elseif ($halangan)
        <p class="text-sm text-abu">{{ $halangan }}</p>
    @else
        <form method="POST" action="{{ route('mahasiswa.logbook.simpan') }}"
            data-simpan="logbook-{{ auth()->id() }}-{{ today()->format('Ymd') }}" @if ($errors->any()) data-eror @endif>
            @csrf
            <x-textarea label="Kegiatan" name="kegiatan" rows="4" minlength="10" maxlength="2000" required>{{ old('kegiatan', $hariIni?->kegiatan) }}</x-textarea>
            <x-tombol class="w-full">{{ $hariIni ? 'Simpan perubahan' : 'Simpan' }}</x-tombol>
        </form>
        <p class="mt-2 text-xs text-abu">Hanya untuk hari ini, ditutup pukul 24.00.</p>
    @endif
</x-kartu>

<x-kartu judul="Riwayat">
    @forelse ($logbook as $item)
        <div class="border-t border-garis py-3 first:border-0 first:pt-0 last:pb-0">
            <div class="flex items-center justify-between gap-2">
                <strong class="text-sm">{{ $item->tanggal->translatedFormat('D, d M Y') }}</strong>
                <x-status :jenis="$item->status" />
            </div>
            <p class="mt-1 text-sm whitespace-pre-line wrap-anywhere text-abu">{{ $item->kegiatan }}</p>
        </div>
    @empty
        <p class="text-sm text-abu">Belum ada logbook.</p>
    @endforelse
</x-kartu>
@endsection