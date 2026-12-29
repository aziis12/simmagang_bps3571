@extends('layouts.mahasiswa')

@section('judul', 'Pengajuan')
@section('subjudul', 'Pengajuan magang kamu')

@section('konten')
{{-- Kalau sudah pernah mengajukan: kiri pengajuan, kanan chat. --}}
<div @class(['lg:grid lg:grid-cols-[minmax(0,5fr)_minmax(22rem,3fr)] lg:items-start lg:gap-4' => $daftar->isNotEmpty()])>
<div class="min-w-0">
@php($booking = $daftar->firstWhere('status', 'booking'))
@php($diterima = $daftar->firstWhere('status', 'diterima'))

@if ($booking)
    <x-banner-lolos :pengajuan="$booking" />
@elseif ($diterima)
    <x-banner-lolos :pengajuan="$diterima" />
@elseif ($alasan)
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
            <p>Jenis: {{ $item->labelJenis() }}</p>
            <p>Dikirim: {{ $item->created_at->translatedFormat('d F Y') }}</p>

            @if ($item->nama_pembimbing)
                <p>Pembimbing: {{ $item->nama_pembimbing }}</p>
            @endif

            @if ($item->status === 'dibatalkan')
                <p>Alasan batal: {{ $item->alasan_batal }}</p>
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

        @if ($item->catatan_admin && in_array($item->status, ['booking', 'diterima', 'ditolak']))
            <x-catatan :merah="$item->status === 'ditolak'"><strong>Catatan admin:</strong> {{ $item->catatan_admin }}</x-catatan>
        @endif

        @if ($item->status === 'booking')
            <form method="POST" action="{{ route('mahasiswa.pengajuan.lengkapi', $item) }}" enctype="multipart/form-data"
                class="mt-3 rounded-xl bg-biru-muda p-3.5">
                @csrf
                @method('PUT')

                <p class="mb-3 text-sm">
                    Unggah berkas paling lambat <strong>{{ $item->batas_berkas?->translatedFormat('d F Y') }}</strong>.
                    Butuh waktu tambahan? Tanyakan lewat kolom chat.
                </p>

                <x-berkas label="{{ $item->file_surat ? 'Surat pengantar baru (kalau diminta ganti)' : 'Surat pengantar (wajib)' }}"
                    bantuan="PDF, paling besar 2 MB." name="file_surat" accept=".pdf,application/pdf" />
                <x-berkas label="Proposal (boleh kosong)" bantuan="PDF, paling besar 2 MB."
                    name="file_proposal" accept=".pdf,application/pdf" />
                <x-textarea label="Rencana mini projek (boleh kosong)" bantuan="Apa yang ingin kamu kerjakan selama magang? Cukup beberapa kalimat."
                    name="deskripsi_projek" rows="4" maxlength="2000">{{ old('deskripsi_projek', $item->deskripsi_projek) }}</x-textarea>

                <x-tombol>Kirim berkas</x-tombol>
            </form>
        @endif

        <div class="mt-3 flex flex-wrap gap-2">
            @if ($item->file_surat)
                <x-tombol gaya="garis" kecil :href="route('mahasiswa.pengajuan.berkas', [$item, 'surat'])" target="_blank">Surat</x-tombol>
            @endif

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

        @if (in_array($item->status, ['diajukan', 'diproses', 'booking', 'cek_berkas']) || ($item->status === 'diterima' && $item->tanggal_mulai->gt(today())))
            <details class="mt-3 border-t border-garis pt-3">
                <summary class="cursor-pointer text-sm font-semibold text-red-700">Batalkan pengajuan</summary>
                <form method="POST" action="{{ route('mahasiswa.pengajuan.batal', $item) }}" class="mt-2"
                    onsubmit="return confirm('Yakin batalkan pengajuan ini?')">
                    @csrf
                    @method('PUT')
                    <x-textarea label="Alasan batal" name="alasan_batal" rows="2" maxlength="255" required></x-textarea>
                    <x-tombol gaya="merah" kecil>Ya, batalkan</x-tombol>
                </form>
            </details>
        @endif
    </x-kartu>
@empty
    <x-kartu>
        <p class="text-sm text-abu">Belum ada pengajuan.</p>
    </x-kartu>
@endforelse

</div>

@if ($daftar->isNotEmpty())
    @include('partials.chat', ['mahasiswa' => $user])
@endif
</div>
@endsection