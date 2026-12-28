<table>
    <thead>
        <tr>
            <th style="width: 14%">Tanggal</th>
            <th style="width: 13%">Jam</th>
            <th style="width: 20%">Pemberi Tugas</th>
            <th style="width: 53%">Kegiatan</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($logbook as $item)
            <tr>
                <td>{{ $item->tanggal->locale('id')->translatedFormat('D, d/m/Y') }}</td>
                <td>{{ $item->rentangJam() }}</td>
                <td>{{ $item->pegawai?->nama ?? '-' }}</td>
                <td class="teks">{{ $item->kegiatan }}</td>
            </tr>
        @empty
            <tr><td colspan="4" class="tengah">Belum ada logbook pada bulan ini.</td></tr>
        @endforelse
    </tbody>
</table>