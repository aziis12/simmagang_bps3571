@extends('layouts.mahasiswa')

@section('judul', 'Ajukan magang')
@section('subjudul', 'Isi 3 bagian, lalu kirim')

@section('konten')
<form method="POST" action="{{ route('mahasiswa.pengajuan.store') }}" enctype="multipart/form-data"
    data-simpan="pengajuan-{{ auth()->id() }}" @if ($errors->any()) data-eror @endif>
    @csrf

    <x-kartu judul="1. Data diri">
        <div class="mb-5 flex flex-col items-center text-center">
            <label for="foto" class="relative grid aspect-[3/4] w-32 cursor-pointer place-items-center overflow-hidden rounded-lg border-2 border-dashed border-biru bg-biru-muda">
                <span class="text-biru">
                    <i class="bi bi-person-fill block text-5xl"></i>
                    <small class="font-semibold">Pas foto 3x4</small>
                </span>

                <img id="pratinjau-foto" data-tanpa-skeleton alt="Pratinjau foto"
                    @if ($user->foto) src="{{ $user->fotoUrl() }}" @else hidden @endif
                    class="absolute inset-0 size-full object-cover object-top">

                <input type="file" id="foto" name="foto" accept="image/jpeg,image/png" class="sr-only" @required(! $user->foto)>
            </label>

            <label for="foto" class="mt-2 cursor-pointer text-sm font-semibold text-biru">
                {{ $user->foto ? 'Ganti foto' : 'Pilih foto' }}
            </label>
            <small class="text-abu">JPG atau PNG, maksimal 2 MB.</small>
        </div>

        <x-input label="Nama lengkap" type="text" name="name" value="{{ old('name', $profil ? $user->name : '') }}" required />

        <div class="grid items-end gap-x-4 md:grid-cols-2">
            <x-input label="NIM/Nomor Induk" type="text" name="nim" value="{{ old('nim', $profil?->nim) }}" required />
            <x-input label="Email" type="email" value="{{ $user->email }}" class="text-abu" disabled />
            <x-input label="Nama universitas/Sekolah" type="text" name="universitas" value="{{ old('universitas', $profil?->universitas) }}" required />
            <x-input label="Jurusan" type="text" name="jurusan" value="{{ old('jurusan', $profil?->jurusan) }}" required />
            <x-input label="Semester (boleh kosong)" type="number" name="semester" value="{{ old('semester', $profil?->semester) }}" min="1" max="14" />
            <x-input label="Nomor HP atau WhatsApp" type="tel" name="no_hp" value="{{ old('no_hp', $profil?->no_hp) }}" placeholder="Contoh: 081234567890" required />
        </div>

        <x-input label="Alamat (boleh kosong)" type="text" name="alamat" value="{{ old('alamat', $profil?->alamat) }}" />
    </x-kartu>

    <x-kartu judul="2. Jadwal magang">
        <div class="grid gap-x-4 md:grid-cols-2">
            <x-input label="Tanggal mulai" type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai') }}" required />
            <x-input label="Tanggal selesai" type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai') }}" required />
        </div>

        <x-select label="Jenis magang" name="jenis_magang" required>
            <option value="">Pilih jenis magang</option>
            @foreach (\App\Models\Pengajuan::JENIS as $nilai => $label)
                <option value="{{ $nilai }}" @selected(old('jenis_magang') === $nilai)>{{ $label }}</option>
            @endforeach
        </x-select>
    </x-kartu>

    <x-kartu judul="3. Unggah CV">
        <p class="mb-3 text-sm text-abu">Format PDF, paling besar 2 MB. Surat pengantar dan proposal baru diunggah setelah kamu lolos seleksi.</p>

        <div data-unggah="{{ route('mahasiswa.pengajuan.sementara') }}">
            <x-berkas label="CV" bantuan="Daftar riwayat hidup."
                jenis="cv" :nama="$sementara['cv'] ?? null" name="file_cv" accept=".pdf,application/pdf" />
        </div>
    </x-kartu>

    <div class="flex flex-col gap-2 md:flex-row">
        <x-tombol>Kirim pengajuan</x-tombol>
        <x-tombol gaya="garis" :href="route('mahasiswa.pengajuan.index')">Batal</x-tombol>
    </div>
</form>

<script>
    document.getElementById('foto').addEventListener('change', function () {
        const gambar = document.getElementById('pratinjau-foto');
        const file = this.files[0];

        if (!file) return;

        gambar.src = URL.createObjectURL(file);
        gambar.hidden = false;
    });
</script>
@endsection