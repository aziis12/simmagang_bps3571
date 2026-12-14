@extends('layouts.mahasiswa')

@section('judul', 'Pengajuan')
@section('subjudul', 'Pengajuan magang kamu')

@section('konten')
@if ($alasan)
    <x-catatan>{{ $alasan }}</x-catatan>
@else
    <x-tombol class="mb-5" :href="route('mahasiswa.pengajuan.create')">
        <i class="bi bi-plus-lg"></i> Ajukan Magang
    </x-tombol>
@endif
@if ($daftar->isNotEmpty())
    <x-catatan>Hasil pengajuan juga dikirim ke email. Kalau belum ada, cek folder <strong>Spam</strong>.</x-catatan>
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

        @if ($item->deskripsi_projek)
            <div class="mt-3">
                <strong>Rencana Mini Projek</strong>
                <p class="whitespace-pre-line wrap-anywhere text-abu">{{ $item->deskripsi_projek }}</p>
            </div>
        @endif

        @if ($item->selesai())
            <p class="mt-3 rounded-xl bg-slate-100 px-4 py-3 text-sm text-slate-700">
                <i class="bi bi-check-circle-fill"></i>
                Masa magang sudah selesai pada {{ $item->tanggal_selesai->translatedFormat('d F Y') }}.
            </p>
        @endif

        @if ($item->catatan_admin && in_array($item->status, ['diterima', 'ditolak']))
            <x-catatan :merah="$item->status === 'ditolak'"><strong>Catatan admin:</strong> {{ $item->catatan_admin }}</x-catatan>
        @endif

        <div class="mt-4 flex flex-wrap gap-2">
            <x-tombol gaya="garis" :href="route('mahasiswa.pengajuan.berkas', [$item, 'surat'])" target="_blank">Lihat Surat</x-tombol>
            <x-tombol gaya="garis" :href="route('mahasiswa.pengajuan.berkas', [$item, 'cv'])" target="_blank">Lihat CV</x-tombol>

            @if ($item->file_proposal)
                <x-tombol gaya="garis" :href="route('mahasiswa.pengajuan.berkas', [$item, 'proposal'])" target="_blank">Lihat Proposal</x-tombol>
            @endif

            @if ($item->status === 'diterima' && $item->file_loa)
                <x-tombol :href="route('mahasiswa.pengajuan.loa', $item)" target="_blank">
                    <i class="bi bi-download"></i> Unduh Surat LOA
                </x-tombol>
            @endif
        </div>
    </x-kartu>
@empty
    <x-kartu>
        <p class="text-abu">Belum ada pengajuan.</p>
    </x-kartu>
@endforelse
@endsection