@extends('layouts.mahasiswa')

@section('judul', 'Presensi')
@section('subjudul', today()->translatedFormat('l, d F Y'))

@section('konten')
@php($lipat = 'block cursor-pointer list-none rounded-xl border-2 border-biru px-5 py-2 text-center font-semibold text-biru hover:bg-biru-muda [&::-webkit-details-marker]:hidden')

<x-kartu judul="Presensi Hari Ini">
    @if (! $hariKerja)
        <p class="text-abu">Hari ini libur.</p>
    @elseif (in_array($hariIni?->status, ['sakit', 'izin', 'alpa']))
        <x-status :jenis="$hariIni->status" />
        <p class="mt-2 text-abu">{{ $hariIni->keterangan }}</p>

        @if ($hariIni->tinjauan === 'ditolak')
            <p class="text-abu">Ditolak oleh admin.</p>
        @endif
    @else
        <div class="mt-3 mb-4 grid grid-cols-2 gap-3 text-center">
            @foreach ([['Masuk', $hariIni?->jam_masuk, $hariIni?->status_masuk], ['Pulang', $hariIni?->jam_pulang, $hariIni?->statusPulang()]] as [$nama, $jam, $statusWaktu])
                <div class="rounded-xl bg-biru-muda p-3.5">
                    <small class="block text-abu">{{ $nama }}</small>
                    <strong class="text-3xl text-biru-tua">{{ $jam ? substr($jam, 0, 5) : '--:--' }}</strong>
                    @if ($statusWaktu)
                        <div class="mt-1"><x-status :jenis="$statusWaktu" /></div>
                    @endif
                </div>
            @endforeach
        </div>

        @if ($hariIni?->pulang_cepat)
            <p class="text-abu">Pulang cepat. {{ $hariIni->pulang_cepat }}</p>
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

                <x-tombol type="button" id="tombol-absen" class="w-full">
                    <i class="bi bi-geo-alt-fill"></i> {{ $hariIni ? 'Presensi Pulang' : 'Presensi Masuk' }}
                </x-tombol>
                <p id="info-lokasi" class="mt-2.5 text-abu"></p>

                <div id="pilih-alasan" hidden>
                    <p class="text-abu">Pilih alasan untuk tetap presensi:</p>
                    <div class="mt-3 flex flex-wrap gap-2">
                        @foreach (['Tugas di luar kantor', 'GPS tidak akurat', 'Alasan lain'] as $alasan)
                            <x-tombol gaya="garis" name="alasan" value="{{ $alasan }}">{{ $alasan }}</x-tombol>
                        @endforeach
                    </div>
                </div>
            </form>
        @elseif (! $hariIni->jam_pulang)
            <p class="text-abu">Presensi pulang dibuka pukul {{ substr($aturan->buka_pulang, 0, 5) }}.</p>
        @else
            <p class="text-abu">Presensi hari ini sudah lengkap.</p>
        @endif

        <p class="mt-3 text-sm text-abu">Batas masuk pukul {{ substr($aturan->batas_masuk, 0, 5) }}.</p>
    @endif

    @if ($hariKerja && ! $hariIni)
        <details class="mt-3" @if ($errors->has('keterangan') || $errors->has('file_bukti')) open @endif>
            <summary class="{{ $lipat }}"><i class="bi bi-heart-pulse"></i> Sakit / Izin</summary>
            <form method="POST" action="{{ route('mahasiswa.absensi.izin') }}" enctype="multipart/form-data" class="mt-4"
                data-simpan="izin-{{ auth()->id() }}" @if ($errors->any()) data-eror @endif>
                @csrf
                <x-select label="Jenis" name="jenis">
                    <option value="sakit" @selected(old('jenis') === 'sakit')>Sakit</option>
                    <option value="izin" @selected(old('jenis') === 'izin')>Izin</option>
                </x-select>
                <x-textarea label="Alasan" name="keterangan" rows="2" required>{{ old('keterangan') }}</x-textarea>
                <x-berkas label="Bukti (boleh kosong)" bantuan="PDF atau foto, maksimal 2 MB."
                    name="file_bukti" accept=".pdf,.jpg,.jpeg,.png" />
                <x-tombol>Kirim</x-tombol>
            </form>
        </details>
    @endif

    @if ($hariKerja && $hariIni?->jam_masuk && ! $hariIni->jam_pulang)
        <details class="mt-3">
            <summary class="{{ $lipat }}"><i class="bi bi-box-arrow-right"></i> Izin Pulang Cepat</summary>
            <form method="POST" action="{{ route('mahasiswa.absensi.pulang-cepat') }}" class="mt-4"
                data-simpan="pulang-cepat-{{ auth()->id() }}"
                onsubmit="return confirm('Kirim dan catat jam pulang sekarang?')">
                @csrf
                <x-select label="Jenis" name="jenis">
                    <option value="sakit">Sakit</option>
                    <option value="izin">Izin</option>
                </x-select>
                <x-textarea label="Alasan" name="keterangan" rows="2" required></x-textarea>
                <x-tombol>Kirim dan Pulang</x-tombol>
            </form>
        </details>
    @endif
