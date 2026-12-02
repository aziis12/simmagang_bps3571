@extends('layouts.mahasiswa')

@section('judul', 'Absen')
@section('subjudul', today()->translatedFormat('l, d F Y'))

@section('konten')
@php($setuju = auth()->user()->magangAktif()->setuju_lokasi_pada)

<div class="kartu">
    <h3>Absen Hari Ini</h3>

    @if (! $hariKerja)
        <p>Hari ini libur.</p>
    @elseif (in_array($hariIni?->status, ['sakit', 'izin', 'alpa']))
        <span class="status {{ $hariIni->status }}">{{ ucfirst($hariIni->status) }}</span>
        <p>{{ $hariIni->keterangan }}</p>

        @if ($hariIni->tinjauan === 'ditolak')
            <p>Ditolak oleh admin.</p>
        @endif
    @elseif (! $setuju)
        @include('partials.persetujuan')
    @else
        <div class="jam">
            <div><small>Masuk</small><strong>{{ $hariIni ? substr($hariIni->jam_masuk, 0, 5) : '--:--' }}</strong></div>
            <div><small>Pulang</small><strong>{{ $hariIni?->jam_pulang ? substr($hariIni->jam_pulang, 0, 5) : '--:--' }}</strong></div>
        </div>

        @if ($hariIni?->pulang_cepat)
            <p>Pulang cepat. {{ $hariIni->pulang_cepat }}</p>
        @endif

        @if (! $hariIni || (! $hariIni->jam_pulang && $bolehPulang))
            <form method="POST" id="form-absen"
                action="{{ $hariIni ? route('mahasiswa.absensi.pulang') : route('mahasiswa.absensi.masuk') }}"
                data-latitude="{{ config('magang.latitude') }}"
                data-longitude="{{ config('magang.longitude') }}"
                data-batas="{{ $aturan->radius_meter + $aturan->toleransi_meter }}">
                @csrf
                <input type="hidden" name="latitude">
                <input type="hidden" name="longitude">
                <input type="hidden" name="akurasi">

                <button type="button" id="tombol-absen" class="tombol penuh">
                    <i class="bi bi-geo-alt-fill"></i> {{ $hariIni ? 'Absen Pulang' : 'Absen Masuk' }}
                </button>
                <p id="info-lokasi"></p>

                <div id="pilih-alasan" hidden>
                    <p>Pilih alasan untuk tetap absen:</p>
                    <div class="aksi">
                        <button type="submit" name="alasan" value="Tugas di luar kantor" class="tombol garis">Tugas di luar kantor</button>
                        <button type="submit" name="alasan" value="GPS tidak akurat" class="tombol garis">GPS tidak akurat</button>
                        <button type="submit" name="alasan" value="Alasan lain" class="tombol garis">Alasan lain</button>
                    </div>
                </div>
            </form>
        @elseif (! $hariIni->jam_pulang)
            <p>Absen pulang dibuka pukul {{ substr($aturan->buka_pulang, 0, 5) }}.</p>
        @else
            <p>Absen hari ini sudah lengkap.</p>
        @endif

        <p class="kecil">Batas masuk {{ substr($aturan->batas_masuk, 0, 5) }}. Lokasi hanya diambil saat tombol absen ditekan.</p>
    @endif

    @if ($hariKerja && ! $hariIni)
        <details class="ajuan">
            <summary class="tombol garis penuh"><i class="bi bi-heart-pulse"></i> Sakit / Izin</summary>
            <form method="POST" action="{{ route('mahasiswa.absensi.izin') }}" enctype="multipart/form-data">
                @csrf
                <label>Jenis
                    <select name="jenis">
                        <option value="sakit">Sakit</option>
                        <option value="izin">Izin</option>
                    </select>
                </label>
                <label>Alasan
                    <textarea name="keterangan" rows="2" required>{{ old('keterangan') }}</textarea>
                </label>
                <label>Bukti (boleh kosong, PDF atau foto, maksimal 2 MB)
                    <input type="file" name="file_bukti" accept=".pdf,.jpg,.jpeg,.png">
                </label>
                <button type="submit" class="tombol">Kirim</button>
            </form>
        </details>
    @endif

    @if ($hariKerja && $hariIni?->jam_masuk && ! $hariIni->jam_pulang)
        <details class="ajuan">
            <summary class="tombol garis penuh"><i class="bi bi-box-arrow-right"></i> Izin Pulang Cepat</summary>
            <form method="POST" action="{{ route('mahasiswa.absensi.pulang-cepat') }}"
                onsubmit="return confirm('Kirim dan catat jam pulang sekarang?')">
                @csrf
                <label>Jenis
                    <select name="jenis">
                        <option value="sakit">Sakit</option>
                        <option value="izin">Izin</option>
                    </select>
                </label>
                <label>Alasan
                    <textarea name="keterangan" rows="2" required></textarea>
                </label>
                <button type="submit" class="tombol">Kirim dan Pulang</button>
            </form>
        </details>
    @endif
</div>

<div class="kartu">
    <h3>Riwayat</h3>

    <div class="aksi">
        @foreach (['hadir', 'terlambat', 'sakit', 'izin', 'alpa'] as $status)
            <span class="status {{ $status }}">{{ ucfirst($status) }}: {{ collect($rekap)->where('status', $status)->count() }}</span>
        @endforeach
    </div>

    <div class="tabel">
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Masuk</th>
                    <th>Pulang</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($rekap as $baris)
                    <tr>
                        <td>{{ $baris['tanggal']->format('d/m/Y') }}</td>
                        <td>{{ substr($baris['absen']?->jam_masuk ?? '-', 0, 5) }}</td>
                        <td>{{ substr($baris['absen']?->jam_pulang ?? '-', 0, 5) }}</td>
                        <td>
                            <span class="status {{ $baris['status'] }}">{{ ucfirst($baris['status']) }}</span>

                            @if ($baris['absen']?->pulang_cepat)
                                <br><small>Pulang cepat</small>
                            @endif

                            @if ($baris['absen']?->tinjauan === 'ditolak')
                                <br><small>Ditolak admin</small>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@if ($setuju)
    <form method="POST" action="{{ route('mahasiswa.persetujuan.tarik') }}"
        onsubmit="return confirm('Tarik persetujuan lokasi? Kamu tidak bisa absen sampai setuju lagi.')">
        @csrf
        @method('DELETE')
        <button type="submit" class="tombol garis kecil">Tarik persetujuan lokasi</button>
    </form>
@endif

<script src="{{ asset('js/absen.js') }}"></script>
@endsection