@extends('layouts.admin')

@section('judul', $pengajuan->user->name)
@section('subjudul', 'Rekap presensi '.$bulan->locale('id')->translatedFormat('F Y'))

@section('konten')
@php($profil = $pengajuan->user->profil)

<x-kartu>
    <div class="flex items-start justify-between gap-3">
        <div class="min-w-0 text-sm text-abu">
            <x-status :jenis="$pengajuan->labelStatus()" class="mb-1.5" />
            <p>{{ $profil?->universitas }}, {{ $profil?->jurusan }}</p>
            <p>NIM {{ $profil?->nim }}</p>
            <p>{{ $pengajuan->tanggal_mulai->translatedFormat('d M Y') }} sampai {{ $pengajuan->tanggal_selesai->translatedFormat('d M Y') }}</p>
        </div>

        <x-tombol gaya="garis" kecil :href="route('admin.absensi')"><i class="bi bi-arrow-left"></i> Kembali</x-tombol>
    </div>

    <form method="GET" class="mt-3 flex items-center gap-2.5">
        <input type="month" name="bulan" value="{{ $bulan->format('Y-m') }}" aria-label="Bulan"
            min="{{ $bulanAwal->format('Y-m') }}" max="{{ $bulanAkhir->format('Y-m') }}"
            class="min-h-11 min-w-0 flex-1 rounded-xl border border-garis bg-white px-3 py-2 text-base focus:border-biru focus:outline-3 focus:outline-biru-muda">
        <x-tombol gaya="garis">Tampilkan</x-tombol>
    </form>

    @if ($bisaUnduh)
        <x-tombol class="mt-2.5 w-full md:w-auto" :href="route('admin.laporan.absensi', [$bulan->format('Y-m'), $pengajuan])">
            <i class="bi bi-file-earmark-pdf"></i> Unduh PDF Absensi
        </x-tombol>
    @endif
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

<x-kartu judul="Presensi harian">
    @forelse ($rekap as $baris)
        @php($absen = $baris['absen'])
        <div class="border-t border-garis py-3 first:border-0 first:pt-0 last:pb-0">
            <div class="flex items-center justify-between gap-2">
                <strong class="text-sm">{{ $baris['tanggal']->translatedFormat('D, d M Y') }}</strong>
                <x-status :jenis="$baris['status']" />
            </div>

            @if ($absen?->jam_masuk)
                <div class="mt-1.5 grid grid-cols-2 gap-3 text-sm">
                    <div><small class="block text-xs text-abu">Masuk</small>@include('partials.waktu', ['waktu' => 'masuk', 'absen' => $absen])</div>
                    <div><small class="block text-xs text-abu">Pulang</small>@include('partials.waktu', ['waktu' => 'pulang', 'absen' => $absen])</div>
                </div>
            @endif

            <div class="text-sm">
                {{ $absen?->keterangan }}
                @if ($absen?->pulang_cepat)
                    <strong>{{ $absen->pulang_cepat }}</strong><br>
                @endif
                <small class="text-abu">{{ $absen?->catatan_sistem }}</small>

                @if ($absen?->file_bukti)
                    <br><a href="{{ route('admin.absensi.bukti', $absen) }}" target="_blank" class="font-semibold text-biru">Lihat bukti</a>
                @endif

                @include('partials.aksi-absen', ['absen' => $absen])
            </div>
        </div>
    @empty
        <p class="text-sm text-abu">Tidak ada hari kerja pada bulan ini.</p>
    @endforelse
</x-kartu>
@endsection