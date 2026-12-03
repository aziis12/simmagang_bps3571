@extends('layouts.mahasiswa')

@section('judul', 'Pengajuan')
@section('subjudul', 'Pengajuan magang kamu')

@section('konten')
@if ($user->bisaMengajukan())
    <x-tombol class="mb-5" :href="route('mahasiswa.pengajuan.create')">
        <i class="bi bi-plus-lg"></i> Ajukan Magang
    </x-tombol>
@endif

@forelse ($daftar as $item)
    <x-kartu>
        <x-status :jenis="$item->labelStatus()" class="mb-2" />
        <h3 class="mb-1 text-lg font-bold">{{ $item->tanggal_mulai->translatedFormat('d F Y') }} - {{ $item->tanggal_selesai->translatedFormat('d F Y') }}</h3>

        <div class="text-abu">
            <p>Bidang: {{ $item->unit?->nama ?? 'Tidak memilih' }}</p>
            <p>Dikirim: {{ $item->created_at->translatedFormat('d F Y') }}</p>

            @if ($item->nama_pembimbing)
                <p>Pembimbing: {{ $item->nama_pembimbing }}</p>
            @endif
        </div>

        @if ($item->catatan_admin && ! in_array($item->status, ['diajukan', 'diproses']))
            <x-catatan><strong>Catatan admin:</strong> {{ $item->catatan_admin }}</x-catatan>
        @endif

        <div class="mt-4 flex flex-wrap gap-2">
            <x-tombol gaya="garis" :href="route('mahasiswa.pengajuan.berkas', [$item, 'surat'])" target="_blank">Lihat Surat</x-tombol>
            <x-tombol gaya="garis" :href="route('mahasiswa.pengajuan.berkas', [$item, 'cv'])" target="_blank">Lihat CV</x-tombol>

            @if ($item->status === 'diterima' && $item->file_loa)
                <x-tombol :href="route('mahasiswa.pengajuan.loa', $item)" target="_blank">
                    <i class="bi bi-download"></i> Unduh Surat LOA
                </x-tombol>
            @endif

            @if ($item->status === 'revisi')
                <x-tombol :href="route('mahasiswa.pengajuan.edit', $item)">Perbaiki</x-tombol>
            @endif
        </div>
    </x-kartu>
@empty
    <x-kartu>
        <p class="text-abu">Belum ada pengajuan.</p>
    </x-kartu>
@endforelse
@endsection