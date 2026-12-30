<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        @page { margin: 30px; }
        body { margin: 0; font-family: 'DejaVu Serif', serif; font-size: 9px; color: #111827; }
        h1 { margin: 0 0 10px; text-align: center; font-size: 13px; }
        .info { margin: 0 0 8px; line-height: 1.5; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #555; padding: 5px 4px; text-align: center; vertical-align: middle; }
        th { background: #7ba7c9; }
        tr { page-break-inside: avoid; }
        td.nama { text-align: left; }
        .ket { margin-top: 8px; font-size: 8px; line-height: 1.6; }
    </style>
</head>
<body>
<h1>REKAP KEHADIRAN MAGANG BPS KOTA KEDIRI</h1>
<p class="info">Tahun : {{ $bulan->format('Y') }}<br>Bulan : {{ $bulan->locale('id')->translatedFormat('F') }}</p>

<table>
    <thead>
        <tr>
            <th rowspan="2" style="width: 4%">No</th>
            <th rowspan="2" style="width: 28%">Nama</th>
            <th rowspan="2" style="width: 20%">NIM</th>
            <th colspan="7">Rekap</th>
        </tr>
        <tr>
            @foreach (['HK', 'HD', 'TL', 'PSW', 'SKT', 'IZN', 'A'] as $kode)
                <th style="width: 6%">{{ $kode }}</th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @foreach ($peserta as $p)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td class="nama">{{ $p['nama'] }}</td>
                <td>{{ $p['nim'] }}</td>
                @foreach (collect($p['total'])->except('TAP') as $jumlah)
                    <td>{{ $jumlah }}</td>
                @endforeach
            </tr>
        @endforeach

        @if ($peserta->isEmpty())
            <tr><td colspan="10">Tidak ada peserta magang pada bulan ini.</td></tr>
        @endif
    </tbody>
</table>

<p class="ket">
    HK: hari kerja, HD: hadir, TL: terlambat, PSW: pulang sebelum waktunya (termasuk tidak presensi pulang),<br>
    SKT: sakit, IZN: izin, A: alpa.
</p>
</body>
</html>