@extends('layouts.admin')

@section('judul', 'Tinjauan Absen')
@section('subjudul', 'Absen yang ditandai sistem')

@section('konten')
<div class="saring">
    @foreach (['belum' => 'Belum Ditinjau', 'diterima' => 'Diterima', 'ditolak' => 'Ditolak', 'semua' => 'Semua'] as $nilai => $label)
        <a href="{{ route('admin.tinjauan', ['saring' => $nilai]) }}" class="{{ $saring === $nilai ? 'aktif' : '' }}">
            {{ $label }}
        </a>
    @endforeach
</div>

@if ($absensi->isEmpty())
    <div class="kartu">
        <p>Tidak ada data. Absen hari ini muncul setelah peserta absen pulang atau setelah harinya lewat.</p>
    </div>
@else
    <form method="POST" action="{{ route('admin.tinjauan.update') }}">
        @csrf
        @method('PUT')

        <div class="kartu">
            <div class="kepala-baris">
                <label class="centang">
                    <input type="checkbox" onclick="document.querySelectorAll('.pilih').forEach(kotak => kotak.checked = this.checked)">
                    Pilih semua
                </label>

                <div class="aksi">
                    <button type="submit" name="aksi" value="terima" class="tombol">Terima</button>
                    <button type="submit" name="aksi" value="tolak" class="tombol merah"
                        onclick="return confirm('Ubah yang dicentang menjadi alpa?')">Tolak</button>

                    @if ($saring !== 'belum')
                        <button type="submit" name="aksi" value="batal" class="tombol garis">Batalkan</button>
                    @endif
                </div>
            </div>

            <div class="tabel">
                <table>
                    <thead>
                        <tr>
                            <th></th>
                            <th>Nama</th>
                            <th>Tanda</th>
                            <th>Masuk</th>
                            <th>Pulang</th>
                            <th>Keputusan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($absensi as $absen)
                            <tr>
                                <td><input type="checkbox" class="pilih" name="pilih[]" value="{{ $absen->id }}"></td>
                                <td>
                                    <a href="{{ route('admin.rekap.show', $absen->pengajuan) }}">{{ $absen->pengajuan->user->name }}</a><br>
                                    <small>{{ $absen->tanggal->format('d/m/Y') }}</small>
                                </td>
                                <td>
                                    @foreach ($absen->daftarTanda() as $tanda)
                                        <div class="tanda">{{ $tanda }}</div>
                                    @endforeach
                                </td>
                                <td>@include('partials.waktu', ['waktu' => 'masuk'])</td>
                                <td>@include('partials.waktu', ['waktu' => 'pulang'])</td>
                                <td>{{ ucfirst($absen->tinjauan ?? 'belum') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </form>
@endif

@if ($absensi->hasPages())
    <div class="aksi">
        @if ($absensi->previousPageUrl())
            <a href="{{ $absensi->previousPageUrl() }}" class="tombol garis">Sebelumnya</a>
        @endif
        @if ($absensi->nextPageUrl())
            <a href="{{ $absensi->nextPageUrl() }}" class="tombol garis">Berikutnya</a>
        @endif
    </div>
@endif
@endsection