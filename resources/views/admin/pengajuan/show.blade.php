@extends('layouts.admin')

@section('judul', 'Detail Pengajuan')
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
        'Periode' => $pengajuan->tanggal_mulai->translatedFormat('d F Y').' - '.$pengajuan->tanggal_selesai->translatedFormat('d F Y'),
        'Bidang' => $pengajuan->unit?->nama ?? 'Tidak memilih',
    ];
@endphp

<x-kartu>
    <x-status :jenis="$pengajuan->labelStatus()" />

    <dl class="mt-3 grid grid-cols-[110px_1fr] gap-x-3.5 gap-y-1.5 md:grid-cols-[150px_1fr]">
        @foreach ($rincian as $nama => $isi)
            <dt class="text-abu">{{ $nama }}</dt>
            <dd class="font-semibold wrap-anywhere">{{ $isi }}</dd>
        @endforeach
    </dl>

    <div class="mt-4 flex flex-wrap gap-2">
        <x-tombol gaya="garis" :href="route('admin.pengajuan.berkas', [$pengajuan, 'surat'])" target="_blank">Lihat Surat</x-tombol>
        <x-tombol gaya="garis" :href="route('admin.pengajuan.berkas', [$pengajuan, 'cv'])" target="_blank">Lihat CV</x-tombol>

        @if ($pengajuan->file_loa)
            <x-tombol gaya="garis" :href="route('admin.pengajuan.loa', $pengajuan)" target="_blank">Lihat LOA</x-tombol>
        @endif
    </div>
</x-kartu>

<x-kartu judul="Peserta pada Tanggal Ini">
    <p class="text-abu">Paling banyak <strong class="text-teks">{{ $terbanyak }} peserta lain</strong> magang di hari yang sama.</p>

    @if ($kuota)
        <p class="text-abu">Kuota {{ $kuota }}, sisa tempat: <strong class="text-teks">{{ max($kuota - $terbanyak, 0) }}</strong></p>
    @else
        <p class="text-abu">Kuota belum diatur.</p>
    @endif

    @if ($pesertaLain->isNotEmpty())
        <ul class="mt-2.5 ml-5 list-disc text-sm">
            @foreach ($pesertaLain as $peserta)
                <li>{{ $peserta->user->name }} ({{ $peserta->tanggal_mulai->format('d/m/Y') }} - {{ $peserta->tanggal_selesai->format('d/m/Y') }})</li>
            @endforeach
        </ul>
    @endif
</x-kartu>

<x-kartu judul="Keputusan">
    @if (in_array($pengajuan->status, ['diproses', 'diterima']))
        <form method="POST" action="{{ route('admin.pengajuan.update', $pengajuan) }}" enctype="multipart/form-data" class="mt-3">
            @csrf
            @method('PUT')

            <x-input label="Nama Pembimbing (wajib jika diterima)" type="text" name="nama_pembimbing"
                value="{{ old('nama_pembimbing', $pengajuan->nama_pembimbing) }}" />

            <x-input :label="'Surat LOA (PDF, maksimal 2 MB)'.($pengajuan->file_loa ? '. Kosongkan jika tidak diganti' : ' - wajib jika diterima')"
                type="file" name="file_loa" accept=".pdf" />

            <x-textarea label="Catatan (wajib jika revisi atau ditolak)" name="catatan_admin" rows="3">{{ old('catatan_admin', $pengajuan->status === 'diterima' ? $pengajuan->catatan_admin : '') }}</x-textarea>

            <div class="mt-4 flex flex-wrap gap-2">
                @if ($pengajuan->status === 'diterima')
                    <x-tombol name="status" value="diterima">Simpan Perubahan</x-tombol>
                @else
                    <x-tombol name="status" value="diterima">Terima</x-tombol>
                    <x-tombol gaya="kuning" name="status" value="revisi">Minta Revisi</x-tombol>
                    <x-tombol gaya="merah" name="status" value="ditolak">Tolak</x-tombol>
                @endif
            </div>
        </form>
    @else
        <p class="text-abu">{{ $pengajuan->status === 'revisi' ? 'Menunggu perbaikan dari mahasiswa.' : 'Pengajuan ini sudah ditolak.' }}</p>
        <x-catatan><strong>Catatan:</strong> {{ $pengajuan->catatan_admin }}</x-catatan>
    @endif
</x-kartu>
@endsection