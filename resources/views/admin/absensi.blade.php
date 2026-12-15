@extends('layouts.admin')

@section('judul', 'Presensi')
@section('subjudul', $tanggal->translatedFormat('l, d F Y'))

@section('konten')
@php
    $kartuHarian = [
        'sudah' => ['Sudah presensi', 'check-circle', 'hijau'],
        'belum' => ['Belum presensi', 'hourglass-split', 'kuning'],
        'izin' => ['Sakit atau izin', 'heart-pulse', 'biru'],
        'ditinjau' => ['Perlu ditinjau', 'flag', 'merah'],
    ];

    $judulDaftar = [
        'semua' => 'Semua peserta',
        'sudah' => 'Sudah presensi',
        'belum' => 'Belum presensi',
        'izin' => 'Sakit atau izin',
    ][$lihat] ?? 'Semua peserta';
@endphp

<x-kartu>
    <form method="GET" class="flex items-center gap-2.5">
        <input type="hidden" name="lihat" value="{{ $lihat }}">
        <input type="date" name="tanggal" value="{{ $tanggal->format('Y-m-d') }}" aria-label="Tanggal"
            class="min-h-11 min-w-0 flex-1 rounded-xl border border-garis bg-white px-3 py-2 text-base focus:border-biru focus:outline-3 focus:outline-biru-muda">
        <x-tombol>Tampilkan</x-tombol>
    </form>
</x-kartu>

<div class="mb-3 grid grid-cols-2 gap-2.5 md:grid-cols-4">
    @foreach ($kartuHarian as $kunci => [$nama, $bi, $warna])
        <x-statistik gaya="tautan" :ikon="$bi" :warna="$warna" :label="$nama" :angka="$jumlah[$kunci]"
            :catatan="$kunci === 'ditinjau' ? 'semua tanggal' : null" :aktif="$lihat === $kunci"
            :href="route('admin.absensi', ['tanggal' => $tanggal->format('Y-m-d'), 'lihat' => $kunci])" />
    @endforeach
</div>

@if ($lihat === 'ditinjau')
    <x-kartu judul="Presensi perlu ditinjau">
        @if ($ditinjau->isEmpty())
            <p class="text-sm text-abu">Tidak ada data. Presensi hari ini muncul setelah peserta presensi pulang atau setelah harinya lewat.</p>
        @else
            <form method="POST" action="{{ route('admin.absensi.tinjau') }}">
                @csrf
                @method('PUT')

                <div class="mb-3 flex flex-wrap items-center justify-between gap-2.5">
                    <label class="flex min-h-9 cursor-pointer items-center gap-2 text-sm font-semibold">
                        <input type="checkbox" class="size-5 accent-biru"
                            onclick="document.querySelectorAll('.pilih').forEach(kotak => kotak.checked = this.checked)">
                        Pilih semua
                    </label>

                    <div class="flex gap-2">
                        <x-tombol kecil name="aksi" value="terima">Terima</x-tombol>
                        <x-tombol gaya="merah" kecil name="aksi" value="tolak"
                            onclick="return confirm('Ubah yang dicentang menjadi alpa?')">Tolak</x-tombol>
                    </div>
                </div>

                @foreach ($ditinjau as $absen)
                    <div class="mb-2.5 rounded-xl border border-garis p-3">
                        <div class="flex items-start gap-3">
                            <input type="checkbox" class="pilih mt-0.5 size-5 flex-none accent-biru" name="pilih[]" value="{{ $absen->id }}" aria-label="Pilih {{ $absen->pengajuan->user->name }}">
                            <div class="min-w-0 flex-1">
                                <strong class="block">{{ $absen->pengajuan->user->name }}</strong>
                                <small class="text-abu">{{ $absen->tanggal->format('d/m/Y') }}</small>
                                @foreach ($absen->daftarTanda() as $tanda)
                                    <div class="text-xs text-red-800">{{ $tanda }}</div>
                                @endforeach
                            </div>
                        </div>

                        <div class="mt-2 grid grid-cols-2 gap-3 border-t border-garis pt-2 text-sm">
                            <div><small class="block text-xs text-abu">Masuk</small>@include('partials.waktu', ['waktu' => 'masuk', 'absen' => $absen])</div>
                            <div><small class="block text-xs text-abu">Pulang</small>@include('partials.waktu', ['waktu' => 'pulang', 'absen' => $absen])</div>
                        </div>

                        <x-tombol gaya="garis" kecil class="mt-2" :href="route('admin.absensi.peserta', [$absen->pengajuan, 'bulan' => $absen->tanggal->format('Y-m')])">Lihat detail</x-tombol>
                    </div>
                @endforeach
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
                            <div>
                                {{ $absen?->keterangan }}
                                @if ($absen?->pulang_cepat)
                                    <strong>{{ $absen->pulang_cepat }}</strong><br>
                                @endif
                                <small class="text-abu">{{ $absen?->catatan_sistem }}</small>

                                @if ($absen?->file_bukti)
                                    <br><a href="{{ route('admin.absensi.bukti', $absen) }}" target="_blank" class="font-semibold text-biru">Lihat bukti</a>
                                @endif

                                @include('partials.aksi-absen', ['absen' => $absen])
                            </div>
                        </td>
                        <td>
                            <x-tombol gaya="garis" kecil :href="route('admin.absensi.peserta', [$item->pengajuan, 'bulan' => $tanggal->format('Y-m')])">
                                Lihat detail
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