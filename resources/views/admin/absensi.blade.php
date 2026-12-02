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

                        <td>@include('partials.waktu', ['waktu' => 'masuk'])</td>
                        <td>@include('partials.waktu', ['waktu' => 'pulang'])</td>

                        <td>
                            {{ $absen?->keterangan }}
                            @if ($absen?->pulang_cepat)
                                <strong>{{ $absen->pulang_cepat }}</strong><br>
                            @endif
                            <small>{{ $absen?->catatan_sistem }}</small>

                            @if ($absen?->file_bukti)
                                <br><a href="{{ route('admin.absensi.bukti', $absen) }}" target="_blank">Lihat bukti</a>
                            @endif

                            @if ($absen?->tinjauan)
                                <br><small>{{ ucfirst($absen->tinjauan) }} admin</small>
                                <form method="POST" action="{{ route('admin.absensi.batal', $absen) }}">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="tombol garis kecil">Batalkan</button>
                                </form>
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