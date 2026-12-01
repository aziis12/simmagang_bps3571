@extends('layouts.admin')

@section('judul', 'Rekap')
@section('subjudul', 'Rekap absensi dan logbook peserta')

@section('konten')
<div class="saring">
    @foreach (['aktif', 'selesai', 'semua'] as $pilihan)
        <a href="{{ route('admin.rekap.index', ['saring' => $pilihan]) }}" class="{{ $saring === $pilihan ? 'aktif' : '' }}">
            {{ ucfirst($pilihan) }}
        </a>
    @endforeach
</div>

<div class="kartu">
    <div class="tabel">
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Hadir</th>
                    <th>Terlambat</th>
                    <th>Sakit</th>
                    <th>Izin</th>
                    <th>Alpa</th>
                    <th>Logbook</th>
                    <th>Ditandai</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftar as $item)
                    @php($rekap = collect($item->rekapAbsensi()))
                    <tr>
                        <td>
                            <a href="{{ route('admin.rekap.show', $item) }}">{{ $item->user->name }}</a><br>
                            <small>{{ $item->user->profil?->universitas }}</small>
                        </td>

                        @foreach (['hadir', 'terlambat', 'sakit', 'izin', 'alpa'] as $status)
                            <td>{{ $rekap->where('status', $status)->count() }}</td>
                        @endforeach

                        <td>{{ $item->logbook->count() }}</td>
                        <td>{{ $item->absensi->filter(fn ($absen) => $absen->daftarTanda())->count() }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8">Belum ada data.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection