@extends('layouts.admin')

@section('judul', $pengajuan->user->name)
@section('subjudul', 'Rekap presensi '.$bulan->locale('id')->translatedFormat('F Y'))

@section('konten')
@php($kotak = 'min-h-11 rounded-xl border border-garis bg-white px-3 py-2 text-base')

<x-kartu>
    <p class="mb-3 text-sm text-abu">{{ $pengajuan->user->profil?->universitas }}, NIM {{ $pengajuan->user->profil?->nim }}</p>

    <form method="GET" class="grid gap-2 md:grid-cols-[1fr_1fr_auto]">
        <input type="month" name="bulan" value="{{ $bulan->format('Y-m') }}" min="{{ $bulanAwal->format('Y-m') }}" max="{{ $bulanAkhir->format('Y-m') }}" aria-label="Bulan" class="{{ $kotak }}">
        <select name="status" aria-label="Status" class="{{ $kotak }}">
            @foreach (['' => 'Semua status', 'hadir' => 'Hadir', 'terlambat' => 'Terlambat masuk', 'cepat' => 'Pulang sebelum waktunya', 'sakit' => 'Sakit', 'izin' => 'Izin', 'alpa' => 'Alpa'] as $nilai => $label)
                <option value="{{ $nilai }}" @selected($status === $nilai)>{{ $label }}</option>
            @endforeach
        </select>
        <x-tombol>Terapkan</x-tombol>
    </form>

    <div class="mt-3 flex flex-wrap gap-2">
        <x-tombol gaya="garis" kecil :href="route('admin.absensi')">Kembali</x-tombol>
        @if ($bisaUnduh)
            <x-tombol kecil :href="route('admin.laporan.absensi', ['bulan' => $bulan->format('Y-m'), 'pengajuan' => $pengajuan, 'pratinjau' => 1])">Pratinjau PDF</x-tombol>
        @endif
    </div>
</x-kartu>

<x-kartu judul="Ringkasan">
    <div class="flex flex-wrap gap-2">
        <x-status jenis="hadir">Hadir: {{ $ringkasan['hadir'] }}</x-status>
        <x-status jenis="terlambat">Terlambat: {{ $ringkasan['terlambat'] }}</x-status>
        <x-status jenis="cepat">Pulang cepat: {{ $ringkasan['pulang_cepat'] }}</x-status>
        <x-status jenis="sakit">Sakit: {{ $ringkasan['sakit'] }}</x-status>
        <x-status jenis="izin">Izin: {{ $ringkasan['izin'] }}</x-status>
        <x-status jenis="alpa">Alpa: {{ $ringkasan['alpa'] }}</x-status>
    </div>
</x-kartu>

<x-kartu judul="Presensi harian">
    <x-tabel>
        <thead>
            <tr><th>Tanggal</th><th>Status</th><th>Masuk</th><th>Pulang</th><th>Keterangan</th></tr>
        </thead>
        <tbody>
            @forelse ($rekap as $baris)
                @php($absen = $baris['absen'])
                <tr>
                    <td><strong>{{ $baris['tanggal']->translatedFormat('D, d M Y') }}</strong></td>
                    <td><x-status :jenis="$baris['status']" /></td>
                    <td>@include('partials.waktu', ['waktu' => 'masuk', 'absen' => $absen])</td>
                    <td>@include('partials.waktu', ['waktu' => 'pulang', 'absen' => $absen])</td>
                    <td>
                        <div>
                            {{ $absen?->keterangan ?? $absen?->pulang_cepat }}
                            <small class="block text-abu">{{ $absen?->catatan_sistem }}</small>
                            @if ($absen?->file_bukti)
                                <a href="{{ route('admin.absensi.bukti', $absen) }}" target="_blank" class="font-semibold text-biru">Lihat bukti</a>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">Tidak ada data pada filter ini.</td></tr>
            @endforelse
        </tbody>
    </x-tabel>
</x-kartu>
@endsection