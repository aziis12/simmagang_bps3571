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
        'Jenis magang' => $pengajuan->labelJenis(),
        'Periode' => $pengajuan->tanggal_mulai->translatedFormat('d F Y').' sampai '.$pengajuan->tanggal_selesai->translatedFormat('d F Y'),
        'Batas berkas' => $pengajuan->batas_berkas?->translatedFormat('d F Y') ?? '-',
    ];
@endphp

{{-- Kiri pengajuan, kanan chat. --}}
<div class="lg:grid lg:grid-cols-[minmax(0,5fr)_minmax(22rem,3fr)] lg:items-start lg:gap-4">
<div class="min-w-0">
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
        @if ($pengajuan->file_surat)
            <x-tombol gaya="garis" kecil :href="route('admin.pengajuan.berkas', [$pengajuan, 'surat'])" target="_blank">Surat</x-tombol>
        @endif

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
    @php($cukup = \App\Models\KebutuhanMagang::bulanCukup($pengajuan->tanggal_mulai, $pengajuan->tanggal_selesai))
    @if ($cukup && ! in_array($pengajuan->status, ['diterima', 'ditolak', 'dibatalkan']))
        <x-catatan>Sudah ditandai cukup: {{ implode(', ', $cukup) }}. Pengajuan tetap bisa diloloskan.</x-catatan>
    @endif

    @error('aksi')
        <x-catatan :merah="true">{{ $message }}</x-catatan>
    @enderror

    @if ($pengajuan->status === 'dibatalkan')
        <p class="text-sm text-abu">Pengajuan ini dibatalkan oleh mahasiswa.</p>
        <x-catatan :merah="true"><strong>Alasan:</strong> {{ $pengajuan->alasan_batal }}</x-catatan>
    @elseif ($pengajuan->status === 'diterima')
        <p class="text-sm text-abu">{{ $pengajuan->selesai() ? 'Magang sudah selesai.' : 'Pengajuan ini sudah diterima.' }}</p>
        <p class="mt-2 text-sm text-abu">Pembimbing: <strong class="text-teks">{{ $pengajuan->nama_pembimbing }}</strong></p>
        @unless ($pengajuan->selesai())
        <form method="POST" action="{{ route('admin.pengajuan.pembimbing', $pengajuan) }}" class="mt-3">
            @csrf
            @method('PUT')
            @include('admin.pengajuan.pilih-pembimbing')
            <x-tombol kecil gaya="garis">Simpan pembimbing</x-tombol>
        </form>
        @endunless
    @elseif ($pengajuan->status === 'ditolak')
        <p class="text-sm text-abu">Pengajuan ini sudah ditolak.</p>
        <x-catatan :merah="true"><strong>Catatan:</strong> {{ $pengajuan->catatan_admin }}</x-catatan>
    @else
        @if (in_array($pengajuan->status, ['diajukan', 'diproses']))
            <p class="mb-3 text-sm text-abu">Periksa CV.</p>
        @elseif ($pengajuan->status === 'booking')
            <p class="mb-3 text-sm text-abu">Menunggu mahasiswa mengunggah berkas.</p>
        @elseif ($pengajuan->status === 'hangus')
            <p class="mb-3 text-sm text-abu">Booking hangus karena lewat batas. Bisa dihidupkan lagi.</p>
        @endif

        <form method="POST" action="{{ route('admin.pengajuan.update', $pengajuan) }}" enctype="multipart/form-data"
            data-simpan="keputusan-{{ $pengajuan->id }}" @if ($errors->any()) data-eror @endif>
            @csrf
            @method('PUT')

            @if ($pengajuan->status === 'cek_berkas')
                @include('admin.pengajuan.pilih-pembimbing', ['keterangan' => ' (diisi jika diterima)'])
                <x-berkas label="Surat LOA (diisi jika diterima)" bantuan="PDF, paling besar 2 MB."
                    name="file_loa" accept=".pdf,application/pdf" />
            @endif

            @if (in_array($pengajuan->status, ['booking', 'hangus']))
                <x-catatan>
                    Batas saat ini: <strong>{{ $pengajuan->batas_berkas?->translatedFormat('d F Y') ?? '-' }}</strong>.
                    Pilih tanggal terakhir yang baru. Mahasiswa bisa mengunggah sampai akhir tanggal itu,
                    dan batasnya masih bisa diperpanjang lagi.
                </x-catatan>
                <x-input label="Perpanjang sampai tanggal" type="date" name="batas_baru"
                    min="{{ $pengajuan->batasPalingAwal()->toDateString() }}" value="{{ old('batas_baru') }}" />
            @endif

            @if ($pengajuan->status !== 'hangus')
                <x-textarea label="Catatan (wajib jika ditolak atau minta perbaikan)" name="catatan_admin" rows="2">{{ old('catatan_admin') }}</x-textarea>
            @endif

            <div class="flex flex-wrap gap-2.5">
                @if (in_array($pengajuan->status, ['diajukan', 'diproses']))
                    <x-tombol name="aksi" value="booking" onclick="return confirm('Loloskan pengajuan ini?')">Loloskan</x-tombol>
                @endif

                @if (in_array($pengajuan->status, ['booking', 'hangus']))
                    <x-tombol name="aksi" value="perpanjang">Perpanjang batas</x-tombol>
                @endif

                @if ($pengajuan->status === 'cek_berkas')
                    <x-tombol name="aksi" value="terima" onclick="return confirm('Terima pengajuan ini?')">Terima</x-tombol>
                    <x-tombol gaya="kuning" name="aksi" value="perbaiki">Minta perbaikan</x-tombol>
                @endif

                @if ($pengajuan->status !== 'hangus')
                    <x-tombol gaya="merah" name="aksi" value="tolak" onclick="return confirm('Tolak pengajuan ini?')">Tolak</x-tombol>
                @endif
            </div>
        </form>
    @endif
</x-kartu>

</div>

@include('partials.chat', ['mahasiswa' => $pengajuan->user])
</div>
@endsection