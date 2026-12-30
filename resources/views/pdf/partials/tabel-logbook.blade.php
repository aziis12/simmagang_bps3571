<table>
    <thead>
        <tr>
            <th style="width: 12%">Tanggal</th>
            <th style="width: 11%">Jam</th>
            <th style="width: 17%">Pemberi Tugas</th>
            <th style="width: 32%">Kegiatan</th>
            <th style="width: 28%">Hasil</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($logbook as $item)
            <tr>
                <td>{{ $item->tanggal->locale('id')->translatedFormat('D, d/m/Y') }}</td>
                <td>{{ $item->rentangJam() }}</td>
                <td>{{ $item->pegawai?->nama ?? '-' }}</td>
                <td class="teks">{{ $item->kegiatan }}</td>
                <td class="teks">{{ $item->hasil ?? '-' }}</td>
            </tr>
        @empty
            <tr><td colspan="5" class="tengah">Belum ada logbook pada bulan ini.</td></tr>
        @endforelse
    </tbody>
</table>