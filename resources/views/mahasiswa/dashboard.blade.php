@extends('layouts.mahasiswa')
@use('App\Models\Situs')

@section('judul', 'Beranda')
@section('subjudul', today()->translatedFormat('l, d F Y'))

@section('konten')
@php
    $banner = Situs::gambar('banner_mahasiswa');
    $pengumuman = Situs::ambil('pengumuman');

    $jam = now()->hour;
    $salam = match (true) {
        $jam < 11 => 'Selamat pagi',
        $jam < 15 => 'Selamat siang',
        $jam < 18 => 'Selamat sore',
        default => 'Selamat malam',
    };

    $kalimat = match ($tahap) {
        'belum' => 'Kamu belum mengajukan magang. Mulai dengan mengisi pengajuan.',
        'diproses' => 'Pengajuanmu sedang diperiksa admin. Kamu akan dapat notifikasi begitu ada keputusan.',
        'ditolak' => 'Pengajuan sebelumnya belum bisa diterima. Kamu bisa mengajukan lagi.',
        'menunggu' => $hariKeMulai > 1 ? 'Pengajuanmu diterima. Magang dimulai '.$hariKeMulai.' hari lagi.' : 'Pengajuanmu diterima. Magang dimulai besok.',
        'aktif' => 'Semangat magang hari ini. Jangan lupa presensi dan isi logbook.',
        'selesai' => 'Masa magangmu sudah selesai. Terima kasih sudah magang di BPS Kota Kediri.',
    };

    $tidakHadir = in_array($absen?->status, ['sakit', 'izin', 'alpa']);
@endphp

<section class="relative isolate mb-5 overflow-hidden rounded-3xl bg-biru-tua text-white shadow-lg">
    @if ($banner)
        <img src="{{ $banner }}" alt="" class="absolute inset-0 -z-10 size-full object-cover">
    @endif
    <div class="absolute inset-0 -z-10 bg-linear-to-r from-biru-tua via-biru-tua/85 to-biru/50"></div>
    <div class="absolute -right-16 -bottom-20 -z-10 size-72 rounded-full bg-white/5"></div>

    <div class="flex flex-wrap items-center gap-5 p-6 md:p-8">
        <x-avatar :user="$user" ukuran="size-20" class="ring-4 ring-white/40" />

        <div class="min-w-0 flex-1 basis-64">
            <small class="text-sky-100">{{ $salam }}</small>
            <h2 class="text-2xl leading-tight font-extrabold wrap-anywhere md:text-3xl">Selamat datang, {{ $user->name }}!</h2>
            <p class="mt-1 text-sky-100">{{ $kalimat }}</p>

            @if ($pengajuan)
                <div class="mt-3"><x-status :jenis="$pengajuan->labelStatus()" /></div>
            @endif
        </div>
    </div>
</section>

@if ($pengumuman)
    <div class="mb-5 flex gap-3 rounded-2xl border border-biru bg-biru-muda p-4 text-biru-tua">
        <i class="bi bi-megaphone-fill text-xl"></i>
        <div>
            <strong class="block">Pengumuman</strong>
            <p class="whitespace-pre-line wrap-anywhere">{{ $pengumuman }}</p>
        </div>
    </div>
@endif

@if ($perbaikan)
    <x-catatan>
        Ada <strong>{{ $perbaikan }} logbook</strong> yang perlu diperbaiki.
        <a href="{{ route('mahasiswa.logbook') }}" class="font-semibold text-biru">Lihat logbook</a>
    </x-catatan>
@endif

@if (! $user->foto)
    <x-catatan>
        Kamu belum punya foto profil.
        <a href="{{ route('mahasiswa.profil') }}" class="font-semibold text-biru">Unggah foto 3x4 atau 4x6</a>
    </x-catatan>
@endif

