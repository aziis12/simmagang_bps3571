<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #222; }
        h1 { font-size: 14px; text-align: center; margin: 0; }
        .sub { text-align: center; margin: 3px 0 16px; color: #555; }
        h2 { font-size: 11px; margin: 14px 0 5px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #999; padding: 4px 6px; text-align: left; vertical-align: top; }
        th { background: #e6f4fb; }
        .data td { border: 0; padding: 2px 4px; }
        .tengah { text-align: center; }
        .ttd { width: 200px; margin: 30px 0 0 auto; text-align: center; }
        .kecil { color: #777; font-size: 9px; }
    </style>
</head>
<body>
@php($rekap = collect($pengajuan->rekapBulan($bulan)))
@php($logbook = $pengajuan->logbookBulan($bulan))
@php($profil = $pengajuan->user->profil)
@php($labelMasuk = ['tepat' => 'Tepat waktu', 'terlambat' => 'Terlambat'])
@php($labelPulang = ['normal' => 'Normal', 'cepat' => 'Pulang cepat', 'tidak_absen' => 'Tidak presensi pulang'])
@php($labelKerja = ['wfo' => 'WFO', 'wfa' => 'WFA', 'tanpa_lokasi' => 'Tanpa lokasi'])
@php($hariMasuk = $rekap->where('status', 'hadir')->pluck('absen')->filter())

<h1>LAPORAN KEHADIRAN DAN KEGIATAN MAGANG</h1>
<p class="sub">BPS Kota Kediri - {{ $bulan->copy()->locale('id')->translatedFormat('F Y') }}</p>

<table class="data">
    <tr><td width="110">Nama</td><td>: {{ $pengajuan->user->name }}</td></tr>
    <tr><td>NIM</td><td>: {{ $profil?->nim }}</td></tr>
    <tr><td>Universitas</td><td>: {{ $profil?->universitas }}</td></tr>
    <tr><td>Jurusan</td><td>: {{ $profil?->jurusan }}</td></tr>
    <tr><td>Periode magang</td><td>: {{ $pengajuan->tanggal_mulai->copy()->locale('id')->translatedFormat('d F Y') }} - {{ $pengajuan->tanggal_selesai->copy()->locale('id')->translatedFormat('d F Y') }}</td></tr>
    <tr><td>Pembimbing</td><td>: {{ $pengajuan->nama_pembimbing }}</td></tr>
</table>

<h2>Ringkasan Kehadiran</h2>
<table>
    <tr>
        <th class="tengah">Hadir</th>
        <th class="tengah">Terlambat masuk</th>
        <th class="tengah">Pulang cepat</th>
        <th class="tengah">Tanpa presensi pulang</th>
        <th class="tengah">Sakit</th>
        <th class="tengah">Izin</th>
        <th class="tengah">Alpa</th>
        <th class="tengah">Logbook</th>
    </tr>
    <tr>
        <td class="tengah">{{ $rekap->where('status', 'hadir')->count() }}</td>
        <td class="tengah">{{ $rekap->where('masuk', 'terlambat')->count() }}</td>
        <td class="tengah">{{ $rekap->where('pulang', 'cepat')->count() }}</td>
        <td class="tengah">{{ $rekap->where('pulang', 'tidak_absen')->count() }}</td>
        <td class="tengah">{{ $rekap->where('status', 'sakit')->count() }}</td>
        <td class="tengah">{{ $rekap->where('status', 'izin')->count() }}</td>
        <td class="tengah">{{ $rekap->where('status', 'alpa')->count() }}</td>
        <td class="tengah">{{ $logbook->count() }}</td>
    </tr>
</table>
<p class="kecil">Hadir sudah termasuk yang terlambat masuk atau pulang cepat.</p>
<p>
    Presensi masuk WFO: <strong>{{ $hariMasuk->filter(fn ($item) => $item->labelKerja('masuk') === 'wfo')->count() }} hari</strong>,
    WFA: <strong>{{ $hariMasuk->filter(fn ($item) => $item->labelKerja('masuk') === 'wfa')->count() }} hari</strong>
</p>

<h2>Presensi Harian</h2>
<table>
    <thead>
        <tr>
            <th>Tanggal</th>
            <th>Masuk</th>
            <th>Pulang</th>
            <th>Status</th>
            <th>Keterangan</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($rekap as $baris)
            @php($absen = $baris['absen'])
            <tr>
                <td>{{ $baris['tanggal']->copy()->locale('id')->translatedFormat('D, d M Y') }}</td>
                <td>
                    {{ substr($absen?->jam_masuk ?? '-', 0, 5) }}
                    @if ($baris['masuk'])
                        <div class="kecil">{{ $labelMasuk[$baris['masuk']] ?? '' }}</div>
                    @endif
                    @if ($absen?->labelKerja('masuk'))
                        <div><strong>{{ $labelKerja[$absen->labelKerja('masuk')] }}</strong></div>
                        @if ($absen->alasan_masuk)
                            <div class="kecil">Alasan: {{ $absen->alasan_masuk }}</div>
                        @endif
                    @endif
                </td>
                <td>
                    {{ substr($absen?->jam_pulang ?? '-', 0, 5) }}
                    @if ($baris['pulang'])
                        <div class="kecil">{{ $labelPulang[$baris['pulang']] ?? '' }}</div>
                    @endif
                    @if ($absen?->labelKerja('pulang'))
                        <div><strong>{{ $labelKerja[$absen->labelKerja('pulang')] }}</strong></div>
                        @if ($absen->alasan_pulang)
                            <div class="kecil">Alasan: {{ $absen->alasan_pulang }}</div>
                        @endif
                    @endif
                </td>
                <td>{{ ucfirst($baris['status']) }}</td>
                <td>
                    {{ $absen?->keterangan }}
                    @if ($absen?->pulang_cepat) {{ $absen->pulang_cepat }} @endif
                    @if ($absen?->tinjauan === 'ditolak') (Ditolak admin) @endif
                    @foreach ($absen?->daftarTanda() ?? [] as $tanda)
                        <div class="kecil">{{ $tanda }}</div>
                    @endforeach
                </td>
            </tr>
        @empty
            <tr><td colspan="5">Tidak ada hari kerja pada bulan ini.</td></tr>
        @endforelse
    </tbody>
</table>

<h2>Logbook Kegiatan</h2>
<table>
    <thead>
        <tr>
            <th width="80">Tanggal</th>
            <th>Kegiatan</th>
            <th width="60">Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($logbook as $item)
            <tr>
                <td>{{ $item->tanggal->copy()->locale('id')->translatedFormat('d M Y') }}</td>
                <td>{!! nl2br(e($item->kegiatan)) !!}</td>
                <td>{{ ucfirst($item->status) }}</td>
            </tr>
        @empty
            <tr><td colspan="3">Belum ada logbook pada bulan ini.</td></tr>
        @endforelse
    </tbody>
</table>

<div class="ttd">
    Kediri, {{ today()->locale('id')->translatedFormat('d F Y') }}<br>
    Pembimbing,<br><br><br><br>
    {{ $pengajuan->nama_pembimbing ?? '(................................)' }}
</div>
</body>
</html>