@extends('layouts.admin')

@section('judul', $pengajuan->user->name)
@section('subjudul', 'Rekap presensi '.$bulan->locale('id')->translatedFormat('F Y'))

@section('konten')
@php
    $kolom = 'rounded-xl border border-garis bg-white px-3 py-2.5 text-base focus:border-biru focus:outline-3 focus:outline-biru-muda';
    $profil = $pengajuan->user->profil;
@endphp

<x-kartu>
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <x-status :jenis="$pengajuan->labelStatus()" class="mb-2" />
            <p class="text-abu">{{ $profil?->universitas }} - {{ $profil?->jurusan }}</p>
            <p class="text-abu">NIM {{ $profil?->nim }}</p>
            <p class="text-abu">
                Periode {{ $pengajuan->tanggal_mulai->translatedFormat('d F Y') }} - {{ $pengajuan->tanggal_selesai->translatedFormat('d F Y') }}
            </p>
        </div>

        <div class="flex flex-wrap gap-2">
            <x-tombol gaya="garis" :href="route('admin.absensi')"><i class="bi bi-arrow-left"></i> Kembali</x-tombol>

            @if ($bisaUnduh)
                <x-tombol :href="route('admin.laporan.satu', [$bulan->format('Y-m'), $pengajuan])">
                    <i class="bi bi-file-earmark-pdf"></i> Unduh PDF
                </x-tombol>
            @endif
        </div>
    </div>

    <form method="GET" class="mt-4 flex flex-wrap items-center gap-2.5">
        <input type="month" name="bulan" value="{{ $bulan->format('Y-m') }}" aria-label="Bulan" class="{{ $kolom }}">
        <x-tombol gaya="garis">Tampilkan</x-tombol>
    </form>
</x-kartu>

<x-kartu judul="Ringkasan">
    <div class="flex flex-wrap gap-2">
        <x-status jenis="hadir">Hadir: {{ $ringkasan['hadir'] }}</x-status>
        <x-status jenis="terlambat">Terlambat masuk: {{ $ringkasan['terlambat'] }}</x-status>
        <x-status jenis="cepat">Pulang cepat: {{ $ringkasan['pulang_cepat'] }}</x-status>
        <x-status jenis="tidak_absen">Tanpa presensi pulang: {{ $ringkasan['tanpa_pulang'] }}</x-status>
        <x-status jenis="sakit">Sakit: {{ $ringkasan['sakit'] }}</x-status>
        <x-status jenis="izin">Izin: {{ $ringkasan['izin'] }}</x-status>
        <x-status jenis="alpa">Alpa: {{ $ringkasan['alpa'] }}</x-status>
    </div>
    <p class="mt-2 text-xs text-abu">Hadir sudah termasuk yang terlambat masuk atau pulang cepat.</p>
</x-kartu>

<x-kartu judul="Presensi Harian">
    <x-tabel>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Masuk</th>
                <th>Pulang</th>
                <th>Status</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rekap as $baris)
                @php($absen = $baris['absen'])
                <tr>
                    <td>{{ $baris['tanggal']->translatedFormat('D, d M Y') }}</td>
                    <td>@include('partials.waktu', ['waktu' => 'masuk', 'absen' => $absen])</td>
                    <td>@include('partials.waktu', ['waktu' => 'pulang', 'absen' => $absen])</td>
                    <td><x-status :jenis="$baris['status']" /></td>
                    <td>
                        {{ $absen?->keterangan }}
                        @if ($absen?->pulang_cepat)
                            <strong>{{ $absen->pulang_cepat }}</strong><br>
                        @endif
                        <small class="text-abu">{{ $absen?->catatan_sistem }}</small>

                        @if ($absen?->file_bukti)
                            <br><a href="{{ route('admin.absensi.bukti', $absen) }}" target="_blank" class="font-semibold text-biru">Lihat bukti</a>
                        @endif

                        @include('partials.aksi-absen', ['absen' => $absen])
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Tidak ada hari kerja pada bulan ini.</td>
                </tr>
            @endforelse
        </tbody>
    </x-tabel>
</x-kartu>
@endsection