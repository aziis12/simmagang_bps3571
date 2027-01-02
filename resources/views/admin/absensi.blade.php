@extends('layouts.admin')

@section('judul', 'Presensi')
@section('subjudul', $arsip ? 'Arsip presensi peserta yang selesai magang' : $tanggal->translatedFormat('l, d F Y'))

@section('konten')
@php($kotak = 'h-10 rounded-lg border border-garis bg-white px-3 text-sm')

<div class="mb-3 flex flex-wrap gap-2">
    <x-saring :href="route('admin.absensi', ['tanggal' => $tanggal->format('Y-m-d'), 'cari' => $cari])" :aktif="! $arsip">Presensi</x-saring>
    <x-saring :href="route('admin.absensi', ['arsip' => 1, 'cari' => $cari])" :aktif="$arsip">Sudah selesai magang</x-saring>
</div>

<x-kartu>
    <form method="GET" class="flex flex-wrap items-end gap-2 rounded-xl bg-latar p-3">
        @if ($arsip)
            <input type="hidden" name="arsip" value="1">
        @else
        <label class="grid gap-1 text-xs font-medium text-abu">Tanggal
            <input type="date" name="tanggal" value="{{ $tanggal->format('Y-m-d') }}" aria-label="Tanggal" class="{{ $kotak }}">
        </label>
        <label class="grid min-w-44 gap-1 text-xs font-medium text-abu">Status presensi
            <select name="lihat" aria-label="Status" class="{{ $kotak }}">
            @foreach (['semua' => 'Semua status', 'sudah' => 'Sudah presensi', 'belum' => 'Belum presensi', 'terlambat' => 'Terlambat', 'izin' => 'Sakit atau izin'] as $nilai => $label)
                <option value="{{ $nilai }}" @selected($lihat === $nilai)>{{ $label }}{{ isset($jumlah[$nilai]) ? ' ('.$jumlah[$nilai].')' : '' }}</option>
            @endforeach
            </select>
        </label>
        @endif
        <label class="grid min-w-48 flex-1 gap-1 text-xs font-medium text-abu">Nama atau kampus
            <input type="search" name="cari" value="{{ $cari }}" placeholder="Cari nama atau kampus" class="{{ $kotak }}">
        </label>
        <x-tombol kecil>Terapkan</x-tombol>
    </form>

    @if (! $arsip && $tanggal->format('Y-m') <= today()->format('Y-m'))
        <x-tombol gaya="garis" kecil class="mt-2" :href="route('admin.laporan.rekap', ['bulan' => $tanggal->format('Y-m'), 'pratinjau' => 1])">
            Pratinjau rekap {{ $tanggal->translatedFormat('F Y') }}
        </x-tombol>
    @endif
</x-kartu>

<x-kartu>
    @if ($arsip)
    <x-tabel>
        <thead>
            <tr><th>Nama</th><th>Masa magang</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @forelse ($daftar as $item)
                <tr>
                    <td><strong>{{ $item->pengajuan->user->name }}</strong><br><small class="text-abu">{{ $item->pengajuan->user->profil?->universitas }}</small></td>
                    <td>{{ $item->pengajuan->tanggal_mulai->translatedFormat('d M Y') }} – {{ $item->pengajuan->tanggal_selesai->translatedFormat('d M Y') }}</td>
                    <td><x-tombol gaya="garis" kecil :href="route('admin.absensi.peserta', [$item->pengajuan, 'bulan' => $item->pengajuan->tanggal_selesai->format('Y-m')])">Lihat riwayat</x-tombol></td>
                </tr>
            @empty
                <tr><td colspan="3">Belum ada peserta yang selesai magang.</td></tr>
            @endforelse
        </tbody>
    </x-tabel>
    @else
    <x-tabel>
        <thead>
            <tr><th>Nama</th><th>Status</th><th>Masuk</th><th>Pulang</th><th>Catatan</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @forelse ($daftar as $item)
                @php($absen = $item->absen)
                <tr>
                    <td><strong>{{ $item->pengajuan->user->name }}</strong><br><small class="text-abu">{{ $item->pengajuan->user->profil?->universitas }}</small></td>
                    <td><x-status :jenis="$item->status" /></td>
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
                    <td><x-tombol gaya="garis" kecil :href="route('admin.absensi.peserta', [$item->pengajuan, 'bulan' => $tanggal->format('Y-m')])">Detail</x-tombol></td>
                </tr>
            @empty
                <tr><td colspan="6">Tidak ada peserta pada filter ini.</td></tr>
            @endforelse
        </tbody>
    </x-tabel>
    @endif
</x-kartu>
@endsection