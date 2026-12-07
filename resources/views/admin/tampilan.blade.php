@extends('layouts.admin')
@use('App\Models\Situs')

@section('judul', 'Tampilan Situs')
@section('subjudul', 'Atur isi landing page, halaman masuk, dan beranda mahasiswa')

@section('konten')
<x-kartu judul="Teks dan Kontak">
    <p class="mb-4 text-sm text-abu">Kosongkan isian untuk kembali ke teks bawaan.</p>

    <form method="POST" action="{{ route('admin.tampilan.teks') }}">
        @csrf
        @method('PUT')

        <x-input label="Judul Banner Landing Page" type="text" name="hero_judul" maxlength="120" value="{{ old('hero_judul', Situs::ambil('hero_judul')) }}" />
        <x-textarea label="Deskripsi Banner" name="hero_deskripsi" rows="2" maxlength="400">{{ old('hero_deskripsi', Situs::ambil('hero_deskripsi')) }}</x-textarea>

        <x-input label="Judul Bagian Tentang" type="text" name="tentang_judul" maxlength="100" value="{{ old('tentang_judul', Situs::ambil('tentang_judul')) }}" />
        <x-textarea label="Isi Bagian Tentang" name="tentang_isi" rows="4" maxlength="1500">{{ old('tentang_isi', Situs::ambil('tentang_isi')) }}</x-textarea>

        <div class="grid gap-x-4 md:grid-cols-2">
            <x-input label="Alamat" type="text" name="alamat" maxlength="200" value="{{ old('alamat', Situs::ambil('alamat')) }}" />
            <x-input label="Telepon" type="text" name="telepon" maxlength="40" value="{{ old('telepon', Situs::ambil('telepon')) }}" />
            <x-input label="Email" type="email" name="email" maxlength="100" value="{{ old('email', Situs::ambil('email')) }}" />
            <x-input label="Website" type="text" name="website" maxlength="100" value="{{ old('website', Situs::ambil('website')) }}" />
        </div>

        <x-textarea label="Pengumuman untuk Mahasiswa (boleh kosong)" bantuan="Muncul di beranda mahasiswa. Kosongkan kalau tidak ada pengumuman."
            name="pengumuman" rows="2" maxlength="300">{{ old('pengumuman', Situs::ambil('pengumuman')) }}</x-textarea>

        <x-tombol>Simpan Teks</x-tombol>
    </form>
</x-kartu>

<x-kartu judul="Gambar">
    <p class="mb-2 text-sm text-abu">Format JPG, PNG, atau WEBP, maksimal 2 MB per gambar. Gambar yang dihapus kembali ke tampilan bawaan.</p>

    @foreach (Situs::GAMBAR as $kunci => [$nama, $saran])
        @php($url = Situs::gambar($kunci))

        <div class="mt-4 flex flex-wrap items-start gap-4 border-t border-garis pt-4">
            <div class="grid h-24 w-40 flex-none place-items-center overflow-hidden rounded-xl border border-garis bg-biru-muda">
                @if ($url)
                    <img src="{{ $url }}" alt="{{ $nama }}" class="size-full object-cover">
                @else
                    <i class="bi bi-image text-3xl text-abu"></i>
                @endif
            </div>

            <div class="min-w-0 flex-1 basis-64">
                <strong>{{ $nama }}</strong>
                <p class="text-sm text-abu">{{ $saran }}</p>

                <form method="POST" action="{{ route('admin.tampilan.unggah', $kunci) }}" enctype="multipart/form-data" class="mt-2 flex flex-wrap items-center gap-2">
                    @csrf
                    @method('PUT')
                    <input type="file" name="gambar" accept="image/jpeg,image/png,image/webp" required
                        class="block max-w-full text-sm file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-biru-muda file:px-3 file:py-1.5 file:font-semibold file:text-biru">
                    <x-tombol kecil>Unggah</x-tombol>
                </form>

                @if ($url)
                    <form method="POST" action="{{ route('admin.tampilan.hapus', $kunci) }}" class="mt-2"
                        onsubmit="return confirm('Kembalikan ke bawaan?')">
                        @csrf
                        @method('DELETE')
                        <x-tombol gaya="merah" kecil>Hapus Gambar</x-tombol>
                    </form>
                @endif
            </div>
        </div>
    @endforeach
</x-kartu>
@endsection