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

    <div class="mt-3 flex flex-wrap gap-2">
        <x-status jenis="menunggu">Menunggu: {{ $jumlah['menunggu'] }}</x-status>
        <x-status jenis="disetujui">Disetujui: {{ $jumlah['disetujui'] }}</x-status>
    </div>
</x-kartu>

<div class="mb-3 flex flex-wrap gap-2">
    @foreach (['semua' => 'Semua', 'menunggu' => 'Menunggu', 'disetujui' => 'Disetujui'] as $pilihan => $label)
        <x-saring :href="route('admin.logbook.peserta', array_filter(['pengajuan' => $pengajuan->id, 'status' => $pilihan, 'bulan' => $bulan]))" :aktif="$status === $pilihan">
            {{ $label }} ({{ $jumlah[$pilihan] }})
        </x-saring>
    @endforeach
</div>

<x-kartu>
    <form method="GET" class="flex items-center gap-2.5">
        <input type="hidden" name="status" value="{{ $status }}">
        <input type="month" name="bulan" value="{{ $bulan }}" aria-label="Bulan"
            class="min-h-11 min-w-0 flex-1 rounded-xl border border-garis bg-white px-3 py-2 text-base focus:border-biru focus:outline-3 focus:outline-biru-muda">
        <x-tombol gaya="garis">Tampilkan</x-tombol>
    </form>
    <p class="mt-2 text-xs text-abu">Kosongkan bulan untuk melihat semua bulan.</p>
</x-kartu>

@forelse ($kelompok as $minggu)
    <x-kartu>
        <div class="flex items-center justify-between gap-2.5">
            <div>
                <h3 class="font-bold">{{ $minggu->awal->translatedFormat('d M') }} sampai {{ $minggu->akhir->translatedFormat('d M Y') }}</h3>
                <p class="text-sm text-abu">{{ $minggu->isi->count() }} logbook</p>
            </div>
        </div>

        @if ($minggu->menunggu)
            <form method="POST" action="{{ route('admin.logbook.minggu') }}" class="mt-2.5">
                @csrf
                @method('PUT')
                <input type="hidden" name="pengajuan_id" value="{{ $pengajuan->id }}">
                <input type="hidden" name="minggu" value="{{ $minggu->awal->format('Y-m-d') }}">
                <x-tombol class="w-full md:w-auto" onclick="return confirm('Setujui {{ $minggu->menunggu }} logbook minggu ini?')">
                    <i class="bi bi-check2-all"></i> Setujui minggu ini ({{ $minggu->menunggu }})
                </x-tombol>
            </form>
        @endif

        @foreach ($minggu->isi as $item)
            @php($absen = $pengajuan->absensi->first(fn ($data) => $data->tanggal->isSameDay($item->tanggal)))

            <div class="mt-3 border-t border-garis pt-3">
                <div class="flex items-center justify-between gap-2">
                    <strong class="text-sm">{{ $item->tanggal->translatedFormat('D, d M Y') }}</strong>
                    <x-status :jenis="$item->status" />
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

                @if ($item->status !== 'disetujui')
                    <form method="POST" action="{{ route('admin.logbook.setujui', $item) }}" class="mt-2">
                        @csrf
                        @method('PUT')
                        <x-tombol gaya="garis" kecil><i class="bi bi-check-lg"></i> Setujui</x-tombol>
                    </form>
                @endif
            </div>
        @endforeach
    </x-kartu>
@empty
    <x-kartu>
        <p class="text-sm text-abu">Tidak ada logbook pada filter ini.</p>
    </x-kartu>
@endforelse
@endsection