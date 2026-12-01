@extends('layouts.admin')

@section('judul', 'Absensi')
@section('subjudul', $tanggal->translatedFormat('l, d F Y'))

@section('konten')
<div class="kartu">
    <form method="GET" class="baris">
        <input type="date" name="tanggal" value="{{ $tanggal->format('Y-m-d') }}">
        <button type="submit" class="tombol">Tampilkan</button>
    </form>
</div>

<div class="kartu">
    <div class="tabel">
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Status</th>
                    <th>Masuk</th>
                    <th>Pulang</th>
                    <th>Catatan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($peserta as $item)
                    @php($absen = $item->absensi->first())
                    @php($status = $absen?->status ?? (! $hariKerja ? 'libur' : ($tanggal->lt(today()) ? 'alpa' : 'belum')))
                    <tr>
                        <td>{{ $item->user->name }}</td>
                        <td><span class="status {{ $status }}">{{ ucfirst($status) }}</span></td>

                        @foreach (['masuk', 'pulang'] as $waktu)
                            <td>
                                @if ($absen?->{"jam_$waktu"})
                                    <strong>{{ substr($absen->{"jam_$waktu"}, 0, 5) }}</strong><br>
                                    <span class="lokasi {{ $absen->{"lokasi_$waktu"} }}">
                                        {{ ucfirst(str_replace('_', ' ', $absen->{"lokasi_$waktu"})) }}
                                    </span>
                                    @if ($absen->{"latitude_$waktu"})
                                        <a href="https://www.google.com/maps?q={{ $absen->{"latitude_$waktu"} }},{{ $absen->{"longitude_$waktu"} }}" target="_blank">
                                            {{ $absen->{"jarak_$waktu"} }} m
                                        </a>
                                    @endif
                                    <br><small>{{ $absen->{"alasan_$waktu"} }}</small>
                                @else
                                    -
                                @endif
                            </td>
                        @endforeach

                        <td>
                            {{ $absen?->keterangan }}
                            <small>{{ $absen?->catatan_sistem }}</small>

                            @if ($absen?->file_bukti)
                                <br><a href="{{ route('admin.absensi.bukti', $absen) }}" target="_blank">Lihat bukti</a>
                            @endif

                            @if (in_array($absen?->status, ['sakit', 'izin']))
                                <form method="POST" action="{{ route('admin.absensi.tolak', $absen) }}"
                                    onsubmit="return confirm('Ubah menjadi alpa?')">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="tombol merah kecil">Tolak</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">Tidak ada peserta magang pada tanggal ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection