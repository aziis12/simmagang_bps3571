@extends('layouts.pembimbing')

@section('judul', 'Penilaian')
@section('subjudul', $bulan->locale('id')->translatedFormat('F Y'))

@section('konten')
@include('pembimbing.kepala')

<x-kartu judul="Nilai bulanan">
    @if ($bisaDinilai)
        <form method="POST" action="{{ route('pembimbing.nilai', $pengajuan) }}">
            @csrf
            @method('PUT')
            <input type="hidden" name="bulan" value="{{ $bulan->format('Y-m') }}">
            <x-input label="Nilai (0 sampai 100)" type="number" name="nilai" min="0" max="100" required value="{{ old('nilai', $penilaian?->nilai) }}" />
            <x-textarea label="Catatan (boleh kosong)" name="catatan" rows="3" maxlength="1000">{{ old('catatan', $penilaian?->catatan) }}</x-textarea>
            <x-tombol class="w-full">{{ $penilaian ? 'Ubah nilai' : 'Simpan nilai' }}</x-tombol>
        </form>
    @else
        <p class="text-sm text-abu">Bisa dinilai setelah bulan ini selesai atau masa magangnya berakhir.</p>
    @endif
</x-kartu>
@endsection