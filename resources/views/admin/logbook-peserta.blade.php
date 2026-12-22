@extends('layouts.admin')

@section('judul', $pengajuan->user->name)
@section('subjudul', 'Logbook kegiatan per minggu')

@section('konten')
@php($profil = $pengajuan->user->profil)

<x-kartu>
    <div class="flex items-start justify-between gap-3">
        <div class="min-w-0 text-sm text-abu">
            <x-status :jenis="$pengajuan->labelStatus()" class="mb-1.5" />
            <p>{{ $profil?->universitas }}, {{ $profil?->jurusan }}</p>
            <p>NIM {{ $profil?->nim }}</p>
            <p>{{ $pengajuan->tanggal_mulai->translatedFormat('d M Y') }} sampai {{ $pengajuan->tanggal_selesai->translatedFormat('d M Y') }}</p>
        </div>

        <x-tombol gaya="garis" kecil :href="route('admin.logbook')"><i class="bi bi-arrow-left"></i> Kembali</x-tombol>
    </div>

    <p class="mt-3 text-sm text-abu">{{ $jumlah }} logbook tersimpan pada bulan ini.</p>
</x-kartu>

<x-kartu>
    <form method="GET" class="flex items-center gap-2.5">
        <input type="month" name="bulan" value="{{ $bulan->format('Y-m') }}" aria-label="Bulan"
            min="{{ $bulanAwal->format('Y-m') }}" max="{{ $bulanAkhir->format('Y-m') }}" required
            class="min-h-11 min-w-0 flex-1 rounded-xl border border-garis bg-white px-3 py-2 text-base focus:border-biru focus:outline-3 focus:outline-biru-muda">
        <x-tombol gaya="garis">Tampilkan</x-tombol>
    </form>
    <p class="mt-2 text-xs text-abu">Rekap ditampilkan per bulan sesuai periode magang.</p>

    <x-tombol class="mt-3 w-full md:w-auto"
        :href="route('admin.laporan.logbook', ['pengajuan' => $pengajuan->id, 'bulan' => $bulan->format('Y-m')])">
        <i class="bi bi-file-earmark-pdf"></i> Unduh PDF Logbook
    </x-tombol>
</x-kartu>

@forelse ($kelompok as $minggu)
    <x-kartu>
        <div class="flex items-center justify-between gap-2.5">
            <div>
                <h3 class="font-bold">{{ $minggu->awal->translatedFormat('d M') }} sampai {{ $minggu->akhir->translatedFormat('d M Y') }}</h3>
                <p class="text-sm text-abu">{{ $minggu->isi->count() }} logbook</p>
            </div>
        </div>

        @foreach ($minggu->isi as $item)
            @php($absen = $pengajuan->absensi->first(fn ($data) => $data->tanggal->isSameDay($item->tanggal)))

            <div class="mt-3 border-t border-garis pt-3">
                <div class="flex items-center justify-between gap-2">
                    <strong class="text-sm">{{ $item->tanggal->translatedFormat('D, d M Y') }}</strong>
                </div>

                <p class="my-1.5 text-sm whitespace-pre-line wrap-anywhere">{{ $item->kegiatan }}</p>

                <p class="text-xs text-abu">
                    Presensi hari itu:
                    @if (! $absen)
                        tidak ada
                    @elseif ($absen->jam_masuk)
                        masuk {{ substr($absen->jam_masuk, 0, 5) }} ({{ $absen->status_masuk === 'terlambat' ? 'terlambat' : 'tepat waktu' }}),
                        @if ($absen->jam_pulang)
                            pulang {{ substr($absen->jam_pulang, 0, 5) }}{{ $absen->status_pulang === 'cepat' ? ' (pulang cepat)' : '' }}
                        @else
                            belum presensi pulang
                        @endif
                    @else
                        {{ $absen->status }}
                    @endif
                </p>
            </div>
        @endforeach
    </x-kartu>
@empty
    <x-kartu>
        <p class="text-sm text-abu">Tidak ada logbook pada filter ini.</p>
    </x-kartu>
@endforelse
@endsection