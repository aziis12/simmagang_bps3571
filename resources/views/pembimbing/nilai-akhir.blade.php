@extends('layouts.pembimbing')

@section('judul', 'Nilai akhir')
@section('subjudul', 'Kelola berkas penilaian akhir mahasiswa bimbingan')

@section('konten')
<div class="mb-3 flex flex-wrap gap-2">
    <x-saring :href="route('pembimbing.nilai-akhir')" :aktif="! $arsip">Peserta berjalan</x-saring>
    <x-saring :href="route('pembimbing.nilai-akhir', ['arsip' => 1])" :aktif="$arsip">Sudah selesai magang</x-saring>
</div>

<div class="overflow-x-auto rounded-2xl border border-garis bg-white">
    <table class="w-full border-collapse text-left text-sm">
        <thead class="bg-biru text-white">
            <tr>
                <th class="px-4 py-3">Mahasiswa</th>
                <th class="px-4 py-3">Masa magang</th>
                <th class="px-4 py-3">Status nilai akhir</th>
                <th class="px-4 py-3">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($daftar as $pengajuan)
                <tr class="border-t border-garis">
                    <td class="px-4 py-3">
                        <strong>{{ $pengajuan->user->name }}</strong>
                        <small class="block text-abu">{{ $pengajuan->user->profil?->universitas }}</small>
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 text-abu">
                        {{ $pengajuan->tanggal_mulai->locale('id')->translatedFormat('d M Y') }} – {{ $pengajuan->tanggal_selesai->locale('id')->translatedFormat('d M Y') }}
                    </td>
                    <td class="px-4 py-3">
                        @if ($pengajuan->file_nilai_akhir)
                            <span class="rounded-full bg-green-100 px-2.5 py-1 text-xs font-semibold text-green-900">Sudah diunggah</span>
                        @else
                            <span class="rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-900">Belum diunggah</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex flex-wrap gap-2">
                            <x-tombol :gaya="$arsip ? 'garis' : 'utama'" kecil :href="route('pembimbing.nilai-akhir.peserta', $pengajuan)">
                                {{ $arsip ? 'Lihat arsip' : ($pengajuan->file_nilai_akhir ? 'Kelola' : 'Isi nilai akhir') }}
                            </x-tombol>
                            @if ($pengajuan->file_nilai_akhir)
                                <x-tombol gaya="garis" kecil :href="route('nilai-akhir.unduh', [$pengajuan, 'hasil'])">
                                    <i class="bi bi-download"></i> Lihat file
                                </x-tombol>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="p-6 text-center text-abu">Belum ada mahasiswa bimbingan yang memulai magang.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
