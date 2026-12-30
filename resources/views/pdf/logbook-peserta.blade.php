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
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #94a3b8; padding: 5px; vertical-align: top; }
        th { background: #dbeafe; font-size: 8px; }
        .teks { white-space: pre-line; word-wrap: break-word; }
        .tengah { text-align: center; }
        .ttd { width: 180px; margin: 24px 0 0 auto; text-align: center; }
    </style>
</head>
<body>
@php($profil = $pengajuan->user->profil)

<h1>LOGBOOK KEGIATAN MAGANG</h1>
<p class="judul">
    BPS Kota Kediri
    @if ($bulan)
        - {{ $bulan->locale('id')->translatedFormat('F Y') }}
    @endif
</p>

<table class="identitas">
    <tr><td width="100">Nama</td><td>: {{ $pengajuan->user->name }}</td></tr>
    <tr><td>NIM</td><td>: {{ $profil?->nim ?? '-' }}</td></tr>
    <tr><td>Universitas</td><td>: {{ $profil?->universitas ?? '-' }}</td></tr>
    <tr><td>Periode Magang</td><td>: {{ $pengajuan->tanggal_mulai->locale('id')->translatedFormat('d F Y') }} - {{ $pengajuan->tanggal_selesai->locale('id')->translatedFormat('d F Y') }}</td></tr>
</table>

@include('pdf.partials.tabel-logbook', ['logbook' => $logbook])

@php($n = $pengajuan->penilaian->firstWhere('bulan', $bulan->format('Y-m')))
<p><strong>Nilai pembimbing:</strong> {{ $n?->nilai ?? 'Belum dinilai' }}</p>
@if ($n?->catatan)
    <p class="teks">Catatan: {{ $n->catatan }}</p>
@endif

<div class="ttd">
    Kediri, {{ today()->locale('id')->translatedFormat('d F Y') }}<br>
    Pembimbing,<br><br><br>
    {{ $pengajuan->nama_pembimbing ?? '(................................)' }}
</div>
</body>
</html>