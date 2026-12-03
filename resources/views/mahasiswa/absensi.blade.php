@extends('layouts.mahasiswa')

@section('judul', 'Absen')
@section('subjudul', today()->translatedFormat('l, d F Y'))

@section('konten')
@php($setuju = auth()->user()->magangAktif()->setuju_lokasi_pada)
@php($lipat = 'block cursor-pointer list-none rounded-xl border-2 border-biru px-5 py-2 text-center font-semibold text-biru hover:bg-biru-muda [&::-webkit-details-marker]:hidden')

<x-kartu judul="Absen Hari Ini">
    @if (! $hariKerja)
        <p class="text-abu">Hari ini libur.</p>
    @elseif (in_array($hariIni?->status, ['sakit', 'izin', 'alpa']))
        <x-status :jenis="$hariIni->status" />
        <p class="mt-2 text-abu">{{ $hariIni->keterangan }}</p>

        @if ($hariIni->tinjauan === 'ditolak')
            <p class="text-abu">Ditolak oleh admin.</p>
        @endif
    @elseif (! $setuju)
        @include('partials.persetujuan')
    @else
        <div class="mt-3 mb-4 grid grid-cols-2 gap-3 text-center">
            @foreach (['Masuk' => $hariIni?->jam_masuk, 'Pulang' => $hariIni?->jam_pulang] as $nama => $jam)
                <div class="rounded-xl bg-biru-muda p-3.5">
                    <small class="block text-abu">{{ $nama }}</small>
                    <strong class="text-3xl text-biru-tua">{{ $jam ? substr($jam, 0, 5) : '--:--' }}</strong>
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
                    <i class="bi bi-geo-alt-fill"></i> {{ $hariIni ? 'Absen Pulang' : 'Absen Masuk' }}
                </x-tombol>
                <p id="info-lokasi" class="mt-2.5 text-abu"></p>

                <div id="pilih-alasan" hidden>
                    <p class="text-abu">Pilih alasan untuk tetap absen:</p>
                    <div class="mt-3 flex flex-wrap gap-2">
                        @foreach (['Tugas di luar kantor', 'GPS tidak akurat', 'Alasan lain'] as $alasan)
                            <x-tombol gaya="garis" name="alasan" value="{{ $alasan }}">{{ $alasan }}</x-tombol>
                        @endforeach
                    </div>
                </div>
            </form>
        @elseif (! $hariIni->jam_pulang)
            <p class="text-abu">Absen pulang dibuka pukul {{ substr($aturan->buka_pulang, 0, 5) }}.</p>
        @else
            <p class="text-abu">Absen hari ini sudah lengkap.</p>
        @endif

        <p class="mt-3 text-sm text-abu">Batas masuk {{ substr($aturan->batas_masuk, 0, 5) }}. Lokasi hanya diambil saat tombol absen ditekan.</p>
    @endif

    @if ($hariKerja && ! $hariIni)
        <details class="mt-3">
            <summary class="{{ $lipat }}"><i class="bi bi-heart-pulse"></i> Sakit / Izin</summary>
            <form method="POST" action="{{ route('mahasiswa.absensi.izin') }}" enctype="multipart/form-data" class="mt-4">
                @csrf
                <x-select label="Jenis" name="jenis">
                    <option value="sakit">Sakit</option>
                    <option value="izin">Izin</option>
                </x-select>
                <x-textarea label="Alasan" name="keterangan" rows="2" required>{{ old('keterangan') }}</x-textarea>
                <x-input label="Bukti (boleh kosong, PDF atau foto, maksimal 2 MB)" type="file" name="file_bukti" accept=".pdf,.jpg,.jpeg,.png" />
                <x-tombol>Kirim</x-tombol>
            </form>
        </details>
    @endif

    @if ($hariKerja && $hariIni?->jam_masuk && ! $hariIni->jam_pulang)
        <details class="mt-3">
            <summary class="{{ $lipat }}"><i class="bi bi-box-arrow-right"></i> Izin Pulang Cepat</summary>
            <form method="POST" action="{{ route('mahasiswa.absensi.pulang-cepat') }}" class="mt-4"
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

<x-kartu judul="Riwayat">
    <div class="flex flex-wrap gap-2">
        @foreach (['hadir', 'terlambat', 'sakit', 'izin', 'alpa'] as $status)
            <x-status :jenis="$status">{{ ucfirst($status) }}: {{ collect($rekap)->where('status', $status)->count() }}</x-status>
        @endforeach
    </div>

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
                <tr>
                    <td>{{ $baris['tanggal']->format('d/m/Y') }}</td>
                    <td>{{ substr($baris['absen']?->jam_masuk ?? '-', 0, 5) }}</td>
                    <td>{{ substr($baris['absen']?->jam_pulang ?? '-', 0, 5) }}</td>
                    <td>
                        <x-status :jenis="$baris['status']" />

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
    </x-tabel>
</x-kartu>

@if ($setuju)
    <form method="POST" action="{{ route('mahasiswa.persetujuan.tarik') }}"
        onsubmit="return confirm('Tarik persetujuan lokasi? Kamu tidak bisa absen sampai setuju lagi.')">
        @csrf
        @method('DELETE')
        <x-tombol gaya="garis" kecil>Tarik persetujuan lokasi</x-tombol>
    </form>
@endif
@endsection