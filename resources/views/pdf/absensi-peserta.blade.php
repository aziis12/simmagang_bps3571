<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        @page { margin: 24px 28px; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 9px; color: #1f2937; }
        h1 { margin: 0; text-align: center; font-size: 15px; }
        .judul { margin: 3px 0 12px; text-align: center; color: #64748b; font-size: 10px; }
        .identitas { width: 100%; margin-bottom: 10px; }
        .identitas td { padding: 2px 4px; vertical-align: top; }
        .ringkas { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        .ringkas td { border: 1px solid #94a3b8; padding: 5px 3px; text-align: center; }
        .ringkas strong { display: block; font-size: 12px; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th, table.data td { border: 1px solid #94a3b8; padding: 4px 5px; vertical-align: top; }
        table.data th { background: #dbeafe; font-size: 8px; }
        .tengah { text-align: center; }
        .kecil { color: #64748b; font-size: 8px; }
        .ttd { width: 180px; margin: 24px 0 0 auto; text-align: center; }
    </style>
</head>
<body>
@php
    $rekap = collect($pengajuan->rekapBulan($bulan));
    $profil = $pengajuan->user->profil;
    $labelMasuk = ['tepat' => 'Tepat waktu', 'terlambat' => 'Terlambat'];
    $labelPulang = ['normal' => 'Normal', 'cepat' => 'Pulang cepat', 'tidak_absen' => 'Tanpa pulang'];
@endphp

<h1>REKAP ABSENSI MAGANG</h1>
<p class="judul">BPS Kota Kediri - {{ $bulan->locale('id')->translatedFormat('F Y') }}</p>

<table class="identitas">
    <tr><td width="100">Nama</td><td>: {{ $pengajuan->user->name }}</td></tr>
    <tr><td>NIM</td><td>: {{ $profil?->nim ?? '-' }}</td></tr>
    <tr><td>Universitas</td><td>: {{ $profil?->universitas ?? '-' }}</td></tr>
    <tr><td>Periode Magang</td><td>: {{ $pengajuan->tanggal_mulai->locale('id')->translatedFormat('d F Y') }} - {{ $pengajuan->tanggal_selesai->locale('id')->translatedFormat('d F Y') }}</td></tr>
</table>

<table class="ringkas">
    <tr>
        <td><strong>{{ $rekap->where('status', 'hadir')->count() }}</strong>Hadir</td>
        <td><strong>{{ $rekap->where('masuk', 'terlambat')->count() }}</strong>Terlambat</td>
        <td><strong>{{ $rekap->where('pulang', 'cepat')->count() }}</strong>Pulang cepat</td>
        <td><strong>{{ $rekap->where('status', 'sakit')->count() }}</strong>Sakit</td>
        <td><strong>{{ $rekap->where('status', 'izin')->count() }}</strong>Izin</td>
        <td><strong>{{ $rekap->where('status', 'alpa')->count() }}</strong>Alpa</td>
    </tr>
</table>

<table class="data">
    <thead>
        <tr>
            <th width="80">Tanggal</th>
            <th width="75">Masuk</th>
            <th width="75">Pulang</th>
            <th width="55">Status</th>
            <th>Keterangan</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($rekap as $baris)
            @php($absen = $baris['absen'])
            <tr>
                <td>{{ $baris['tanggal']->locale('id')->translatedFormat('D, d/m/Y') }}</td>
                <td>
                    {{ substr($absen?->jam_masuk ?? '-', 0, 5) }}
                    @if ($baris['masuk'])
                        <div class="kecil">{{ $labelMasuk[$baris['masuk']] }}</div>
                    @endif
                </td>
                <td>
                    {{ substr($absen?->jam_pulang ?? '-', 0, 5) }}
                    @if ($baris['pulang'])
                        <div class="kecil">{{ $labelPulang[$baris['pulang']] }}</div>
                    @endif
                </td>
                <td class="tengah">{{ ucfirst($baris['status']) }}</td>
                <td>
                    {{ $absen?->keterangan }}
                    @if ($absen?->alasan_masuk)
                        <div class="kecil">Alasan masuk: {{ $absen->alasan_masuk }}</div>
                    @endif
                    @if ($absen?->alasan_pulang)
                        <div class="kecil">Alasan pulang: {{ $absen->alasan_pulang }}</div>
                    @endif
                    @if ($absen?->pulang_cepat)
                        <div class="kecil">{{ $absen->pulang_cepat }}</div>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="tengah">Tidak ada hari kerja pada bulan ini.</td></tr>
        @endforelse
    </tbody>
</table>

<div class="ttd">
    Kediri, {{ today()->locale('id')->translatedFormat('d F Y') }}<br>
    Pembimbing,<br><br><br>
    {{ $pengajuan->nama_pembimbing ?? '(................................)' }}
</div>
</body>
</html>
