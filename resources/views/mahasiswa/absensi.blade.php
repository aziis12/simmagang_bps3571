@extends('layouts.mahasiswa')

@section('judul', 'Presensi')
@section('subjudul', today()->translatedFormat('l, d F Y'))

@section('konten')
@php
    $dasar = 'flex w-full cursor-pointer items-center justify-center gap-1.5 rounded-lg border py-2 text-sm font-semibold disabled:cursor-not-allowed disabled:opacity-40';
    $hijau = $dasar.' border-green-200 bg-green-50 text-green-700';
    $kuning = $dasar.' border-amber-200 bg-amber-50 text-amber-700';
    $merah = $dasar.' border-red-200 bg-red-50 text-red-700';
    $peta = [
        'data-kantor-lat' => config('magang.latitude'),
        'data-kantor-lng' => config('magang.longitude'),
        'data-batas' => $aturan->radius_meter + $aturan->toleransi_meter,
        'data-wfa' => $wfa ? '1' : '0',
    ];

    $pilihanStatus = [
        'hadir' => 'Hadir', 'terlambat' => 'Terlambat', 'cepat' => 'Pulang cepat',
        'sakit' => 'Sakit', 'izin' => 'Izin', 'alpa' => 'Alpa',
    ];
    $perBulan = collect($rekap);
    $tersaring = $perBulan->filter(fn ($b) => match ($status) {
        '' => true,
        'terlambat' => $b['masuk'] === 'terlambat',
        'cepat' => $b['pulang'] === 'cepat',
        default => $b['status'] === $status,
    });
@endphp

<x-kartu judul="Hari ini">
    @if (! $hariKerja)
        <p class="text-abu">Hari ini libur.</p>
    @elseif (in_array($hariIni?->status, ['sakit', 'izin', 'alpa']))
        <x-status :jenis="$hariIni->status" />
        <p class="mt-2 text-abu">{{ $hariIni->keterangan }}</p>
    @else
        @if ($wfa)
            <p class="mb-3 text-sm font-semibold text-green-700">Hari ini WFA.</p>
        @endif

        <div class="mb-3 grid grid-cols-2 gap-2 text-center">
            @foreach (['masuk' => 'Masuk', 'pulang' => 'Pulang'] as $waktu => $nama)
                <div class="rounded-lg bg-latar py-2">
                    <small class="block text-xs text-abu">{{ $nama }}</small>
                    <strong class="text-xl">{{ $hariIni?->{"jam_$waktu"} ? substr($hariIni->{"jam_$waktu"}, 0, 5) : '--:--' }}</strong>
                    @if ($hariIni?->{"latitude_$waktu"})
                        <button type="button" data-peta
                            data-judul="Presensi {{ $waktu }}, {{ $hariIni->{"jarak_$waktu"} }} meter dari kantor"
                            data-lat="{{ $hariIni->{"latitude_$waktu"} }}"
                            data-lng="{{ $hariIni->{"longitude_$waktu"} }}"
                            data-kantor-lat="{{ config('magang.latitude') }}"
                            data-kantor-lng="{{ config('magang.longitude') }}"
                            data-radius="{{ $aturan->radius_meter }}"
                            class="mx-auto block cursor-pointer text-xs font-semibold text-biru">
                            <i class="bi bi-geo-alt-fill"></i> Lihat peta
                        </button>
                    @endif
                </div>
            @endforeach
        </div>

        @if (! $hariIni)
            <div class="grid grid-cols-3 gap-2">
                <form method="POST" action="{{ route('mahasiswa.absensi.masuk') }}" class="form-lokasi"
                    @foreach ($peta as $atribut => $nilai) {{ $atribut }}="{{ $nilai }}" @endforeach>
                    @csrf
                    <input type="hidden" name="latitude">
                    <input type="hidden" name="longitude">
                    <input type="hidden" name="akurasi">
                    <button type="submit" class="{{ $hijau }}"><i class="bi bi-check-circle"></i> Hadir</button>
                </form>
                <button type="button" data-alasan="izin" class="{{ $kuning }}"><i class="bi bi-envelope"></i> Izin</button>
                <button type="button" data-alasan="sakit" class="{{ $merah }}"><i class="bi bi-heart-pulse"></i> Sakit</button>
            </div>

            <form method="POST" action="{{ route('mahasiswa.absensi.izin') }}" id="form-alasan" class="mt-3" hidden>
                @csrf
                <input type="hidden" name="jenis">
                <x-textarea label="Alasan" name="keterangan" rows="2" maxlength="255" required></x-textarea>
                <x-tombol kecil>Kirim</x-tombol>
            </form>
        @elseif (! $hariIni->jam_pulang)
            @if ($bolehPulang)
                <form method="POST" action="{{ route('mahasiswa.absensi.pulang') }}" class="form-lokasi"
                    @foreach ($peta as $atribut => $nilai) {{ $atribut }}="{{ $nilai }}" @endforeach>
                    @csrf
                    <input type="hidden" name="latitude">
                    <input type="hidden" name="longitude">
                    <input type="hidden" name="akurasi">
                    <button type="submit" class="{{ $hijau }}"><i class="bi bi-box-arrow-right"></i> Pulang</button>
                </form>
            @else
                <button type="button" data-alasan="" class="{{ $kuning }}"><i class="bi bi-box-arrow-right"></i> Pulang lebih cepat</button>
                <p class="mt-2 text-xs text-abu">Pulang biasa dibuka pukul {{ substr($aturan->buka_pulang, 0, 5) }}.</p>

                <form method="POST" action="{{ route('mahasiswa.absensi.pulang-cepat') }}" id="form-alasan" class="form-lokasi mt-3" hidden
                    @foreach ($peta as $atribut => $nilai) {{ $atribut }}="{{ $nilai }}" @endforeach>
                    @csrf
                    <input type="hidden" name="latitude">
                    <input type="hidden" name="longitude">
                    <input type="hidden" name="akurasi">
                    <x-textarea label="Alasan pulang lebih cepat" name="keterangan" rows="2" maxlength="200" required></x-textarea>
                    <x-tombol kecil>Lanjut</x-tombol>
                </form>
            @endif
        @else
            <p class="text-sm text-abu">Presensi hari ini sudah lengkap.</p>
        @endif

        <p id="info-lokasi" class="mt-2 text-sm text-red-700"></p>
    @endif