</x-kartu>

@php($data = collect($rekap))

<x-kartu judul="Rekap Presensi">
    <div class="grid grid-cols-2 gap-3 md:grid-cols-4">
        <div class="rounded-xl bg-green-50 p-4 text-center">
            <strong class="block text-3xl text-green-700">{{ $data->where('status', 'hadir')->count() }}</strong>
            <small class="text-green-800">Hadir</small>
        </div>
        <div class="rounded-xl bg-amber-50 p-4 text-center">
            <strong class="block text-3xl text-amber-700">{{ $data->where('masuk', 'terlambat')->count() }}</strong>
            <small class="text-amber-800">Terlambat masuk</small>
        </div>
        <div class="rounded-xl bg-biru-muda p-4 text-center">
            <strong class="block text-3xl text-biru-tua">{{ $data->whereIn('status', ['sakit', 'izin'])->count() }}</strong>
            <small class="text-biru-tua">Sakit / Izin</small>
        </div>
        <div class="rounded-xl bg-red-50 p-4 text-center">
            <strong class="block text-3xl text-red-700">{{ $data->where('status', 'alpa')->count() }}</strong>
            <small class="text-red-800">Alpa</small>
        </div>
    </div>
</x-kartu>

<x-kartu judul="Riwayat">
    <x-tabel>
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
                @php($absen = $baris['absen'])
                <tr>
                    <td class="font-semibold">{{ $baris['tanggal']->translatedFormat('D, d M Y') }}</td>
                    <td>
                        @if ($absen?->jam_masuk)
                            <span @class(['font-semibold', 'text-amber-700' => $baris['masuk'] === 'terlambat'])>
                                {{ substr($absen->jam_masuk, 0, 5) }}
                            </span>
                        @else
                            <span class="text-abu">-</span>
                        @endif
                    </td>
                    <td>
                        @if ($absen?->jam_pulang)
                            <span @class(['font-semibold', 'text-amber-700' => $baris['pulang'] === 'cepat'])>
                                {{ substr($absen->jam_pulang, 0, 5) }}
                            </span>
                        @elseif ($baris['pulang'] === 'tidak_absen')
                            <span class="font-semibold text-red-700">Tidak presensi</span>
                        @else
                            <span class="text-abu">-</span>
                        @endif
                    </td>
                    <td>
                        <x-status :jenis="$baris['status']" />

                        @if ($absen?->tinjauan === 'ditolak')
                            <small class="ml-1 text-abu">Ditolak admin</small>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </x-tabel>

    <p class="mt-3 text-sm text-abu">Jam berwarna kuning artinya terlambat masuk atau pulang cepat.</p>
</x-kartu>
@endsection