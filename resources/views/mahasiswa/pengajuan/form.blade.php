@extends('layouts.mahasiswa')

@section('judul', 'Ajukan Magang')
@section('subjudul', 'Isi 4 bagian di bawah, lalu tekan Kirim Pengajuan')

@section('konten')
<form method="POST" action="{{ route('mahasiswa.pengajuan.store') }}" enctype="multipart/form-data"
    data-simpan="pengajuan-{{ auth()->id() }}" @if ($errors->any()) data-eror @endif>
    @csrf

    <x-kartu judul="1. Data Diri">
        <p class="mb-4 text-abu">Semua wajib diisi, kecuali yang tertulis "boleh kosong".</p>

        <div class="grid items-end gap-x-4 md:grid-cols-2">
            <x-input label="Nama Lengkap" type="text" name="name" value="{{ old('name', $profil ? $user->name : '') }}" required />
            <x-input label="Email" type="email" value="{{ $user->email }}" class="text-abu disabled:bg-latar" disabled />
            <x-input label="NIM (Nomor Induk Mahasiswa)" type="text" name="nim" value="{{ old('nim', $profil?->nim) }}" required />
            <x-input label="Nomor HP / WhatsApp" type="tel" name="no_hp" value="{{ old('no_hp', $profil?->no_hp) }}" placeholder="Contoh: 081234567890" required />
            <x-input label="Nama Universitas" type="text" name="universitas" value="{{ old('universitas', $profil?->universitas) }}" required />
            <x-input label="Jurusan" type="text" name="jurusan" value="{{ old('jurusan', $profil?->jurusan) }}" required />
            <x-input label="Semester (boleh kosong)" type="number" name="semester" value="{{ old('semester', $profil?->semester) }}" min="1" max="14" />
            <x-input label="Alamat (boleh kosong)" type="text" name="alamat" value="{{ old('alamat', $profil?->alamat) }}" />
        </div>
    </x-kartu>

    <x-kartu judul="2. Jadwal Magang">
        <p class="mb-4 text-abu">Kapan kamu mau mulai dan selesai magang?</p>

        <div class="grid gap-x-4 md:grid-cols-2">
            <x-input label="Tanggal Mulai" type="date" name="tanggal_mulai" min="{{ date('Y-m-d') }}" value="{{ old('tanggal_mulai') }}" required />
            <x-input label="Tanggal Selesai" type="date" name="tanggal_selesai" min="{{ date('Y-m-d') }}" value="{{ old('tanggal_selesai') }}" required />
        </div>

        <x-select label="Bidang yang Diminati (boleh kosong)" name="unit_kerja_id">
            <option value="">Tidak memilih</option>
            @foreach ($bidang as $item)
                <option value="{{ $item->id }}" @selected(old('unit_kerja_id') == $item->id)>{{ $item->nama }}</option>
            @endforeach
        </x-select>
    </x-kartu>

    <x-kartu judul="3. Unggah Berkas">
        <p class="mb-4 text-abu">Format PDF, paling besar 2 MB per berkas. Berkas yang sudah dipilih tetap tersimpan walau ada isian yang salah atau halaman dimuat ulang.</p>

        <div data-unggah="{{ route('mahasiswa.pengajuan.sementara') }}">
            <x-berkas label="Surat Pengajuan" bantuan="Surat pengantar magang dari kampus."
                jenis="surat" :nama="$sementara['surat'] ?? null" name="file_surat" accept=".pdf,application/pdf" />
            <x-berkas label="CV" bantuan="Daftar riwayat hidup."
                jenis="cv" :nama="$sementara['cv'] ?? null" name="file_cv" accept=".pdf,application/pdf" />
            <x-berkas label="Proposal (boleh kosong)" bantuan="Kalau kampusmu meminta proposal magang."
                jenis="proposal" :nama="$sementara['proposal'] ?? null" name="file_proposal" accept=".pdf,application/pdf" />
        </div>
    </x-kartu>

    <x-kartu judul="4. Rencana Mini Projek (boleh kosong)">
        <x-textarea label="Ceritakan rencanamu" bantuan="Apa yang ingin kamu buat atau kerjakan selama magang? Cukup beberapa kalimat."
            name="deskripsi_projek" rows="5" maxlength="2000"
            placeholder="Contoh: Saya ingin membuat dashboard sederhana untuk menampilkan data statistik.">{{ old('deskripsi_projek') }}</x-textarea>
    </x-kartu>

    <div class="flex flex-wrap gap-2">
        <x-tombol>Kirim Pengajuan</x-tombol>
        <x-tombol gaya="garis" :href="route('mahasiswa.pengajuan.index')">Batal</x-tombol>
    </div>
</form>
@endsection