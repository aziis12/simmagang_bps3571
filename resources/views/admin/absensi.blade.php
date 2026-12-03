@extends('layouts.admin')

@section('judul', 'Presensi')
@section('subjudul', $tanggal->translatedFormat('l, d F Y'))

@section('konten')
@php
    $kolom = 'rounded-xl border border-garis bg-white px-3 py-2.5 text-base focus:border-biru focus:outline-3 focus:outline-biru-muda';

    $kartuHarian = [
        'sudah' => ['Sudah presensi', 'check-circle', 'text-green-700'],
        'belum' => ['Belum presensi', 'hourglass-split', 'text-amber-700'],
        'izin' => ['Sakit / Izin', 'heart-pulse', 'text-biru'],
        'ditinjau' => ['Perlu ditinjau', 'flag', 'text-red-700'],
    ];

    $judulDaftar = [
        'semua' => 'Semua Peserta',
        'sudah' => 'Sudah Presensi',
        'belum' => 'Belum Presensi',
        'izin' => 'Sakit / Izin',
    ][$lihat] ?? 'Semua Peserta';
@endphp

<x-kartu>
    <form method="GET" class="flex flex-wrap items-center gap-2.5">
        <input type="hidden" name="lihat" value="{{ $lihat }}">
        <input type="date" name="tanggal" value="{{ $tanggal->format('Y-m-d') }}" aria-label="Tanggal" class="{{ $kolom }}">
        <x-tombol>Tampilkan</x-tombol>
    </form>
</x-kartu>

<div class="mb-5 grid grid-cols-2 gap-3 md:grid-cols-4">
    @foreach ($kartuHarian as $kunci => [$nama, $bi, $warna])
        <a href="{{ route('admin.absensi', ['tanggal' => $tanggal->format('Y-m-d'), 'lihat' => $kunci]) }}" @class([
            'rounded-2xl border bg-white p-4 shadow-sm',
            'border-biru ring-2 ring-biru-muda' => $lihat === $kunci,
            'border-garis' => $lihat !== $kunci,
        ])>
            <div class="flex items-center gap-2 text-sm text-abu">
                <i class="bi bi-{{ $bi }} {{ $warna }}"></i> {{ $nama }}
            </div>
            <strong class="text-2xl">{{ $jumlah[$kunci] }}</strong>
            @if ($kunci === 'ditinjau')
                <small class="block text-xs text-abu">semua tanggal</small>
            @endif
        </a>
    @endforeach
</div>

@if ($lihat === 'ditinjau')
    <x-kartu judul="Presensi Perlu Ditinjau">
        @if ($ditinjau->isEmpty())
            <p class="text-abu">Tidak ada data. Presensi hari ini muncul setelah peserta presensi pulang atau setelah harinya lewat.</p>
        @else
            <form method="POST" action="{{ route('admin.absensi.tinjau') }}">
                @csrf
                @method('PUT')

                <div class="flex flex-wrap items-center justify-between gap-2.5">
                    <label class="flex cursor-pointer items-center gap-2 text-sm font-semibold">
                        <input type="checkbox" class="size-4"
                            onclick="document.querySelectorAll('.pilih').forEach(kotak => kotak.checked = this.checked)">
                        Pilih semua
                    </label>

                    <div class="flex flex-wrap gap-2">
                        <x-tombol kecil name="aksi" value="terima">Terima</x-tombol>
                        <x-tombol gaya="merah" kecil name="aksi" value="tolak"
                            onclick="return confirm('Ubah yang dicentang menjadi alpa?')">Tolak</x-tombol>
                    </div>
                </div>

                <x-tabel>
                    <thead>
                        <tr>
                            <th></th>
                            <th>Nama</th>
                            <th>Tanda</th>
                            <th>Masuk</th>
                            <th>Pulang</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($ditinjau as $absen)
                            <tr>
                                <td><input type="checkbox" class="pilih size-4" name="pilih[]" value="{{ $absen->id }}"></td>
                                <td>
                                    {{ $absen->pengajuan->user->name }}<br>
                                    <small class="text-abu">{{ $absen->tanggal->format('d/m/Y') }}</small>
                                </td>
                                <td>
                                    @foreach ($absen->daftarTanda() as $tanda)
                                        <div class="text-[13px] text-red-800">{{ $tanda }}</div>
                                    @endforeach
                                </td>
                                <td>@include('partials.waktu', ['waktu' => 'masuk', 'absen' => $absen])</td>
                                <td>@include('partials.waktu', ['waktu' => 'pulang', 'absen' => $absen])</td>
                                <td>
                                    <x-tombol gaya="garis" kecil :href="route('admin.absensi.peserta', [$absen->pengajuan, 'bulan' => $absen->tanggal->format('Y-m')])">
                                        Lihat Detail
                                    </x-tombol>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </x-tabel>
            </form>
        @endif
    </x-kartu>
@else
    <x-kartu :judul="$judulDaftar">
        @if ($lihat !== 'semua')
            <a href="{{ route('admin.absensi', ['tanggal' => $tanggal->format('Y-m-d')]) }}" class="text-sm font-semibold text-biru">Tampilkan semua peserta</a>
        @endif

        <x-tabel>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Status</th>
                    <th>Masuk</th>
                    <th>Pulang</th>
                    <th>Catatan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftar as $item)
                    @php($absen = $item->absen)
                    <tr>
                        <td>
                            <strong>{{ $item->pengajuan->user->name }}</strong><br>
                            <small class="text-abu">{{ $item->pengajuan->user->profil?->universitas }}</small>
                        </td>
                        <td><x-status :jenis="$item->status" /></td>
                        <td>@include('partials.waktu', ['waktu' => 'masuk', 'absen' => $absen])</td>
                        <td>@include('partials.waktu', ['waktu' => 'pulang', 'absen' => $absen])</td>
                        <td>
                            {{ $absen?->keterangan }}
                            @if ($absen?->pulang_cepat)
                                <strong>{{ $absen->pulang_cepat }}</strong><br>
                            @endif
                            <small class="text-abu">{{ $absen?->catatan_sistem }}</small>

                            @if ($absen?->file_bukti)
                                <br><a href="{{ route('admin.absensi.bukti', $absen) }}" target="_blank" class="font-semibold text-biru">Lihat bukti</a>
                            @endif

                            @include('partials.aksi-absen', ['absen' => $absen])
                        </td>
                        <td>
                            <x-tombol gaya="garis" kecil :href="route('admin.absensi.peserta', [$item->pengajuan, 'bulan' => $tanggal->format('Y-m')])">
                                Lihat Detail
                            </x-tombol>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">Tidak ada peserta pada filter ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </x-tabel>
    </x-kartu>
@endif
@endsection