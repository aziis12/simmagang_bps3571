@extends('layouts.mahasiswa')

@section('judul', 'Penilaian')
@section('subjudul', 'Nilai magang kamu')

@section('konten')
@if ($bulan)
    <div class="mb-3 flex flex-wrap gap-2">
        @foreach ($pilihan as $teks)
            <x-saring :href="route('mahasiswa.penilaian', ['bulan' => $teks])" :aktif="$bulan->format('Y-m') === $teks">
                {{ \Carbon\Carbon::createFromFormat('!Y-m', $teks)->locale('id')->translatedFormat('M Y') }}
            </x-saring>
        @endforeach
    </div>

    <x-kartu :judul="'Penilaian '.$bulan->locale('id')->translatedFormat('F Y')">
        @if ($penilaian)
            <strong class="block text-4xl text-biru-tua">{{ $penilaian->nilai }}</strong>
            <p class="text-sm text-abu">Dinilai oleh {{ $penilaian->pegawai?->nama ?? '-' }}</p>
            @if ($penilaian->catatan)
                <p class="mt-2 text-sm whitespace-pre-line wrap-anywhere">{{ $penilaian->catatan }}</p>
            @endif
        @else
            <p class="text-sm text-abu">Belum dinilai.</p>
        @endif

        <p class="mt-3 border-t border-garis pt-3 text-sm text-abu">
            Logbook: {{ $ringkasan['kegiatan'] }} kegiatan, {{ $ringkasan['terisi'] }} dari {{ $ringkasan['wajib'] }} hari kerja terisi
            ({{ $ringkasan['persen'] !== null ? $ringkasan['persen'].'% ' : '' }}{{ $ringkasan['label'] }}).
        </p>
    </x-kartu>
@else
    <x-catatan>Nilai bulanan muncul setelah magang dimulai.</x-catatan>
@endif

<x-kartu>
    @include('partials.nilai.mahasiswa')
</x-kartu>
@endsection