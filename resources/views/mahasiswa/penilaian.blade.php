@extends('layouts.mahasiswa')

@section('judul', 'Penilaian')
@section('subjudul', 'Nilai magang kamu')

@section('konten')
@if ($daftar->isNotEmpty())
    <div class="mb-3 grid grid-cols-2 gap-2.5">
        <x-statistik gaya="ubin" warna="hijau" label="Bulan dinilai" :angka="$sudah->count().'/'.$daftar->count()" />
        <x-statistik gaya="ubin" warna="biru" label="Rata-rata nilai" :angka="$rata" />
    </div>

    <x-kartu judul="Nilai bulanan">
        <x-tabel>
            <thead>
                <tr><th>Bulan</th><th>Keaktifan logbook</th><th>Nilai</th><th>Penilai</th><th>Catatan</th></tr>
            </thead>
            <tbody>
                @foreach ($daftar as $baris)
                    @php
                        $r = $baris->ringkasan;
                        $n = $baris->penilaian;
                    @endphp
                    <tr>
                        <td><strong>{{ $baris->bulan->locale('id')->translatedFormat('F Y') }}</strong></td>
                        <td>
                            <div>
                                <span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-bold whitespace-nowrap" style="background: {{ $r['warna'] }}; color: {{ $r['teks'] }}">
                                    {{ $r['persen'] !== null ? $r['persen'].'% ' : '' }}{{ $r['label'] }}
                                </span>
                                <small class="mt-1 block text-abu">{{ $r['terisi'] }}/{{ $r['wajib'] }} hari · {{ $r['kegiatan'] }} kegiatan</small>
                            </div>
                        </td>
                        <td>
                            @if ($n)
                                <strong class="text-2xl leading-none text-biru-tua">{{ $n->nilai }}</strong>
                            @else
                                <x-status jenis="menunggu">Belum dinilai</x-status>
                            @endif
                        </td>
                        <td>{{ $n?->pegawai?->nama ?? '-' }}</td>
                        <td><div class="whitespace-pre-line wrap-anywhere">{{ $n?->catatan ?: '-' }}</div></td>
                    </tr>
                @endforeach
            </tbody>
        </x-tabel>
    </x-kartu>
@else
    <x-catatan>Nilai bulanan muncul setelah magang dimulai.</x-catatan>
@endif

<x-kartu>
    @include('partials.nilai.mahasiswa')
</x-kartu>
@endsection