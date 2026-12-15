@extends('layouts.admin')

@section('judul', 'Detail pengajuan')
@section('subjudul', $pengajuan->user->name)

@section('konten')
@php
    $profil = $pengajuan->user->profil;
    $rincian = [
        'NIM' => $profil?->nim,
        'Universitas' => $profil?->universitas,
        'Jurusan' => $profil?->jurusan,
        'Semester' => $profil?->semester ?? '-',
        'Nomor HP' => $profil?->no_hp,
        'Email' => $pengajuan->user->email,
        'Periode' => $pengajuan->tanggal_mulai->translatedFormat('d F Y').' sampai '.$pengajuan->tanggal_selesai->translatedFormat('d F Y'),
        'Bidang' => $pengajuan->unit?->nama ?? 'Tidak memilih',
    ];
@endphp

<x-kartu>
    <div class="flex items-start gap-4">
        <div class="grid aspect-[3/4] w-20 flex-none place-items-center overflow-hidden rounded-xl border border-garis bg-biru-muda">
            @if ($pengajuan->user->foto)
                <img src="{{ $pengajuan->user->fotoUrl() }}" alt="Foto {{ $pengajuan->user->name }}" class="size-full object-cover object-top">
            @else
                <i class="bi bi-person text-4xl text-abu"></i>
            @endif
        </div>

        <div class="min-w-0 flex-1">
            <x-status :jenis="$pengajuan->labelStatus()" />
            <h2 class="mt-1 text-lg leading-tight font-bold wrap-anywhere">{{ $pengajuan->user->name }}</h2>
            <p class="text-sm text-abu">{{ $profil?->universitas }}</p>
        </div>
    </div>

    <dl class="mt-4 grid grid-cols-[92px_1fr] gap-x-3 gap-y-2 text-sm md:grid-cols-[150px_1fr]">
        @foreach ($rincian as $nama => $isi)
            <dt class="text-abu">{{ $nama }}</dt>
            <dd class="font-semibold wrap-anywhere">{{ $isi }}</dd>
        @endforeach
    </dl>

    @if ($pengajuan->deskripsi_projek)
        <p class="mt-4 text-sm text-abu">Rencana mini projek</p>
        <p class="text-sm whitespace-pre-line wrap-anywhere">{{ $pengajuan->deskripsi_projek }}</p>
    @endif

    <div class="mt-4 flex flex-wrap gap-2">
        <x-tombol gaya="garis" kecil :href="route('admin.pengajuan.berkas', [$pengajuan, 'surat'])" target="_blank">Surat</x-tombol>
        <x-tombol gaya="garis" kecil :href="route('admin.pengajuan.berkas', [$pengajuan, 'cv'])" target="_blank">CV</x-tombol>

        @if ($pengajuan->file_proposal)
            <x-tombol gaya="garis" kecil :href="route('admin.pengajuan.berkas', [$pengajuan, 'proposal'])" target="_blank">Proposal</x-tombol>
        @endif

        @if ($pengajuan->file_loa)
            <x-tombol gaya="garis" kecil :href="route('admin.pengajuan.loa', $pengajuan)" target="_blank">LOA</x-tombol>
        @endif
    </div>
</x-kartu>

<x-kartu judul="Keputusan">
    @if (in_array($pengajuan->status, ['diajukan', 'diproses']))
        <form method="POST" action="{{ route('admin.pengajuan.update', $pengajuan) }}" enctype="multipart/form-data"
            data-simpan="keputusan-{{ $pengajuan->id }}" @if ($errors->any()) data-eror @endif>
            @csrf
            @method('PUT')

            <x-input label="Nama pembimbing (diisi jika diterima)" type="text" name="nama_pembimbing" value="{{ old('nama_pembimbing') }}" />
            <x-berkas label="Surat LOA (diisi jika diterima)" bantuan="PDF, paling besar 2 MB."
                name="file_loa" accept=".pdf,application/pdf" />
            <x-textarea label="Alasan penolakan (diisi jika ditolak)" name="catatan_admin" rows="2">{{ old('catatan_admin') }}</x-textarea>

            <div class="grid grid-cols-2 gap-2.5 md:flex">
                <x-tombol name="status" value="diterima" onclick="return confirm('Terima pengajuan ini?')">Terima</x-tombol>
                <x-tombol gaya="merah" name="status" value="ditolak" onclick="return confirm('Tolak pengajuan ini?')">Tolak</x-tombol>
            </div>
        </form>
    @elseif ($pengajuan->status === 'diterima')
        <p class="text-sm text-abu">{{ $pengajuan->selesai() ? 'Magang sudah selesai.' : 'Pengajuan ini sudah diterima.' }}</p>
        <p class="mt-2 text-sm text-abu">Pembimbing: <strong class="text-teks">{{ $pengajuan->nama_pembimbing }}</strong></p>
    @else
        <p class="text-sm text-abu">Pengajuan ini sudah ditolak.</p>
        <x-catatan :merah="true"><strong>Catatan:</strong> {{ $pengajuan->catatan_admin }}</x-catatan>
    @endif
</x-kartu>
@endsection