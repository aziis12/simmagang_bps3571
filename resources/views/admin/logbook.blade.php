@extends('layouts.admin')

@section('judul', 'Logbook')
@section('subjudul', 'Verifikasi kegiatan peserta magang')

@section('konten')
<div class="mb-5 flex flex-wrap gap-2">
    @foreach (['menunggu', 'perbaikan', 'disetujui', 'semua'] as $pilihan)
        <x-saring :href="route('admin.logbook', ['status' => $pilihan])" :aktif="$status === $pilihan">
            {{ ucfirst($pilihan) }}
        </x-saring>
    @endforeach
</div>

@forelse ($logbook as $item)
    @php($absen = $item->pengajuan->absensi->first(fn ($data) => $data->tanggal->isSameDay($item->tanggal)))
    <x-kartu>
        <div class="flex flex-wrap items-center justify-between gap-2.5">
            <div>
                <h3 class="text-lg font-bold">{{ $item->pengajuan->user->name }}</h3>
                <p class="text-abu">{{ $item->tanggal->translatedFormat('l, d F Y') }}</p>
            </div>
            <x-status :jenis="$item->status" />
        </div>

        <p class="my-2.5 whitespace-pre-line wrap-anywhere text-abu">{{ $item->kegiatan }}</p>

        <p class="text-sm text-abu">
            Absen hari itu:
            @if (! $absen)
                tidak ada
            @elseif ($absen->jam_masuk)
                {{ $absen->status }}, masuk {{ substr($absen->jam_masuk, 0, 5) }}, pulang {{ substr($absen->jam_pulang ?? '-', 0, 5) }}{{ $absen->pulang_cepat ? ' (pulang cepat)' : '' }}
            @else
                {{ $absen->status }}
            @endif
        </p>

        @if ($item->catatan_admin)
            <x-catatan>Catatan perbaikan: {{ $item->catatan_admin }}</x-catatan>
        @endif

        <input type="checkbox" id="perbaiki-{{ $item->id }}" class="peer" hidden>

        <div class="mt-4 flex flex-wrap items-center gap-2">
            @if ($item->status !== 'disetujui')
                <form method="POST" action="{{ route('admin.logbook.setujui', $item) }}">
                    @csrf
                    @method('PUT')
                    <x-tombol kecil><i class="bi bi-check-lg"></i> Setujui</x-tombol>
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
    </x-kartu>
@empty
    <x-kartu>
        <p class="text-abu">Tidak ada logbook.</p>
    </x-kartu>
@endforelse

@if ($logbook->hasPages())
    <div class="flex flex-wrap gap-2">
        @if ($logbook->previousPageUrl())
            <x-tombol gaya="garis" :href="$logbook->previousPageUrl()">Sebelumnya</x-tombol>
        @endif
        @if ($logbook->nextPageUrl())
            <x-tombol gaya="garis" :href="$logbook->nextPageUrl()">Berikutnya</x-tombol>
        @endif
    </div>
@endif
@endsection