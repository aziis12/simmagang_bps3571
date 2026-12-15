@extends('layouts.mahasiswa')

@section('judul', 'Pengajuan')
@section('subjudul', 'Pengajuan magang kamu')

@section('konten')
@if ($alasan)
    <x-catatan>{{ $alasan }}</x-catatan>
@else
    <x-tombol class="mb-3 w-full md:w-auto" :href="route('mahasiswa.pengajuan.create')">
        <i class="bi bi-plus-lg"></i> Ajukan magang
    </x-tombol>
@endif
@if ($daftar->isNotEmpty())
    <x-catatan>Hasil pengajuan juga dikirim ke email. Kalau belum ada, cek folder <strong>Spam</strong>.</x-catatan>
@endif
@forelse ($daftar as $item)
    <x-kartu>
        <div class="flex items-start justify-between gap-2">
            <h3 class="font-bold">{{ $item->tanggal_mulai->translatedFormat('d M Y') }} sampai {{ $item->tanggal_selesai->translatedFormat('d M Y') }}</h3>
            <x-status :jenis="$item->labelStatus()" />
        </div>

        <div class="mt-1 text-sm text-abu">
            <p>Bidang: {{ $item->unit?->nama ?? 'Tidak memilih' }}</p>
            <p>Dikirim: {{ $item->created_at->translatedFormat('d F Y') }}</p>

            @if ($item->nama_pembimbing)
                <p>Pembimbing: {{ $item->nama_pembimbing }}</p>
            @endif
        </div>

        @if ($item->deskripsi_projek)
            <div class="mt-3 text-sm">
                <strong>Rencana mini projek</strong>
                <p class="whitespace-pre-line wrap-anywhere text-abu">{{ $item->deskripsi_projek }}</p>
            </div>
        @endif

        @if ($item->selesai())
            <p class="mt-3 rounded-xl bg-slate-100 px-3.5 py-2.5 text-sm text-slate-700">
                <i class="bi bi-check-circle-fill"></i>
                Masa magang sudah selesai pada {{ $item->tanggal_selesai->translatedFormat('d F Y') }}.
            </p>
        @endif

        @if ($item->catatan_admin && in_array($item->status, ['diterima', 'ditolak']))
            <x-catatan :merah="$item->status === 'ditolak'"><strong>Catatan admin:</strong> {{ $item->catatan_admin }}</x-catatan>
        @endif

        <div class="mt-3 flex flex-wrap gap-2">
            <x-tombol gaya="garis" kecil :href="route('mahasiswa.pengajuan.berkas', [$item, 'surat'])" target="_blank">Surat</x-tombol>
            <x-tombol gaya="garis" kecil :href="route('mahasiswa.pengajuan.berkas', [$item, 'cv'])" target="_blank">CV</x-tombol>

            @if ($item->file_proposal)
                <x-tombol gaya="garis" kecil :href="route('mahasiswa.pengajuan.berkas', [$item, 'proposal'])" target="_blank">Proposal</x-tombol>
            @endif

            @if ($item->status === 'diterima' && $item->file_loa)
                <x-tombol kecil :href="route('mahasiswa.pengajuan.loa', $item)" target="_blank">
                    <i class="bi bi-download"></i> Surat LOA
                </x-tombol>
            @endif
        </div>
    </x-kartu>
@empty
    <x-kartu>
        <p class="text-sm text-abu">Belum ada pengajuan.</p>
    </x-kartu>
@endforelse
@endsection