@extends('layouts.pembimbing')

@section('judul', 'Logbook')
@section('subjudul', $bulan->locale('id')->translatedFormat('F Y'))

@section('konten')
@include('pembimbing.kepala')

<div class="mb-3 grid grid-cols-3 gap-2">
    <x-statistik gaya="ubin" label="Jam kerja" :angka="$ringkasan['jam']" />
    <x-statistik gaya="ubin" label="Hari terisi" :angka="$ringkasan['terisi'].'/'.$ringkasan['wajib']" />
    <x-statistik gaya="ubin" label="Keaktifan" :angka="$ringkasan['persen'] !== null ? $ringkasan['persen'].'%' : '-'" />
</div>

<div class="overflow-hidden rounded-2xl border border-garis bg-white">
    <table class="w-full border-collapse text-left text-sm">
        <thead class="bg-biru text-white">
            <tr>
                <th class="w-28 px-3 py-3 md:w-40 md:px-4">Tanggal</th>
                <th class="w-28 px-3 py-3 md:w-40 md:px-4">Jam</th>
                <th class="px-3 py-3 md:px-4">Kegiatan</th>
                <th class="w-56 px-4 py-3 max-md:hidden">Pemberi tugas</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($logbook as $isi)
                @foreach ($isi as $item)
                    <tr class="border-b border-garis align-top">
                        @if ($loop->first)
                            <th rowspan="{{ $isi->count() }}" scope="rowgroup" class="bg-biru-muda px-3 py-3 text-left text-biru-tua md:px-4">
                                {{ $item->tanggal->locale('id')->translatedFormat('d M Y') }}
                            </th>
                        @endif
                        <td class="px-3 py-3 font-semibold md:px-4">{{ $item->rentangJam() }}</td>
                        <td class="px-3 py-3 md:px-4">
                            <p class="whitespace-pre-line wrap-anywhere">{{ $item->kegiatan }}</p>
                            <small class="text-abu md:hidden">{{ $item->pegawai?->nama ?? 'Tidak Ada / Lainnya' }}</small>
                        </td>
                        <td class="px-4 py-3 text-abu max-md:hidden">{{ $item->pegawai?->nama ?? 'Tidak Ada / Lainnya' }}</td>
                    </tr>
                @endforeach
            @empty
                <tr>
                    <td colspan="4" class="p-6 text-center text-abu">Tidak ada logbook pada bulan ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection