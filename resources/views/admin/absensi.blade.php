@extends('layouts.admin')

@section('judul', 'Presensi')
@section('subjudul', $tanggal->translatedFormat('l, d F Y'))

@section('konten')
@php($kotak = 'min-h-11 rounded-xl border border-garis bg-white px-3 py-2 text-base')

<x-kartu>
    <form method="GET" class="grid gap-2 md:grid-cols-[1fr_1fr_1fr_auto]">
        <input type="date" name="tanggal" value="{{ $tanggal->format('Y-m-d') }}" aria-label="Tanggal" class="{{ $kotak }}">
        <input type="search" name="cari" value="{{ $cari }}" placeholder="Cari nama atau kampus" class="{{ $kotak }}">
        <select name="lihat" aria-label="Status" class="{{ $kotak }}">
            @foreach (['semua' => 'Semua status', 'sudah' => 'Sudah presensi', 'belum' => 'Belum presensi', 'terlambat' => 'Terlambat', 'izin' => 'Sakit atau izin'] as $nilai => $label)
                <option value="{{ $nilai }}" @selected($lihat === $nilai)>{{ $label }}{{ isset($jumlah[$nilai]) ? ' ('.$jumlah[$nilai].')' : '' }}</option>
            @endforeach
        </select>
        <x-tombol>Terapkan</x-tombol>
    </form>

    @if ($tanggal->format('Y-m') <= today()->format('Y-m'))
        <x-tombol gaya="garis" kecil class="mt-2" :href="route('admin.laporan.rekap', ['bulan' => $tanggal->format('Y-m'), 'pratinjau' => 1])">
            Pratinjau rekap {{ $tanggal->translatedFormat('F Y') }}
        </x-tombol>
    @endif
</x-kartu>

<x-kartu>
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
</x-kartu>
@endsection