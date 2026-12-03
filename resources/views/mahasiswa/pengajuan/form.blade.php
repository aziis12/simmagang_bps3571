@extends('layouts.mahasiswa')

@section('judul', $pengajuan ? 'Perbaiki Pengajuan' : 'Ajukan Magang')
@section('subjudul', 'Isi data dengan benar')

@section('konten')
@if ($pengajuan?->catatan_admin)
    <x-catatan class="mt-0 mb-5"><strong>Catatan admin:</strong> {{ $pengajuan->catatan_admin }}</x-catatan>
@endif

<x-kartu>
    <form method="POST" enctype="multipart/form-data"
        action="{{ $pengajuan ? route('mahasiswa.pengajuan.update', $pengajuan) : route('mahasiswa.pengajuan.store') }}">
        @csrf
        @if ($pengajuan)
            @method('PUT')
        @endif

        <div class="grid gap-x-4 md:grid-cols-2">
            <x-input label="Tanggal Mulai" type="date" name="tanggal_mulai" min="{{ date('Y-m-d') }}" required
                value="{{ old('tanggal_mulai', $pengajuan?->tanggal_mulai->format('Y-m-d')) }}" />
            <x-input label="Tanggal Selesai" type="date" name="tanggal_selesai" min="{{ date('Y-m-d') }}" required
                value="{{ old('tanggal_selesai', $pengajuan?->tanggal_selesai->format('Y-m-d')) }}" />
        </div>

        <x-select label="Bidang yang Diminati (boleh kosong)" name="unit_kerja_id">
            <option value="">Tidak memilih</option>
            @foreach ($bidang as $item)
                <option value="{{ $item->id }}" @selected(old('unit_kerja_id', $pengajuan?->unit_kerja_id) == $item->id)>
                    {{ $item->nama }}
                </option>
            @endforeach
        </x-select>

        <div class="grid gap-x-4 md:grid-cols-2">
            <x-input label="Surat Pengajuan (PDF, maksimal 2 MB)" type="file" name="file_surat" accept=".pdf" :required="! $pengajuan" />
            <x-input label="CV (PDF, maksimal 2 MB)" type="file" name="file_cv" accept=".pdf" :required="! $pengajuan" />
        </div>

        @if ($pengajuan)
            <p class="text-abu">Kosongkan pilihan file kalau tidak ingin menggantinya.</p>
        @endif

        <div class="mt-4 flex flex-wrap gap-2">
            <x-tombol>Kirim</x-tombol>
            <x-tombol gaya="garis" :href="route('mahasiswa.pengajuan.index')">Batal</x-tombol>
        </div>
    </form>
</x-kartu>
@endsection