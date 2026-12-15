@extends('layouts.mahasiswa')

@section('judul', 'Profil')
@section('subjudul', 'Foto, data diri, dan password')

@section('konten')
<x-kartu judul="Foto profil">
    <div class="flex items-start gap-4">
        <div class="grid aspect-[3/4] w-24 flex-none place-items-center overflow-hidden rounded-xl border border-garis bg-biru-muda">
            @if ($user->foto)
                <img src="{{ $user->fotoUrl() }}" alt="Foto {{ $user->name }}" class="size-full object-cover object-top">
            @else
                <i class="bi bi-person text-5xl text-abu"></i>
            @endif
        </div>

        <p class="min-w-0 flex-1 text-sm text-abu">Gunakan pas foto tegak ukuran 3x4 atau 4x6. Format JPG atau PNG, maksimal 2 MB.</p>
    </div>

    <form method="POST" action="{{ route('mahasiswa.profil.foto') }}" enctype="multipart/form-data" class="mt-4">
        @csrf
        @method('PUT')
        <x-berkas label="Pilih foto" name="foto" accept="image/jpeg,image/png" required />
        <x-tombol class="w-full">Simpan foto</x-tombol>
    </form>

    @if ($user->foto)
        <form method="POST" action="{{ route('mahasiswa.profil.foto.hapus') }}" class="mt-2"
            onsubmit="return confirm('Hapus foto profil?')">
            @csrf
            @method('DELETE')
            <x-tombol gaya="merah" kecil>Hapus foto</x-tombol>
        </form>
    @endif
</x-kartu>

<x-kartu judul="Data diri">
    <form method="POST" action="{{ route('mahasiswa.profil.update') }}">
        @csrf
        @method('PUT')
        <div class="grid gap-x-4 md:grid-cols-2">
            <x-input label="Nama lengkap" type="text" name="name" value="{{ old('name', $user->name) }}" required />
            <x-input label="Email" type="email" value="{{ $user->email }}" class="text-abu" disabled />
            <x-input label="NIM" type="text" name="nim" value="{{ old('nim', $profil?->nim) }}" required />
            <x-input label="Nomor HP" type="tel" name="no_hp" value="{{ old('no_hp', $profil?->no_hp) }}" required />
            <x-input label="Universitas" type="text" name="universitas" value="{{ old('universitas', $profil?->universitas) }}" required />
            <x-input label="Jurusan" type="text" name="jurusan" value="{{ old('jurusan', $profil?->jurusan) }}" required />
            <x-input label="Semester" type="number" name="semester" value="{{ old('semester', $profil?->semester) }}" min="1" max="14" />
            <x-input label="Alamat" type="text" name="alamat" value="{{ old('alamat', $profil?->alamat) }}" />
        </div>
        <x-tombol class="w-full md:w-auto">Simpan</x-tombol>
    </form>
</x-kartu>

<x-kartu judul="Ganti password">
    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        @method('PUT')
        <x-input label="Password lama" type="password" name="password_lama" required />
        <div class="grid gap-x-4 md:grid-cols-2">
            <x-input label="Password baru (minimal 8 karakter)" type="password" name="password" minlength="8" required />
            <x-input label="Ulangi password baru" type="password" name="password_confirmation" minlength="8" required />
        </div>
        <x-tombol class="w-full md:w-auto">Ganti password</x-tombol>
    </form>
</x-kartu>
@endsection