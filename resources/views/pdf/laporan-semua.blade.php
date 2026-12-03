<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #222; }
        h1 { font-size: 14px; text-align: center; margin: 0; }
        .sub { text-align: center; margin: 3px 0 16px; color: #555; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #999; padding: 4px 6px; text-align: left; vertical-align: top; }
        th { background: #e6f4fb; }
        .tengah { text-align: center; }
        .kecil { color: #777; font-size: 9px; }
    </style>
</head>
<body>
<h1>REKAP KEHADIRAN PESERTA MAGANG</h1>
<p class="sub">BPS Kota Kediri - {{ $bulan->copy()->locale('id')->translatedFormat('F Y') }}</p>

<table>
    <thead>
        <tr>
            <th class="tengah">No</th>
            <th>Nama</th>
            <th>Universitas</th>
            <th class="tengah">Hadir</th>
            <th class="tengah">Terlambat</th>
            <th class="tengah">Sakit</th>
            <th class="tengah">Izin</th>
            <th class="tengah">Alpa</th>
            <th class="tengah">Logbook</th>
            <th class="tengah">Ditandai</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($peserta as $item)
            @php($rekap = collect($item->rekapBulan($bulan)))
            <tr>
                <td class="tengah">{{ $loop->iteration }}</td>
                <td>{{ $item->user->name }}</td>
                <td>{{ $item->user->profil?->universitas }}</td>
                @foreach (['hadir', 'terlambat', 'sakit', 'izin', 'alpa'] as $status)
                    <td class="tengah">{{ $rekap->where('status', $status)->count() }}</td>
                @endforeach
                <td class="tengah">{{ $item->logbookBulan($bulan)->count() }}</td>
                <td class="tengah">{{ $rekap->filter(fn ($baris) => $baris['absen']?->daftarTanda())->count() }}</td>
            </tr>
        @empty
            <tr><td colspan="10">Tidak ada peserta magang pada bulan ini.</td></tr>
        @endforelse
    </tbody>
</table>

<p class="kecil">Ditandai: jumlah hari absen yang dicatat sistem di luar jangkauan atau tanpa lokasi.</p>
<p class="kecil">Dicetak {{ today()->locale('id')->translatedFormat('d F Y') }}</p>
</body>
</html>