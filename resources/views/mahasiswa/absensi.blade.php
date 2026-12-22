@extends('layouts.mahasiswa')

@section('judul', 'Presensi')
@section('subjudul', today()->translatedFormat('l, d F Y'))

@section('konten')
@php($lipat = 'flex min-h-11 cursor-pointer list-none items-center justify-center gap-2 rounded-xl border-2 border-biru px-5 py-2 text-center font-semibold text-biru hover:bg-biru-muda [&::-webkit-details-marker]:hidden')

<x-kartu judul="Hari ini">
    @if (! $hariKerja)
        <p class="text-abu">Hari ini libur.</p>
    @elseif (in_array($hariIni?->status, ['sakit', 'izin', 'alpa']))
        <x-status :jenis="$hariIni->status" />
        <p class="mt-2 text-abu">{{ $hariIni->keterangan }}</p>

        @if ($hariIni->tinjauan === 'ditolak')
            <p class="text-abu">Ditolak oleh admin.</p>
        @endif
    @else
        <div class="mb-3 grid grid-cols-2 gap-2.5 text-center">
            @foreach ([['Masuk', $hariIni?->jam_masuk, $hariIni?->status_masuk], ['Pulang', $hariIni?->jam_pulang, $hariIni?->statusPulang()]] as [$nama, $jam, $statusWaktu])
                <div class="rounded-xl bg-biru-muda px-3 py-2.5">
                    <small class="block text-xs text-abu">{{ $nama }}</small>
                    <strong class="text-2xl text-biru-tua">{{ $jam ? substr($jam, 0, 5) : '--:--' }}</strong>
                    @if ($statusWaktu)
                        <div class="mt-0.5"><x-status :jenis="$statusWaktu" /></div>
                    @endif
                    @if ($hariIni?->labelKerja(strtolower($nama)))
                        <div class="mt-0.5"><x-status :jenis="$hariIni->labelKerja(strtolower($nama))" /></div>
                        <small class="block text-xs break-words text-abu">{{ $hariIni->{'alasan_'.strtolower($nama)} }}</small>
                    @endif
                </div>
            @endforeach
        </div>

        @if ($hariIni?->pulang_cepat)
            <p class="mb-2 text-sm text-abu">Pulang cepat. {{ $hariIni->pulang_cepat }}</p>
        @endif

        @if (! $hariIni || (! $hariIni->jam_pulang && $bolehPulang))
            <form method="POST" id="form-absen"
                action="{{ $hariIni ? route('mahasiswa.absensi.pulang') : route('mahasiswa.absensi.masuk') }}"
                data-latitude="{{ config('magang.latitude') }}"
                data-longitude="{{ config('magang.longitude') }}"
                data-batas="{{ $aturan->radius_meter + $aturan->toleransi_meter }}"
                data-batas-masuk="{{ substr($aturan->batas_masuk, 0, 5) }}"
                data-waktu="{{ $hariIni ? 'pulang' : 'masuk' }}">
                @csrf
                <input type="hidden" name="latitude">
                <input type="hidden" name="longitude">
                <input type="hidden" name="akurasi">

                <x-tombol type="button" id="tombol-absen" class="w-full">
                    <i class="bi bi-geo-alt-fill"></i> {{ $hariIni ? 'Presensi pulang' : 'Presensi masuk' }}
                </x-tombol>
                <p id="info-lokasi" class="mt-2 text-sm text-abu"></p>

                <div id="pilih-alasan" class="mt-2" hidden>
                    <p id="pesan-alasan" class="mb-2 text-sm text-abu">Presensi di luar kantor dicatat WFA. Wajib tulis alasannya.</p>
                    <x-textarea label="Alasan" name="alasan" rows="2" maxlength="100" required
                        placeholder="Contoh: WFA sesuai arahan kantor"></x-textarea>
                    <x-tombol class="w-full">Kirim presensi</x-tombol>
                </div>
            </form>
        @elseif (! $hariIni->jam_pulang)
            <p class="text-sm text-abu">Presensi pulang dibuka pukul {{ substr($aturan->buka_pulang, 0, 5) }}.</p>
        @else
            <p class="text-sm text-abu">Presensi hari ini sudah lengkap.</p>
        @endif

        <p class="mt-2 text-xs text-abu">Batas masuk pukul {{ substr($aturan->batas_masuk, 0, 5) }}.</p>
    @endif

    @if ($hariKerja && ! $hariIni)
        <details class="mt-3" @if ($errors->has('keterangan') || $errors->has('file_bukti')) open @endif>
            <summary class="{{ $lipat }}"><i class="bi bi-heart-pulse"></i> Sakit atau izin</summary>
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
                <x-tombol class="w-full">Kirim</x-tombol>
            </form>
        </details>
    @endif

    @if ($hariKerja && $hariIni?->jam_masuk && ! $hariIni->jam_pulang)
        <details class="mt-3">
            <summary class="{{ $lipat }}"><i class="bi bi-box-arrow-right"></i> Izin pulang cepat</summary>
            <form method="POST" action="{{ route('mahasiswa.absensi.pulang-cepat') }}" class="mt-4"
                data-simpan="pulang-cepat-{{ auth()->id() }}"
                onsubmit="return confirm('Kirim dan catat jam pulang sekarang?')">
                @csrf
                <x-select label="Jenis" name="jenis">
                    <option value="sakit">Sakit</option>
                    <option value="izin">Izin</option>
                </x-select>
                <x-textarea label="Alasan" name="keterangan" rows="2" required></x-textarea>
                <x-tombol class="w-full">Kirim dan pulang</x-tombol>
            </form>
        </details>
    @endif
</x-kartu>

@php($data = collect($rekap))

<x-kartu judul="Rekap">
    <div class="grid grid-cols-4 gap-2">
        <x-statistik gaya="ubin" warna="hijau" label="Hadir" :angka="$data->where('status', 'hadir')->count()" />
        <x-statistik gaya="ubin" warna="kuning" label="Telat" :angka="$data->where('masuk', 'terlambat')->count()" />
        <x-statistik gaya="ubin" warna="biru" label="Izin" :angka="$data->whereIn('status', ['sakit', 'izin'])->count()" />
        <x-statistik gaya="ubin" warna="merah" label="Alpa" :angka="$data->where('status', 'alpa')->count()" />
    </div>
</x-kartu>

<x-kartu judul="Riwayat">
    @if ($data->isEmpty())
        <p class="text-sm text-abu">Belum ada riwayat presensi.</p>
    @else
        @include('partials.riwayat-presensi', ['daftar' => $data->take(10)])

        @if ($data->count() > 10)
            <details class="mt-1">
                <summary class="cursor-pointer border-t border-garis pt-3 text-center text-sm font-semibold text-biru [&::-webkit-details-marker]:hidden">Lihat {{ $data->count() - 10 }} hari lebih lama</summary>
                @include('partials.riwayat-presensi', ['daftar' => $data->slice(10)])
            </details>
        @endif

        <p class="mt-3 text-xs text-abu">Jam berwarna kuning artinya terlambat masuk atau pulang cepat.</p>
    @endif
</x-kartu>
@endsection