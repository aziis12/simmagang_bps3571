@extends('layouts.mahasiswa')

@section('judul', 'Pengajuan')
@section('subjudul', 'Pengajuan magang kamu')

@section('konten')
@if ($user->bisaMengajukan())
    <a href="{{ route('mahasiswa.pengajuan.create') }}" class="tombol tambah">
        <i class="bi bi-plus-lg"></i> Ajukan Magang
    </a>
@endif

@forelse ($daftar as $item)
    <div class="kartu">
        <span class="status {{ $item->labelStatus() }}">{{ ucfirst($item->labelStatus()) }}</span>
        <h3>{{ $item->tanggal_mulai->translatedFormat('d F Y') }} - {{ $item->tanggal_selesai->translatedFormat('d F Y') }}</h3>
        <p>Bidang: {{ $item->unit?->nama ?? 'Tidak memilih' }}</p>
        <p>Dikirim: {{ $item->created_at->translatedFormat('d F Y') }}</p>

        @if ($item->nama_pembimbing)
            <p>Pembimbing: {{ $item->nama_pembimbing }}</p>
        @endif

        @if ($item->catatan_admin && ! in_array($item->status, ['diajukan', 'diproses']))
            <div class="catatan"><strong>Catatan admin:</strong> {{ $item->catatan_admin }}</div>
        @endif

        <div class="aksi">
            <a href="{{ route('mahasiswa.pengajuan.berkas', [$item, 'surat']) }}" target="_blank" class="tombol garis">Lihat Surat</a>
            <a href="{{ route('mahasiswa.pengajuan.berkas', [$item, 'cv']) }}" target="_blank" class="tombol garis">Lihat CV</a>

            @if ($item->status === 'diterima' && $item->file_loa)
                <a href="{{ route('mahasiswa.pengajuan.loa', $item) }}" target="_blank" class="tombol">
                    <i class="bi bi-download"></i> Unduh Surat LOA
                </a>
            @endif

            @if ($item->status === 'revisi')
                <a href="{{ route('mahasiswa.pengajuan.edit', $item) }}" class="tombol">Perbaiki</a>
            @endif
        </div>
    </div>
@empty
    <div class="kartu">
        <p>Belum ada pengajuan.</p>
    </div>
@endforelse
@endsection