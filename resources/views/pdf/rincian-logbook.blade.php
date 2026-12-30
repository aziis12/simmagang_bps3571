<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        @page { margin: 24px 28px; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 8.5px; color: #1f2937; }
        h1 { margin: 0 0 3px; text-align: center; font-size: 14px; }
        .judul { margin: 0 0 12px; text-align: center; color: #64748b; font-size: 10px; }
        h2 { margin: 12px 0 5px; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #94a3b8; padding: 4px; vertical-align: top; }
        th { background: #dbeafe; }
        tr { page-break-inside: avoid; }
        .teks { white-space: pre-line; word-wrap: break-word; }
        .tengah { text-align: center; }
    </style>
</head>
<body>
<h1>RINCIAN KEGIATAN MAGANG BPS KOTA KEDIRI</h1>
<p class="judul">{{ $bulan->locale('id')->translatedFormat('F Y') }}</p>

@forelse ($peserta as $p)
    <h2>{{ $loop->iteration }}. {{ $p['nama'] }} ({{ $p['nim'] ?? '-' }}) - {{ $p['kegiatan'] }} kegiatan</h2>
    @include('pdf.partials.tabel-logbook', ['logbook' => $p['isi']->flatten(1)])
@empty
    <p class="tengah">Tidak ada peserta magang pada bulan ini.</p>
@endforelse
</body>
</html>