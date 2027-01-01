<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        @page { margin: 28px; }
        body { margin: 0; font-family: 'DejaVu Serif', serif; font-size: 9px; color: #111827; }
        h1 { margin: 0 0 8px; text-align: center; font-size: 13px; }
        .info { margin: 0 0 8px; line-height: 1.5; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #555; padding: 5px; vertical-align: middle; }
        th { background: #7ba7c9; }
        tr { page-break-inside: avoid; }
        .tengah { text-align: center; }
        .nilai { font-size: 11px; font-weight: bold; }
    </style>
</head>
<body>
<h1>REKAP NILAI BULANAN MAGANG BPS KOTA KEDIRI</h1>
<p class="info">Tahun : {{ $bulan->format('Y') }}<br>Bulan : {{ $bulan->copy()->locale('id')->translatedFormat('F') }}</p>

<table>
    <thead>
        <tr>
            <th style="width: 4%">No</th>
            <th style="width: 11%">NIM</th>
            <th style="width: 17%">Nama</th>
            <th style="width: 17%">Sekolah / Universitas</th>
            <th style="width: 13%">Pembimbing</th>
            <th style="width: 11%">Keaktifan</th>
            <th style="width: 7%">Nilai</th>
            <th style="width: 20%">Catatan</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($peserta as $p)
            <tr>
                <td class="tengah">{{ $loop->iteration }}</td>
                <td>{{ $p['nim'] }}</td>
                <td>{{ $p['nama'] }}</td>
                <td>{{ $p['universitas'] }}</td>
                <td>{{ $p['pembimbing'] ?? '-' }}</td>
                <td class="tengah" style="background: {{ $p['ringkasan']['warna'] }}; color: {{ $p['ringkasan']['teks'] }}">
                    {{ $p['ringkasan']['persen'] !== null ? $p['ringkasan']['persen'].'% ' : '' }}{{ $p['ringkasan']['label'] }}
                </td>
                <td class="tengah nilai">{{ $p['penilaian']?->nilai ?? '-' }}</td>
                <td>{{ $p['penilaian']?->catatan ?: '-' }}</td>
            </tr>
        @empty
            <tr><td colspan="8" class="tengah">Tidak ada peserta magang pada bulan ini.</td></tr>
        @endforelse
    </tbody>
</table>
</body>
</html>