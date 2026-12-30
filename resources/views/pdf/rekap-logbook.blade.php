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
        td.isi { height: 26px; }
        td.nama { text-align: left; padding: 2px 4px; }
        td.tutup { background: #e5e7eb; }
        td.sedikit { background: #dcfce7; }
        td.sedang { background: #86efac; }
        td.penuh { background: #22c55e; }
        td.kosong { background: #fecaca; }
        td.halangan { background: #dbeafe; }
        .angka { font-size: 8px; font-weight: bold; }
        .ket { margin-top: 8px; font-size: 8px; }
        .ket span { padding: 1px 5px; border: 1px solid #555; }
    </style>
</head>
<body>
<h1>REKAP LOGBOOK MAGANG BPS KOTA KEDIRI</h1>
<p class="info">Tahun : {{ $bulan->format('Y') }}<br>Bulan : {{ $bulan->locale('id')->translatedFormat('F') }}</p>

<table>
    <thead>
        <tr>
            <th rowspan="2" style="width: 2%">No</th>
            <th rowspan="2" style="width: 12%">NIM<br>Nama</th>
            @foreach ($hari as $h)
                <th style="width: 2.3%">{{ $h['nomor'] }}</th>
            @endforeach
            <th rowspan="2" style="width: 3%">HK</th>
            <th rowspan="2" style="width: 3%">Isi</th>
            <th rowspan="2" style="width: 3%">Jam</th>
            <th rowspan="2" style="width: 6%">Rate</th>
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
                        $ada = $p['isi']->has($tanggal);
                        $menit = (int) $p['menit']->get($tanggal, 0);
                        $rasio = $p['target'] > 0 ? $menit / $p['target'] : 0;
                        $status = $p['rekap']->get($tanggal)['status'] ?? null;
                        $lewat = $tanggal < today()->toDateString();

                        [$kelas, $tulisan] = match (true) {
                            $ada && $rasio >= 0.8 => ['penuh', \App\Models\Logbook::teksJam($menit)],
                            $ada && $rasio >= 0.5 => ['sedang', \App\Models\Logbook::teksJam($menit)],
                            $ada => ['sedikit', \App\Models\Logbook::teksJam($menit)],
                            $status === 'sakit' => ['halangan', 'SKT'],
                            $status === 'izin' => ['halangan', 'IZN'],
                            $h['kode'] !== '' => ['tutup', ''],
                            $status !== null && $lewat => ['kosong', '0'],
                            default => ['', ''],
                        };
                    @endphp

                    <td class="isi {{ $kelas }}"><span class="{{ $ada ? 'angka' : '' }}">{{ $tulisan }}</span></td>
                @endforeach

                <td>{{ $p['wajib'] }}</td>
                <td>{{ $p['terisi'] }}</td>
                <td>{{ $p['jam'] }}</td>
                <td style="background: {{ $p['warna'] }}; color: {{ $p['teks'] }}">
                    @if ($p['persen'] !== null)
                        <span class="angka">{{ $p['persen'] }}%</span><br>
                    @endif
                    {{ $p['label'] }}
                </td>
            </tr>
        @endforeach

        @if ($peserta->isEmpty())
            <tr><td colspan="{{ count($hari) + 6 }}">Tidak ada peserta magang pada bulan ini.</td></tr>
        @endif
    </tbody>
</table>

<p class="ket">
    Angka pada tanggal = jumlah jam mengerjakan tugas hari itu (target {{ str_replace('.', ',', config('magang.jam_per_hari')) }} jam):
    <span style="background: #dcfce7">di bawah 50%</span> <span style="background: #86efac">50-79%</span> <span style="background: #22c55e">80% ke atas</span>
    <span style="background: #fecaca">0 = tidak diisi</span> <span style="background: #dbeafe">SKT/IZN</span>
    <span style="background: #e5e7eb">S/M/L = libur</span><br><br>
    HK: hari kerja wajib diisi, Isi: hari yang diisi, Jam: total jam kerja. Rate = jam kerja / (HK x target jam).
    <span style="background: #bbf7d0">Rajin &ge; 80%</span> <span style="background: #fef08a">Cukup 50-79%</span> <span style="background: #fecaca">Kurang &lt; 50%</span>
</p>
</body>
</html>