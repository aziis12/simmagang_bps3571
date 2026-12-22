@extends('layouts.admin')

@section('judul', 'Arsip')
@section('subjudul', 'Unduh berkas pengajuan mahasiswa')

@section('konten')
<form method="GET" action="{{ route('admin.arsip.index') }}" class="mb-4 flex gap-2">
    <input type="search"
        name="cari"
        value="{{ $cari }}"
        placeholder="Cari nama mahasiswa"
        class="min-w-0 flex-1 rounded-lg border border-garis bg-white px-3 py-2">
    <x-tombol type="submit" kecil>Cari</x-tombol>
</form>

<form method="POST" action="{{ route('admin.arsip.banyak') }}" id="form-arsip">
    @csrf

    <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
        <label class="flex items-center gap-2 text-sm font-semibold">
            <input type="checkbox" id="pilih-semua" class="size-4 rounded border-garis">
            Pilih semua
        </label>

        <x-tombol type="submit" kecil>
            <i class="bi bi-download"></i> Unduh yang dipilih
        </x-tombol>
    </div>

    <x-kartu>
        @forelse ($daftar as $pengajuan)
            @php
                $adaBerkas = $pengajuan->file_surat
                    || $pengajuan->file_cv
                    || $pengajuan->file_proposal
                    || $pengajuan->file_loa;
            @endphp

            <div class="flex items-start gap-3 border-t border-garis py-3 first:border-0 first:pt-0 last:pb-0">
                <input type="checkbox"
                    name="pengajuan[]"
                    value="{{ $pengajuan->id }}"
                    class="pilih-mahasiswa mt-1 size-4 rounded border-garis">

                <x-avatar :user="$pengajuan->user" ukuran="size-11" />

                <span class="min-w-0 flex-1">
                    <strong class="block truncate">{{ $pengajuan->user->name }}</strong>
                    <small class="block truncate text-abu">{{ $pengajuan->user->profil?->universitas }}</small>
                    <small class="block text-abu">
                        {{ $pengajuan->tanggal_mulai->format('d/m/Y') }} sampai {{ $pengajuan->tanggal_selesai->format('d/m/Y') }}
                    </small>
                </span>

                @if ($adaBerkas)
                    <x-tombol gaya="garis"
                        kecil
                        :href="route('admin.arsip.satu', $pengajuan)">
                        <i class="bi bi-download"></i> Unduh
                    </x-tombol>
                @endif
            </div>
        @empty
            <p class="text-sm text-abu">Tidak ada data pengajuan.</p>
        @endforelse
    </x-kartu>
</form>

<script>
    const pilihSemua = document.getElementById('pilih-semua');
    const pilihan = [...document.querySelectorAll('.pilih-mahasiswa')];

    if (pilihSemua) {
        pilihSemua.addEventListener('change', () => {
            pilihan.forEach((item) => item.checked = pilihSemua.checked);
        });
    }
</script>
@endsection