</x-kartu>

<x-kartu judul="Rekap">
    <div class="grid grid-cols-4 gap-2">
        <x-statistik gaya="ubin" warna="hijau" label="Hadir" :angka="$perBulan->where('status', 'hadir')->count()" />
        <x-statistik gaya="ubin" warna="kuning" label="Telat" :angka="$perBulan->where('masuk', 'terlambat')->count()" />
        <x-statistik gaya="ubin" warna="biru" label="Izin" :angka="$perBulan->whereIn('status', ['sakit', 'izin'])->count()" />
        <x-statistik gaya="ubin" warna="merah" label="Alpa" :angka="$perBulan->where('status', 'alpa')->count()" />
    </div>
</x-kartu>

<x-kartu judul="Riwayat">
    <form method="GET" class="mb-3 flex flex-wrap items-end gap-2 rounded-xl bg-latar p-3">
        <label class="grid gap-1 text-xs font-medium text-abu">Dari
            <input type="date" name="dari" value="{{ $dari }}" aria-label="Tanggal mulai"
                class="h-10 rounded-lg border border-garis bg-white px-3 text-sm">
        </label>
        <label class="grid gap-1 text-xs font-medium text-abu">Sampai
            <input type="date" name="sampai" value="{{ $sampai }}" aria-label="Tanggal akhir"
                class="h-10 rounded-lg border border-garis bg-white px-3 text-sm">
        </label>
        <label class="grid min-w-40 flex-1 gap-1 text-xs font-medium text-abu">Status
            <select name="status" aria-label="Status" class="h-10 rounded-lg border border-garis bg-white px-3 text-sm">
            <option value="">Semua status</option>
            @foreach ($pilihanStatus as $nilai => $nama)
                <option value="{{ $nilai }}" @selected($status === $nilai)>{{ $nama }}</option>
            @endforeach
            </select>
        </label>
        <x-tombol kecil>Terapkan</x-tombol>
        @if ($dari || $sampai || $status)
            <x-tombol gaya="garis" kecil :href="route('mahasiswa.absensi')">Reset</x-tombol>
        @endif
    </form>

    <x-tabel>
        <thead>
            <tr><th>Tanggal</th><th>Status</th><th>Masuk</th><th>Pulang</th><th>Catatan</th></tr>
        </thead>
        <tbody>
            @forelse ($tersaring as $baris)
                @php($absen = $baris['absen'])
                <tr>
                    <td><strong>{{ $baris['tanggal']->translatedFormat('D, d M Y') }}</strong></td>
                    <td><x-status :jenis="$baris['status']" /></td>
                    <td>@include('partials.waktu', ['waktu' => 'masuk', 'absen' => $absen])</td>
                    <td>@include('partials.waktu', ['waktu' => 'pulang', 'absen' => $absen])</td>
                    <td>
                        <div>
                            {{ $absen?->keterangan ?? $absen?->pulang_cepat }}
                            @if ($absen?->tinjauan === 'ditolak')
                                <small class="block text-abu">Ditolak admin</small>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">Tidak ada riwayat presensi.</td></tr>
            @endforelse
        </tbody>
    </x-tabel>
</x-kartu>
@endsection