@extends('layouts.admin')

@section('judul', 'Presensi')
@section('subjudul', $tanggal->translatedFormat('l, d F Y'))

@section('konten')
@php
    $kartuHarian = [
        'sudah' => ['Sudah presensi', 'check-circle', 'hijau'],
        'belum' => ['Belum presensi', 'hourglass-split', 'kuning'],
        'izin' => ['Sakit atau izin', 'heart-pulse', 'biru'],
    ];

    $judulDaftar = [
        'semua' => 'Semua peserta',
        'sudah' => 'Sudah presensi',
        'belum' => 'Belum presensi',
        'izin' => 'Sakit atau izin',
    ][$lihat] ?? 'Semua peserta';
@endphp

<x-kartu>
    <form method="GET" class="flex items-center gap-2.5">
        <input type="hidden" name="lihat" value="{{ $lihat }}">
        <input type="date" name="tanggal" value="{{ $tanggal->format('Y-m-d') }}" aria-label="Tanggal"
            class="min-h-11 min-w-0 flex-1 rounded-xl border border-garis bg-white px-3 py-2 text-base focus:border-biru focus:outline-3 focus:outline-biru-muda">
        <x-tombol>Tampilkan</x-tombol>
    </form>

    @if ($tanggal->format('Y-m') <= today()->format('Y-m'))
        <x-tombol class="mt-2.5 w-full md:w-auto" :href="route('admin.laporan.rekap', $tanggal->format('Y-m'))">
            <i class="bi bi-download"></i> Unduh Rekap {{ $tanggal->translatedFormat('F Y') }}
        </x-tombol>
    @endif
</x-kartu>

<div class="mb-3 grid grid-cols-2 gap-2.5 md:grid-cols-3">
    @foreach ($kartuHarian as $kunci => [$nama, $bi, $warna])
        <x-statistik gaya="tautan" :ikon="$bi" :warna="$warna" :label="$nama" :angka="$jumlah[$kunci]"
            :aktif="$lihat === $kunci"
            :href="route('admin.absensi', ['tanggal' => $tanggal->format('Y-m-d'), 'lihat' => $kunci])" />
    @endforeach
</div>

<x-kartu :judul="$judulDaftar">
    @if ($lihat !== 'semua')
        <a href="{{ route('admin.absensi', ['tanggal' => $tanggal->format('Y-m-d')]) }}" class="text-sm font-semibold text-biru">Tampilkan semua peserta</a>
    @endif

    <x-tabel>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Status</th>
                    <th>Masuk</th>
                    <th>Pulang</th>
                    <th>Catatan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftar as $item)
                    @php($absen = $item->absen)
                    <tr>
                        <td>
                            <strong>{{ $item->pengajuan->user->name }}</strong><br>
                            <small class="text-abu">{{ $item->pengajuan->user->profil?->universitas }}</small>
                        </td>
                        <td><x-status :jenis="$item->status" /></td>
                        <td>@include('partials.waktu', ['waktu' => 'masuk', 'absen' => $absen])</td>
                        <td>@include('partials.waktu', ['waktu' => 'pulang', 'absen' => $absen])</td>
                        <td>
                            <div>
                                {{ $absen?->keterangan }}
                                @if ($absen?->pulang_cepat)
                                    <strong>{{ $absen->pulang_cepat }}</strong><br>
                                @endif
                                <small class="text-abu">{{ $absen?->catatan_sistem }}</small>

                                @if ($absen?->file_bukti)
                                    <br><a href="{{ route('admin.absensi.bukti', $absen) }}" target="_blank" class="font-semibold text-biru">Lihat bukti</a>
                                @endif
                            </div>
                        </td>
                        <td>
                            <x-tombol gaya="garis" kecil :href="route('admin.absensi.peserta', [$item->pengajuan, 'bulan' => $tanggal->format('Y-m')])">
                                Lihat detail
                            </x-tombol>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">Tidak ada peserta pada filter ini.</td>
                    </tr>
                @endforelse
            </tbody>
    </x-tabel>
</x-kartu>
@endsection