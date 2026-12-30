@extends('layouts.pembimbing')

@section('judul', $pengajuan->user->name)
@section('subjudul', 'Logbook '.$bulan->locale('id')->translatedFormat('F Y'))

@section('konten')
<x-tombol gaya="garis" kecil class="mb-3" :href="route('pembimbing.peserta.daftar')"><i class="bi bi-arrow-left"></i> Kembali</x-tombol>

<div class="mb-3 flex flex-wrap gap-2">
    @foreach ($pilihan as $teks)
        <x-saring :href="route('pembimbing.peserta', [$pengajuan, 'bulan' => $teks])" :aktif="$bulan->format('Y-m') === $teks">
            {{ \Carbon\Carbon::createFromFormat('!Y-m', $teks)->locale('id')->translatedFormat('M Y') }}
        </x-saring>
    @endforeach
</div>

<x-tombol class="mb-3 w-full md:w-auto" :href="route('pembimbing.penilaian.detail', [$pengajuan, 'bulan' => $bulan->format('Y-m')])"><i class="bi bi-star"></i> Beri nilai</x-tombol>

<x-kartu judul="Ringkasan logbook">
    <p class="text-sm text-abu">
        {{ $ringkasan['kegiatan'] }} kegiatan, {{ $ringkasan['terisi'] }} dari {{ $ringkasan['wajib'] }} hari kerja terisi
        ({{ $ringkasan['persen'] !== null ? $ringkasan['persen'].'% ' : '' }}{{ $ringkasan['label'] }}).
    </p>
</x-kartu>

@forelse ($logbook as $isi)
    <x-kartu>
        <strong class="text-sm">{{ $isi->first()->tanggal->locale('id')->translatedFormat('D, d M Y') }}</strong>
        @foreach ($isi as $item)
            <div class="mt-2 border-l-4 border-biru-muda pl-3">
                <p class="text-xs font-semibold text-abu">{{ $item->rentangJam() }} · Pemberi tugas: {{ $item->pegawai?->nama ?? '-' }}</p>
                <p class="text-sm whitespace-pre-line wrap-anywhere">{{ $item->kegiatan }}</p>
                <p class="text-sm whitespace-pre-line wrap-anywhere text-abu">Hasil: {{ $item->hasil ?? '-' }}</p>
            </div>
        @endforeach
    </x-kartu>
@empty
    <x-kartu><p class="text-sm text-abu">Tidak ada logbook pada bulan ini.</p></x-kartu>
@endforelse
@endsection