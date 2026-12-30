<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        @page { margin: 24px; }
        body { margin: 0; font-family: 'DejaVu Serif', serif; font-size: 7px; color: #111827; }
        h1 { margin: 0 0 8px; text-align: center; font-size: 13px; }
        .info { margin: 0 0 8px; font-size: 9px; line-height: 1.5; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #555; padding: 2px 0; text-align: center; vertical-align: middle; line-height: 1.15; }
        th { background: #7ba7c9; font-size: 7.5px; }
        tr { page-break-inside: avoid; }
        td.isi { height: 30px; }
        td.nama { text-align: left; padding: 2px 4px; }
        td.tutup { background: #e5e7eb; }
        .telat { color: #c2410c; font-weight: bold; }
        .alpa { color: #b91c1c; font-weight: bold; }
        .ket { margin-top: 6px; font-size: 8px; }
    </style>
</head>
<body>
<h1>PRESENSI MAGANG BPS KOTA KEDIRI</h1>
<p class="info">Tahun : {{ $bulan->format('Y') }}<br>Bulan : {{ $bulan->locale('id')->translatedFormat('F') }}</p>

<table>
    <thead>
        <tr>
            <th rowspan="2" style="width: 2%">No</th>
            <th rowspan="2" style="width: 12%">NIM<br>Nama</th>
            @foreach ($hari as $h)
                <th style="width: 2.77%">{{ $h['nomor'] }}</th>
            @endforeach
        </tr>
        <tr>
            @foreach ($hari as $h)
                <th>{!! $h['kode'] ?: '&nbsp;' !!}</th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @foreach ($peserta as $p)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td class="nama">{{ $p['nim'] }}<br>{{ $p['nama'] }}</td>

                @foreach ($hari as $tanggal => $h)
                    @php
                        $baris = $p['rekap']->get($tanggal);
                        $absen = $baris['absen'] ?? null;
                        $status = $baris['status'] ?? null;
                    @endphp

                    <td class="isi {{ $h['kode'] !== '' ? 'tutup' : '' }}">
                        @if ($absen?->jam_masuk)
                            <span class="{{ $baris['masuk'] === 'terlambat' ? 'telat' : '' }}">{{ substr($absen->jam_masuk, 0, 5) }}</span><br>
                            <span class="{{ $baris['pulang'] === 'cepat' ? 'telat' : '' }}">{{ $absen->jam_pulang ? substr($absen->jam_pulang, 0, 5) : '-' }}</span><br>
                            {{ ['wfo' => 'WFO', 'wfa' => 'WFA'][$absen->labelKerja('masuk')] ?? '' }}
                        @elseif ($status === 'sakit')
                            SKT
                        @elseif ($status === 'izin')
                            IZN
                        @elseif ($status === 'alpa')
                            <span class="alpa">A</span>
                        @endif
                    </td>
                @endforeach
            </tr>
        @endforeach

        @if ($peserta->isEmpty())
            <tr><td colspan="{{ count($hari) + 2 }}">Tidak ada peserta magang pada bulan ini.</td></tr>
        @endif
    </tbody>
</table>

<p class="ket">S: Sabtu, M: Minggu, L: libur, SKT: sakit, IZN: izin, A: alpa. Jam berwarna oranye: terlambat atau pulang cepat.</p>
</body>
</html>