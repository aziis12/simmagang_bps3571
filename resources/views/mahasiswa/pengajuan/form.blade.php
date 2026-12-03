@extends('layouts.mahasiswa')

@section('judul', 'Ajukan Magang')
@section('subjudul', 'Lengkapi data diri dan data magang')

@section('konten')
<form method="POST" action="{{ route('mahasiswa.pengajuan.store') }}" enctype="multipart/form-data">
    @csrf

    <x-kartu judul="Data Diri">
        <div class="mt-3 grid gap-x-4 md:grid-cols-2">
            <x-input label="Nama Lengkap" type="text" name="name" value="{{ old('name', $profil ? $user->name : '') }}" required />
            <x-input label="Email" type="email" value="{{ $user->email }}" class="text-abu disabled:bg-latar" disabled />
            <x-input label="NIM" type="text" name="nim" value="{{ old('nim', $profil?->nim) }}" required />
            <x-input label="Nomor HP" type="tel" name="no_hp" value="{{ old('no_hp', $profil?->no_hp) }}" required />
            <x-input label="Universitas" type="text" name="universitas" value="{{ old('universitas', $profil?->universitas) }}" required />
            <x-input label="Jurusan" type="text" name="jurusan" value="{{ old('jurusan', $profil?->jurusan) }}" required />
            <x-input label="Semester (boleh kosong)" type="number" name="semester" value="{{ old('semester', $profil?->semester) }}" min="1" max="14" />
            <x-input label="Alamat (boleh kosong)" type="text" name="alamat" value="{{ old('alamat', $profil?->alamat) }}" />
        </div>
    </x-kartu>

    <x-kartu judul="Data Magang">
        <div class="mt-3 grid gap-x-4 md:grid-cols-2">
            <x-input label="Tanggal Mulai" type="date" name="tanggal_mulai" min="{{ date('Y-m-d') }}" required
                value="{{ old('tanggal_mulai') }}" />
            <x-input label="Tanggal Selesai" type="date" name="tanggal_selesai" min="{{ date('Y-m-d') }}" required
                value="{{ old('tanggal_selesai') }}" />
        </div>

        <x-select label="Bidang yang Diminati (boleh kosong)" name="unit_kerja_id">
            <option value="">Tidak memilih</option>
            @foreach ($bidang as $item)
                <option value="{{ $item->id }}" @selected(old('unit_kerja_id') == $item->id)>
                    {{ $item->nama }}
                </option>
            @endforeach
        </x-select>
    </x-kartu>

    <x-kartu judul="Berkas">
        <div class="mt-3 grid gap-x-4 md:grid-cols-2">
            <x-input label="Surat Pengajuan (PDF, maksimal 2 MB)" type="file" name="file_surat" accept=".pdf" required />
            <x-input label="CV (PDF, maksimal 2 MB)" type="file" name="file_cv" accept=".pdf" required />
            <x-input label="Proposal (boleh kosong, PDF, maksimal 2 MB)" type="file" name="file_proposal" accept=".pdf" />
            <x-input label="Rencana Mini Projek (boleh kosong, PDF, maksimal 2 MB)" type="file" name="file_rencana_projek" accept=".pdf" />
        </div>
    </x-kartu>

    <div class="flex flex-wrap gap-2">
        <x-tombol>Kirim Pengajuan</x-tombol>
        <x-tombol gaya="garis" :href="route('mahasiswa.pengajuan.index')">Batal</x-tombol>
    </div>
</form>
@endsection