<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        @page { margin: 24px; }
        body { margin: 0; font-family: 'DejaVu Sans', sans-serif; font-size: 8px; color: #111827; }
        h1 { margin: 0 0 5px; text-align: center; font-size: 13px; }
        .info { margin: 0 0 9px; text-align: center; line-height: 1.4; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #555; padding: 4px 2px; vertical-align: middle; }
        th { background: #7ba7c9; }
        tr { page-break-inside: avoid; }
        .nama { width: 19%; }
        .periode { width: 14%; }
        .bulan { text-align: center; }
        .legend { margin-top: 8px; }
        .swatch { display: inline-block; margin-right: 3px; padding: 2px 6px; border: 1px solid #aaa; }
    </style>
</head>
<body>
<h1>REKAP PENILAIAN BULANAN MAGANG</h1>
<p class="info">
    @if (isset($pembimbing) && $pembimbing)
        Pembimbing: {{ $pembimbing->nama }}<br>
    @elseif (isset($mahasiswa) && $mahasiswa)
        Mahasiswa: {{ $mahasiswa->name }}<br>
    @endif
    Periode magang: {{ $periode->nama }}
</p>

<table>
    <thead>
        <tr>
            <th class="nama">Nama peserta</th>
            <th class="periode">Masa magang</th>
            @foreach ($bulanList as $bulan)
                <th class="bulan">{{ $bulan['nama'] }}</th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @forelse ($peserta as $baris)
            <tr>
                <td>{{ $baris['nama'] }}<br><small>{{ $baris['universitas'] ?: '' }}</small></td>
                <td>{{ $baris['mulai']->format('d/m/Y') }} - {{ $baris['selesai']->format('d/m/Y') }}</td>
                @foreach ($baris['bulan'] as $sel)
                    @php
                        [$warna, $teks, $nilai] = match ($sel['status']) {
                            'dinilai' => ['#dcfce7', '#14532d', $sel['nilai']],
                            'belum' => ['#fef3c7', '#92400e', 'Belum diisi'],
                            'mendatang' => ['#dbeafe', '#1e40af', 'Nanti'],
                            'belum_mulai' => ['#dbeafe', '#1e40af', 'Nanti'],
                            default => ['#e2e8f0', '#64748b', ''],
                        };
                    @endphp
                    <td class="bulan" style="background: {{ $warna }}; color: {{ $teks }}">{{ $nilai }}</td>
                @endforeach
            </tr>
        @empty
            <tr><td colspan="{{ $bulanList->count() + 2 }}" style="text-align: center">Belum ada mahasiswa pada periode magang ini.</td></tr>
        @endforelse
    </tbody>
</table>

<div class="legend">
    <span class="swatch" style="background: #dcfce7">Nilai sudah diberikan</span>
    <span class="swatch" style="background: #fef3c7">Belum dinilai</span>
    <span class="swatch" style="background: #dbeafe">Belum mulai / belum waktunya dinilai</span>
    <span class="swatch" style="background: #e2e8f0">Di luar masa magang</span>
</div>
</body>
</html>
