@extends('layouts.admin')

@section('judul', 'Dashboard')
@section('subjudul', 'Ringkasan data magang')

@section('konten')
<div class="statistik">
    <div class="kartu">
        <div class="ikon"><i class="bi bi-people"></i></div>
        <div><h2>{{ $jumlahMahasiswa }}</h2><p>Mahasiswa terdaftar</p></div>
    </div>
    <div class="kartu">
        <div class="ikon"><i class="bi bi-hourglass-split"></i></div>
        <div><h2>{{ $menunggu }}</h2><p>Pengajuan menunggu</p></div>
    </div>
    <div class="kartu">
        <div class="ikon"><i class="bi bi-briefcase"></i></div>
        <div><h2>{{ $aktif }}</h2><p>Peserta magang aktif</p></div>
    </div>
</div>

<div class="kartu">
    <h3>Absensi Hari Ini</h3>

    @if ($hariKerja)
        <div class="aksi">
            @foreach (['hadir', 'terlambat', 'sakit', 'izin', 'alpa', 'belum'] as $status)
                <span class="status {{ $status }}">{{ ucfirst($status) }}: {{ $hariIni->get($status, 0) }}</span>
            @endforeach
        </div>
        <a href="{{ route('admin.absensi') }}">Lihat absensi</a>
    @else
        <p>Hari ini libur.</p>
    @endif
</div>

<div class="kartu">
    <h3>Perlu Ditindaklanjuti</h3>
    <div class="aksi">
        <a href="{{ route('admin.pengajuan.index') }}" class="tombol garis">{{ $menunggu }} pengajuan</a>
        <a href="{{ route('admin.logbook') }}" class="tombol garis">{{ $logbookMenunggu }} logbook</a>
        <a href="{{ route('admin.tinjauan') }}" class="tombol garis">{{ $absenDitandai }} absen ditandai</a>
    </div>
</div>

<div class="kartu">
    <h3>Mahasiswa Terbaru</h3>
    <div class="tabel">
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>NIM</th>
                    <th>Universitas</th>
                    <th>Nomor HP</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($mahasiswaBaru as $mhs)
                    <tr>
                        <td>{{ $mhs->name }}</td>
                        <td>{{ $mhs->profil?->nim }}</td>
                        <td>{{ $mhs->profil?->universitas }}</td>
                        <td>{{ $mhs->profil?->no_hp }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">Belum ada mahasiswa yang mendaftar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection