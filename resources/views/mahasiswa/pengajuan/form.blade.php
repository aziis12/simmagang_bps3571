@extends('layouts.mahasiswa')

@section('judul', 'Ajukan Magang')
@section('subjudul', 'Lengkapi data diri dan data magang')

@section('konten')
<form method="POST" action="{{ route('mahasiswa.pengajuan.store') }}">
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
        <div class="mt-3 grid gap-x-4 md:grid-cols-2" data-unggah="{{ route('mahasiswa.pengajuan.unggah') }}">
            @foreach (['surat' => 'Surat Pengajuan', 'cv' => 'CV', 'proposal' => 'Proposal (boleh kosong)', 'projek' => 'Rencana Mini Projek (boleh kosong)'] as $jenis => $label)
                <div class="mb-3.5">
                    <x-input :label="$label.' - PDF, maksimal 2 MB'" type="file" accept=".pdf" data-jenis="{{ $jenis }}" />
                    <p class="text-sm text-abu" data-status="{{ $jenis }}">
                        {{ Storage::disk('local')->exists('sementara/'.$user->id.'/'.$jenis.'.pdf') ? '✓ Sudah tersimpan. Pilih lagi kalau mau ganti.' : 'Belum diunggah' }}
                    </p>
                </div>
            @endforeach
        </div>
    </x-kartu>

    <div class="flex flex-wrap gap-2">
        <x-tombol>Kirim Pengajuan</x-tombol>
        <x-tombol gaya="garis" :href="route('mahasiswa.pengajuan.index')">Batal</x-tombol>
    </div>
</form>
@endsection