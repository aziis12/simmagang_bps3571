@extends('layouts.admin')

@section('judul', $pengajuan->user->name)
@section('subjudul', 'Logbook kegiatan per minggu')

@section('konten')
@php
    $profil = $pengajuan->user->profil;
    $kolom = 'rounded-xl border border-garis bg-white px-3 py-2.5 text-base focus:border-biru focus:outline-3 focus:outline-biru-muda';
@endphp

<x-kartu>
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <x-status :jenis="$pengajuan->labelStatus()" class="mb-2" />
            <p class="text-abu">{{ $profil?->universitas }} - {{ $profil?->jurusan }}</p>
            <p class="text-abu">NIM {{ $profil?->nim }}</p>
            <p class="text-abu">
                Periode {{ $pengajuan->tanggal_mulai->translatedFormat('d F Y') }} - {{ $pengajuan->tanggal_selesai->translatedFormat('d F Y') }}
            </p>
        </div>

        <x-tombol gaya="garis" :href="route('admin.logbook')"><i class="bi bi-arrow-left"></i> Kembali</x-tombol>
    </div>

    <div class="mt-4 flex flex-wrap gap-2">
        <x-status jenis="menunggu">Menunggu: {{ $jumlah['menunggu'] }}</x-status>
        <x-status jenis="perbaikan">Perlu perbaikan: {{ $jumlah['perbaikan'] }}</x-status>
        <x-status jenis="disetujui">Disetujui: {{ $jumlah['disetujui'] }}</x-status>
    </div>
</x-kartu>

<div class="mb-5 flex flex-wrap gap-2">
    @foreach (['semua' => 'Semua', 'menunggu' => 'Menunggu', 'perbaikan' => 'Perbaikan', 'disetujui' => 'Disetujui'] as $pilihan => $label)
        <x-saring :href="route('admin.logbook.peserta', array_filter(['pengajuan' => $pengajuan->id, 'status' => $pilihan, 'bulan' => $bulan]))" :aktif="$status === $pilihan">
            {{ $label }} ({{ $jumlah[$pilihan] }})
        </x-saring>
    @endforeach
</div>

<x-kartu>
    <form method="GET" class="flex flex-wrap items-center gap-2.5">
        <input type="hidden" name="status" value="{{ $status }}">
        <input type="month" name="bulan" value="{{ $bulan }}" aria-label="Bulan" class="{{ $kolom }}">
        <x-tombol gaya="garis">Tampilkan</x-tombol>
        <span class="text-sm text-abu">Kosongkan bulan untuk melihat semua bulan.</span>
    </form>
</x-kartu>

@forelse ($kelompok as $minggu)
    <x-kartu>
        <div class="flex flex-wrap items-center justify-between gap-2.5">
            <div>
                <h3 class="text-lg font-bold">
                    {{ $minggu->awal->translatedFormat('d M') }} - {{ $minggu->akhir->translatedFormat('d M Y') }}
                </h3>
                <p class="text-abu">{{ $minggu->isi->count() }} logbook</p>
            </div>

            @if ($minggu->menunggu)
                <form method="POST" action="{{ route('admin.logbook.minggu') }}">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="pengajuan_id" value="{{ $pengajuan->id }}">
                    <input type="hidden" name="minggu" value="{{ $minggu->awal->format('Y-m-d') }}">
                    <x-tombol onclick="return confirm('Setujui {{ $minggu->menunggu }} logbook minggu ini?')">
                        <i class="bi bi-check2-all"></i> Setujui Minggu Ini ({{ $minggu->menunggu }})
                    </x-tombol>
                </form>
            @endif
        </div>

        @foreach ($minggu->isi as $item)
            @php($absen = $pengajuan->absensi->first(fn ($data) => $data->tanggal->isSameDay($item->tanggal)))

            <div class="mt-3.5 border-t border-garis pt-3.5">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <strong>{{ $item->tanggal->translatedFormat('l, d F Y') }}</strong>
                    <x-status :jenis="$item->status" />
                </div>

                <p class="my-2 whitespace-pre-line wrap-anywhere text-abu">{{ $item->kegiatan }}</p>

                <p class="text-sm text-abu">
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

                @if ($item->catatan_admin)
                    <x-catatan>Catatan perbaikan: {{ $item->catatan_admin }}</x-catatan>
                @endif

                <input type="checkbox" id="perbaiki-{{ $item->id }}" class="peer" hidden>

                <div class="mt-3 flex flex-wrap items-center gap-2">
                    @if ($item->status !== 'disetujui')
                        <form method="POST" action="{{ route('admin.logbook.setujui', $item) }}">
                            @csrf
                            @method('PUT')
                            <x-tombol gaya="garis" kecil><i class="bi bi-check-lg"></i> Setujui</x-tombol>
                        </form>
                    @endif

                    <x-tombol gaya="kuning" kecil untuk="perbaiki-{{ $item->id }}">
                        <i class="bi bi-pencil"></i> Minta Perbaikan
                    </x-tombol>
                </div>

                <form method="POST" action="{{ route('admin.logbook.perbaikan', $item) }}" class="mt-3.5 hidden peer-checked:block">
                    @csrf
                    @method('PUT')
                    <x-textarea label="Catatan untuk mahasiswa" name="catatan_admin" rows="2" maxlength="500" required></x-textarea>
                    <x-tombol gaya="kuning" kecil>Kirim</x-tombol>
                </form>
            </div>
        @endforeach
    </x-kartu>
@empty
    <x-kartu>
        <p class="text-abu">Tidak ada logbook pada filter ini.</p>
    </x-kartu>
@endforelse
@endsection