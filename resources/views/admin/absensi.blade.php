@extends('layouts.admin')

@section('judul', 'Absensi')
@section('subjudul', $tanggal->translatedFormat('l, d F Y'))

@section('konten')
@php
    $kolom = 'rounded-xl border border-garis bg-white px-3 py-2.5 text-base focus:border-biru focus:outline-3 focus:outline-biru-muda';
@endphp

<x-kartu>
    <form method="GET" class="flex flex-wrap items-center gap-2.5">
        <input type="date" name="tanggal" value="{{ $tanggal->format('Y-m-d') }}" aria-label="Tanggal" class="{{ $kolom }}">
        <x-tombol>Tampilkan</x-tombol>
    </form>
</x-kartu>

<x-kartu judul="Absensi Harian">
    <x-tabel>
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
                @php
                    $absen = $item->absensi->first();
                    $status = $absen?->status ?? (! $hariKerja ? 'libur' : ($tanggal->lt(today()) ? 'alpa' : 'belum'));
                @endphp
                <tr>
                    <td>{{ $item->user->name }}</td>
                    <td><x-status :jenis="$status" /></td>

                    <td>@include('partials.waktu', ['waktu' => 'masuk'])</td>
                    <td>@include('partials.waktu', ['waktu' => 'pulang'])</td>

                    <td>
                        {{ $absen?->keterangan }}
                        @if ($absen?->pulang_cepat)
                            <strong>{{ $absen->pulang_cepat }}</strong><br>
                        @endif
                        <small class="text-abu">{{ $absen?->catatan_sistem }}</small>

                        @if ($absen?->file_bukti)
                            <br><a href="{{ route('admin.absensi.bukti', $absen) }}" target="_blank" class="font-semibold text-biru">Lihat bukti</a>
                        @endif

                        @if ($absen?->tinjauan)
                            <br><small class="text-abu">{{ ucfirst($absen->tinjauan) }} admin</small>
                            <form method="POST" action="{{ route('admin.absensi.batal', $absen) }}" class="mt-1">
                                @csrf
                                @method('PUT')
                                <x-tombol gaya="garis" kecil>Batalkan</x-tombol>
                            </form>
                        @endif

                        @if (in_array($absen?->status, ['sakit', 'izin']))
                            <form method="POST" action="{{ route('admin.absensi.tolak', $absen) }}" class="mt-1"
                                onsubmit="return confirm('Ubah menjadi alpa?')">
                                @csrf
                                @method('PUT')
                                <x-tombol gaya="merah" kecil>Tolak</x-tombol>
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
    </x-tabel>
</x-kartu>

<x-kartu id="rekap">
    <div class="flex flex-wrap items-center justify-between gap-2.5">
        <h3 class="text-lg font-bold">Rekap Bulanan: {{ $bulan->locale('id')->translatedFormat('F Y') }}</h3>

        @if ($pesertaBulan->isNotEmpty())
            <x-tombol kecil :href="route('admin.laporan.semua', $bulan->format('Y-m'))">
                <i class="bi bi-file-earmark-pdf"></i> PDF Semua Peserta
            </x-tombol>
        @endif
    </div>

    <form method="GET" action="{{ route('admin.absensi') }}#rekap" class="mt-3 flex flex-wrap items-center gap-2.5">
        <input type="month" name="bulan" value="{{ $bulan->format('Y-m') }}" aria-label="Bulan" class="{{ $kolom }}">
        <x-tombol gaya="garis">Tampilkan</x-tombol>
    </form>

    <x-tabel>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Hadir</th>
                <th>Terlambat</th>
                <th>Sakit</th>
                <th>Izin</th>
                <th>Alpa</th>
                <th>Logbook</th>
                <th>Ditandai</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pesertaBulan as $item)
                @php($rekap = collect($item->rekapBulan($bulan)))
                <tr>
                    <td>
                        {{ $item->user->name }}<br>
                        <small class="text-abu">{{ $item->user->profil?->universitas }}</small>
                    </td>

                    @foreach (['hadir', 'terlambat', 'sakit', 'izin', 'alpa'] as $status)
                        <td>{{ $rekap->where('status', $status)->count() }}</td>
                    @endforeach

                    <td>{{ $item->logbookBulan($bulan)->count() }}</td>
                    <td>{{ $rekap->filter(fn ($baris) => $baris['absen']?->daftarTanda())->count() }}</td>
                    <td>
                        <x-tombol gaya="garis" kecil :href="route('admin.laporan.satu', [$bulan->format('Y-m'), $item])">
                            <i class="bi bi-file-earmark-pdf"></i> PDF
                        </x-tombol>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9">Tidak ada peserta magang pada bulan ini.</td>
                </tr>
            @endforelse
        </tbody>
    </x-tabel>
</x-kartu>
@endsection