@if ($tahap === 'aktif')
    <div class="grid gap-x-5 md:grid-cols-3">
        <x-kartu>
            <h3 class="mb-3 flex items-center gap-2 text-lg font-bold"><i class="bi bi-geo-alt-fill text-biru"></i> Presensi Hari Ini</h3>

            @if (! $hariKerja)
                <p class="text-abu">Hari ini libur. Tidak perlu presensi.</p>
            @elseif ($tidakHadir)
                <x-status :jenis="$absen->status" />
                <p class="mt-2 text-abu">{{ $absen->keterangan }}</p>
            @else
                <div class="grid grid-cols-2 gap-2 text-center">
                    @foreach ([['Masuk', $absen?->jam_masuk, $absen?->status_masuk], ['Pulang', $absen?->jam_pulang, $absen?->statusPulang()]] as [$nama, $jamAbsen, $statusAbsen])
                        <div class="rounded-xl bg-biru-muda p-3">
                            <small class="block text-abu">{{ $nama }}</small>
                            <strong class="text-2xl text-biru-tua">{{ $jamAbsen ? substr($jamAbsen, 0, 5) : '--:--' }}</strong>
                            @if ($statusAbsen)
                                <div class="mt-1"><x-status :jenis="$statusAbsen" /></div>
                            @endif
                        </div>
                    @endforeach
                </div>

                <p class="mt-3 text-sm text-abu">
                    @if (! $absen)
                        Kamu belum presensi masuk.
                    @elseif (! $absen->jam_pulang)
                        Jangan lupa presensi pulang.
                    @else
                        Presensi hari ini sudah lengkap.
                    @endif
                </p>
            @endif

            <x-tombol class="mt-3 w-full" :href="route('mahasiswa.absensi')">
                {{ ! $absen && $hariKerja ? 'Presensi Masuk' : ($absen && ! $absen->jam_pulang && ! $tidakHadir ? 'Presensi Pulang' : 'Lihat Riwayat') }}
            </x-tombol>
        </x-kartu>

        <x-kartu>
            <h3 class="mb-3 flex items-center gap-2 text-lg font-bold"><i class="bi bi-journal-text text-biru"></i> Logbook Hari Ini</h3>

            @if (! $hariKerja)
                <p class="text-abu">Hari ini libur. Logbook tidak perlu diisi.</p>
            @elseif ($tidakHadir)
                <p class="text-abu">Hari ini tercatat {{ $absen->status }}, logbook tidak perlu diisi.</p>
            @elseif (! $logbook)
                <x-status jenis="menunggu">Belum diisi</x-status>
                <p class="mt-2 text-sm text-abu">
                    @if (now()->format('H:i') < $bukaLogbook)
                        Logbook dibuka pukul {{ $bukaLogbook }}.
                    @else
                        Tulis kegiatanmu hari ini sebelum pukul 24.00.
                    @endif
                </p>
            @else
                <x-status :jenis="$logbook->status">
                    {{ ['menunggu' => 'Menunggu tinjauan', 'disetujui' => 'Disetujui', 'perbaikan' => 'Perlu diperbaiki'][$logbook->status] ?? ucfirst($logbook->status) }}
                </x-status>
                <p class="mt-2 text-sm text-abu wrap-anywhere">{{ \Illuminate\Support\Str::limit($logbook->kegiatan, 100) }}</p>
            @endif

            <x-tombol class="mt-3 w-full" gaya="garis" :href="route('mahasiswa.logbook')">
                {{ $logbook?->status === 'perbaikan' ? 'Perbaiki Logbook' : (! $logbook && $hariKerja && ! $tidakHadir ? 'Isi Logbook' : 'Lihat Logbook') }}
            </x-tombol>
        </x-kartu>

        <x-kartu>
            <h3 class="mb-3 flex items-center gap-2 text-lg font-bold"><i class="bi bi-hourglass-split text-biru"></i> Progres Magang</h3>

            <div class="flex items-end justify-between">
                <strong class="text-4xl text-biru-tua">{{ $progres['persen'] }}%</strong>
                <small class="text-abu">Hari ke-{{ $progres['lewat'] }} dari {{ $progres['total'] }}</small>
            </div>
            <div class="mt-2 h-3 overflow-hidden rounded-full bg-biru-muda">
                <div class="h-full rounded-full bg-biru" style="width: {{ $progres['persen'] }}%"></div>
            </div>
            <p class="mt-3 text-sm text-abu">
                Sisa {{ $progres['sisa'] }} hari, selesai {{ $dimulai->tanggal_selesai->translatedFormat('d F Y') }}.
            </p>
        </x-kartu>
    </div>
