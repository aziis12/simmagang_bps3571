@extends('layouts.admin')
@use('App\Models\Situs')

@section('judul', 'Tampilan Situs')
@section('subjudul', 'Atur isi landing page, halaman masuk, dan beranda mahasiswa')

@section('konten')
<p class="mb-3 text-sm text-abu">Tiap bagian disimpan sendiri-sendiri. Kosongkan isian teks untuk kembali ke teks bawaan.</p>

<x-kartu>
    <h3 class="mb-3 flex items-center gap-2 text-base font-bold"><i class="bi bi-window-stack text-biru"></i> Banner landing page</h3>

    <form method="POST" action="{{ route('admin.tampilan.teks') }}">
        @csrf
        @method('PUT')
        <x-input label="Judul banner" type="text" name="hero_judul" maxlength="120" value="{{ old('hero_judul', Situs::ambil('hero_judul')) }}" />
        <x-textarea label="Deskripsi banner" name="hero_deskripsi" rows="3" maxlength="400">{{ old('hero_deskripsi', Situs::ambil('hero_deskripsi')) }}</x-textarea>
        <x-tombol class="w-full md:w-auto">Simpan banner</x-tombol>
    </form>

    @include('partials.gambar-situs', ['kunci' => 'hero_gambar'])
</x-kartu>

<x-kartu>
    <h3 class="mb-1 flex items-center gap-2 text-base font-bold"><i class="bi bi-book text-biru"></i> Panduan</h3>
    <p class="mb-3 text-sm text-abu">PDF, JPG, PNG, atau WEBP, maksimal 5 MB. Tombol Lihat Panduan muncul di halaman depan setelah file diunggah.</p>

    @if (Situs::panduan())
        <p class="mb-3 text-sm">
            <a href="{{ route('panduan') }}" target="_blank" rel="noopener" class="font-semibold text-biru">
                <i class="bi bi-file-earmark-check"></i> Lihat panduan yang sekarang
            </a>
        </p>
    @else
        <p class="mb-3 text-sm text-abu">Belum ada panduan.</p>
    @endif

    <form method="POST" action="{{ route('admin.tampilan.panduan.unggah') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <x-berkas label="{{ Situs::panduan() ? 'Ganti file panduan' : 'File panduan' }}" name="panduan"
            accept=".pdf,.jpg,.jpeg,.png,.webp" required />
        <x-tombol class="w-full md:w-auto">Unggah panduan</x-tombol>
    </form>

    @if (Situs::panduan())
        <form method="POST" action="{{ route('admin.tampilan.panduan.hapus') }}" class="mt-2"
            onsubmit="return confirm('Hapus panduan?')">
            @csrf
            @method('DELETE')
            <x-tombol gaya="merah" kecil>Hapus panduan</x-tombol>
        </form>
    @endif
</x-kartu>

<x-kartu>
    <h3 class="mb-3 flex items-center gap-2 text-base font-bold"><i class="bi bi-buildings text-biru"></i> Tentang BPS</h3>

    <form method="POST" action="{{ route('admin.tampilan.teks') }}">
        @csrf
        @method('PUT')
        <x-input label="Judul" type="text" name="tentang_judul" maxlength="100" value="{{ old('tentang_judul', Situs::ambil('tentang_judul')) }}" />
        <x-textarea label="Isi" name="tentang_isi" rows="5" maxlength="1500">{{ old('tentang_isi', Situs::ambil('tentang_isi')) }}</x-textarea>
        <x-tombol class="w-full md:w-auto">Simpan tentang BPS</x-tombol>
    </form>

    @include('partials.gambar-situs', ['kunci' => 'tentang_gambar'])
</x-kartu>

<x-kartu>
    <h3 class="mb-3 flex items-center gap-2 text-base font-bold"><i class="bi bi-telephone text-biru"></i> Kontak</h3>

    <form method="POST" action="{{ route('admin.tampilan.teks') }}">
        @csrf
        @method('PUT')
        <div class="grid gap-x-4 md:grid-cols-2">
            <x-input label="Alamat" type="text" name="alamat" maxlength="200" value="{{ old('alamat', Situs::ambil('alamat')) }}" />
            <x-input label="Telepon" type="text" name="telepon" maxlength="40" value="{{ old('telepon', Situs::ambil('telepon')) }}" />
            <x-input label="Email" type="email" name="email" maxlength="100" value="{{ old('email', Situs::ambil('email')) }}" />
            <x-input label="Website" type="text" name="website" maxlength="100" value="{{ old('website', Situs::ambil('website')) }}" />
        </div>
        <x-tombol class="w-full md:w-auto">Simpan kontak</x-tombol>
    </form>
</x-kartu>

<x-kartu>
    <h3 class="mb-3 flex items-center gap-2 text-base font-bold"><i class="bi bi-megaphone text-biru"></i> Pengumuman mahasiswa</h3>

    <form method="POST" action="{{ route('admin.tampilan.teks') }}">
        @csrf
        @method('PUT')
        <x-textarea label="Isi pengumuman (boleh kosong)" bantuan="Muncul di beranda mahasiswa. Kosongkan kalau tidak ada pengumuman."
            name="pengumuman" rows="3" maxlength="300">{{ old('pengumuman', Situs::ambil('pengumuman')) }}</x-textarea>
        <x-tombol class="w-full md:w-auto">Simpan pengumuman</x-tombol>
    </form>
</x-kartu>

<x-kartu>
    <h3 class="mb-1 flex items-center gap-2 text-base font-bold"><i class="bi bi-image text-biru"></i> Logo dan halaman masuk</h3>
    <p class="text-sm text-abu">Format JPG, PNG, atau WEBP, maksimal 2 MB per gambar. Gambar yang dihapus kembali ke tampilan bawaan.</p>

    @include('partials.gambar-situs', ['kunci' => 'logo'])
    @include('partials.gambar-situs', ['kunci' => 'login_gambar'])
</x-kartu>
@endsection