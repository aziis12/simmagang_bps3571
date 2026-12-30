@extends('layouts.admin')

@section('judul', 'Pegawai')
@section('subjudul', 'Pemberi tugas logbook dan pembimbing magang')

@section('konten')
<x-kartu judul="Akun pembimbing">
    <p class="mb-3 text-sm text-abu">Satu akun untuk semua pembimbing. Email login: <strong>pembimbing@simmagang.test</strong>. {{ $adaAkun ? 'Isi untuk mengganti password.' : 'Akun belum dibuat, isi passwordnya.' }}</p>
    <form method="POST" action="{{ route('admin.pegawai.akun') }}">
        @csrf
        @method('PUT')
        <x-input label="Password (minimal 8 karakter)" type="password" name="password" minlength="8" autocomplete="new-password" required />
        <x-input label="Ulangi password" type="password" name="password_confirmation" minlength="8" autocomplete="new-password" required />
        <x-tombol class="w-full md:w-auto">Simpan akun</x-tombol>
    </form>
</x-kartu>
    
<x-kartu judul="Tambah pegawai">
    <form method="POST" action="{{ route('admin.pegawai.simpan') }}">
        @csrf
        <x-input label="Nama pegawai" type="text" name="nama" maxlength="100" value="{{ old('nama') }}" required />
        <x-tombol class="w-full md:w-auto">Tambah</x-tombol>
    </form>
</x-kartu>

<x-kartu :judul="'Daftar pegawai ('.$daftar->count().')'">
    @forelse ($daftar as $item)
        <div class="border-t border-garis py-3 first:border-0 first:pt-0 last:pb-0">
            <form method="POST" action="{{ route('admin.pegawai.ubah', $item) }}" class="flex flex-wrap items-center gap-2">
                @csrf
                @method('PUT')
                <input type="text" name="nama" value="{{ $item->nama }}" maxlength="100" required aria-label="Nama pegawai"
                    class="min-h-11 min-w-0 flex-1 basis-52 rounded-xl border border-garis bg-white px-3 py-2 text-base focus:border-biru focus:outline-3 focus:outline-biru-muda">
                <select name="aktif" aria-label="Status"
                    class="min-h-11 rounded-xl border border-garis bg-white px-3 py-2 text-base focus:border-biru focus:outline-3 focus:outline-biru-muda">
                    <option value="1" @selected($item->aktif)>Aktif</option>
                    <option value="0" @selected(! $item->aktif)>Nonaktif</option>
                </select>
                <x-tombol gaya="garis" kecil>Simpan</x-tombol>
            </form>

            <div class="mt-2 flex items-center justify-between gap-2">
                <small class="text-abu">Dipakai di {{ $item->logbook_count }} kegiatan</small>
                <form method="POST" action="{{ route('admin.pegawai.hapus', $item) }}" onsubmit="return confirm('Hapus pegawai ini?')">
                    @csrf
                    @method('DELETE')
                    <x-tombol gaya="merah" kecil>Hapus</x-tombol>
                </form>
            </div>
        </div>
    @empty
        <p class="text-sm text-abu">Belum ada pegawai. Mahasiswa belum bisa mengisi logbook sebelum ada nama di sini.</p>
    @endforelse
</x-kartu>
@endsection