@endif

@if ($dimulai && in_array($tahap, ['aktif', 'selesai']))
    <x-kartu>
        <h3 class="mb-3 flex items-center gap-2 text-lg font-bold"><i class="bi bi-bar-chart-line-fill text-biru"></i> Ringkasan Kehadiran</h3>

        <div class="grid grid-cols-2 gap-3 md:grid-cols-4">
            <div class="rounded-xl bg-green-50 p-4 text-center">
                <strong class="block text-3xl text-green-700">{{ $ringkasan['hadir'] }}</strong>
                <small class="text-green-800">Hadir</small>
            </div>
            <div class="rounded-xl bg-amber-50 p-4 text-center">
                <strong class="block text-3xl text-amber-700">{{ $ringkasan['terlambat'] }}</strong>
                <small class="text-amber-800">Terlambat masuk</small>
            </div>
            <div class="rounded-xl bg-biru-muda p-4 text-center">
                <strong class="block text-3xl text-biru-tua">{{ $ringkasan['izin'] }}</strong>
                <small class="text-biru-tua">Sakit / Izin</small>
            </div>
            <div class="rounded-xl bg-red-50 p-4 text-center">
                <strong class="block text-3xl text-red-700">{{ $ringkasan['alpa'] }}</strong>
                <small class="text-red-800">Alpa</small>
            </div>
        </div>
    </x-kartu>
@endif

<x-kartu>
    <h3 class="mb-3 flex items-center gap-2 text-lg font-bold"><i class="bi bi-file-earmark-text text-biru"></i> Status Pengajuan</h3>

    @if ($pengajuan)
        <x-status :jenis="$pengajuan->labelStatus()" class="mb-2" />
        <h4 class="mb-1 text-lg font-bold">
            {{ $pengajuan->tanggal_mulai->translatedFormat('d F Y') }} - {{ $pengajuan->tanggal_selesai->translatedFormat('d F Y') }}
        </h4>

        <div class="text-abu">
            <p>Bidang: {{ $pengajuan->unit?->nama ?? 'Tidak memilih' }}</p>
            @if ($pengajuan->nama_pembimbing)
                <p>Pembimbing: {{ $pengajuan->nama_pembimbing }}</p>
            @endif
        </div>

        @if ($pengajuan->catatan_admin && in_array($pengajuan->status, ['diterima', 'ditolak']))
            <x-catatan :merah="$pengajuan->status === 'ditolak'">
                <strong>Catatan admin:</strong> {{ $pengajuan->catatan_admin }}
            </x-catatan>
        @endif

        <div class="mt-4 flex flex-wrap gap-2">
            <x-tombol gaya="garis" :href="route('mahasiswa.pengajuan.index')">Lihat Pengajuan</x-tombol>

            @if ($pengajuan->status === 'diterima' && $pengajuan->file_loa)
                <x-tombol :href="route('mahasiswa.pengajuan.loa', $pengajuan)" target="_blank"><i class="bi bi-download"></i> Unduh Surat LOA</x-tombol>
            @endif

            @if ($user->bisaMengajukan())
                <x-tombol :href="route('mahasiswa.pengajuan.create')"><i class="bi bi-plus-lg"></i> Ajukan Lagi</x-tombol>
            @endif
        </div>
    @else
        <p class="text-abu">Kamu belum mengajukan magang. Siapkan surat pengajuan dan CV dalam bentuk PDF, lalu isi formulir pengajuan.</p>
        <x-tombol class="mt-3" :href="route('mahasiswa.pengajuan.create')">
            <i class="bi bi-plus-lg"></i> Ajukan Magang
        </x-tombol>
    @endif
</x-kartu>
@endsection