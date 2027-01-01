<table>
    <thead>
        <tr>
            <th style="width: 18%">Tanggal</th>
            <th style="width: 82%">Jam dan Kegiatan</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($logbook->groupBy(fn ($i) => $i->tanggal->toDateString()) as $isi)
            <tr>
                <td>{{ $isi->first()->tanggal->locale('id')->translatedFormat('D, d/m/Y') }}</td>
                <td>
                    @foreach ($isi as $item)
                        <div style="margin-bottom: 4px">
                            <strong>{{ $item->rentangJam() }}</strong> ({{ $item->pegawai?->nama ?? 'Tidak Ada / Lainnya' }})<br>
                            {!! nl2br(e($item->kegiatan)) !!}
                        </div>
                    @endforeach
                </td>
            </tr>
        @empty
            <tr><td colspan="2" class="tengah">Belum ada logbook pada bulan ini.</td></tr>
        @endforelse
    </tbody>
</table>