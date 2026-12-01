@extends('layouts.mahasiswa')

@section('judul', $pengajuan ? 'Perbaiki Pengajuan' : 'Ajukan Magang')
@section('subjudul', 'Isi data dengan benar')

@section('konten')
@if ($pengajuan?->catatan_admin)
    <div class="catatan"><strong>Catatan admin:</strong> {{ $pengajuan->catatan_admin }}</div>
@endif

<div class="kartu">
    <form method="POST" enctype="multipart/form-data"
        action="{{ $pengajuan ? route('mahasiswa.pengajuan.update', $pengajuan) : route('mahasiswa.pengajuan.store') }}">
        @csrf
        @if ($pengajuan)
            @method('PUT')
        @endif

        <div class="dua-kolom">
            <label>Tanggal Mulai
                <input type="date" name="tanggal_mulai" min="{{ date('Y-m-d') }}" required
                    value="{{ old('tanggal_mulai', $pengajuan?->tanggal_mulai->format('Y-m-d')) }}">
            </label>
            <label>Tanggal Selesai
                <input type="date" name="tanggal_selesai" min="{{ date('Y-m-d') }}" required
                    value="{{ old('tanggal_selesai', $pengajuan?->tanggal_selesai->format('Y-m-d')) }}">
            </label>
        </div>

        <label>Bidang yang Diminati (boleh kosong)
            <select name="unit_kerja_id">
                <option value="">Tidak memilih</option>
                @foreach ($bidang as $item)
                    <option value="{{ $item->id }}" @selected(old('unit_kerja_id', $pengajuan?->unit_kerja_id) == $item->id)>
                        {{ $item->nama }}
                    </option>
                @endforeach
            </select>
        </label>

        <div class="dua-kolom">
            <label>Surat Pengajuan (PDF, maksimal 2 MB)
                <input type="file" name="file_surat" accept=".pdf" @required(! $pengajuan)>
            </label>
            <label>CV (PDF, maksimal 2 MB)
                <input type="file" name="file_cv" accept=".pdf" @required(! $pengajuan)>
            </label>
        </div>

        @if ($pengajuan)
            <p>Kosongkan pilihan file kalau tidak ingin menggantinya.</p>
        @endif

        <div class="aksi">
            <button type="submit" class="tombol">Kirim</button>
            <a href="{{ route('mahasiswa.pengajuan.index') }}" class="tombol garis">Batal</a>
        </div>
    </form>
</div>
@endsection