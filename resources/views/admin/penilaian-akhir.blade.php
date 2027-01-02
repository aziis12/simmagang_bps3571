@extends('layouts.admin')

@section('judul', 'Arsip penilaian akhir')
@section('subjudul', 'Dokumen penilaian akhir mahasiswa berdasarkan periode magang')

@section('konten')
<div class="mb-3 flex flex-wrap gap-2">
    <x-saring :href="route('admin.penilaian-akhir', ['periode' => $periodeId])" :aktif="! $arsip">Belum selesai magang</x-saring>
    <x-saring :href="route('admin.penilaian-akhir', ['arsip' => 1, 'periode' => $periodeId])" :aktif="$arsip">Sudah selesai magang</x-saring>
</div>

<form method="GET" action="{{ route('admin.penilaian-akhir') }}" class="mb-4 flex flex-wrap items-end gap-2 rounded-2xl border border-garis bg-white p-3">
    @if ($arsip)
        <input type="hidden" name="arsip" value="1">
    @endif
    <x-select label="Periode Magang" name="periode" class="w-72">
        <option value="semua" @selected($periodeId === 'semua')>Semua periode</option>
        @foreach ($periodePilihan as $opsi)
            <option value="{{ $opsi->id }}" @selected((string) $opsi->id === (string) $periodeId)>{{ $opsi->nama }}</option>
        @endforeach
    </x-select>
    <x-tombol gaya="garis">Tampilkan</x-tombol>
</form>

<div class="mb-4 grid grid-cols-3 gap-2.5">
    <x-statistik gaya="ubin" warna="biru" label="Mahasiswa" :angka="$daftar->count()" />
    <x-statistik gaya="ubin" warna="hijau" label="Nilai akhir tersedia" :angka="$jumlahTersedia" />
    <x-statistik gaya="ubin" warna="kuning" label="Belum diunggah" :angka="$jumlahBelum" />
</div>

<x-cari teks="Cari nama, kampus, atau pembimbing" />

<x-kartu judul="Arsip dokumen nilai akhir">
    <x-tabel>
        <thead>
            <tr>
                <th>Mahasiswa</th>
                <th>Periode dan masa magang</th>
                <th>Pembimbing</th>
                <th>Status</th>
                <th>Berkas</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($daftar as $pengajuan)
                @php($adaNilaiAkhir = (bool) $pengajuan->file_nilai_akhir)
                <tr data-cari="{{ $pengajuan->user->name }} {{ $pengajuan->user->profil?->universitas }} {{ $pengajuan->pembimbing?->nama }} {{ $pengajuan->periode?->nama }}">
                    <td data-label="Mahasiswa">
                        <a href="{{ route('admin.logbook.peserta', [$pengajuan, 'bulan' => $pengajuan->tanggal_selesai->format('Y-m')]) }}" class="font-semibold text-biru hover:underline">{{ $pengajuan->user->name }}</a>
                        <small class="block text-abu">{{ $pengajuan->user->profil?->universitas }}</small>
                    </td>
                    <td data-label="Periode dan masa magang">
                        <strong class="block">{{ $pengajuan->periode?->nama ?? 'Tanpa periode' }}</strong>
                        <small class="text-abu">{{ $pengajuan->tanggal_mulai->translatedFormat('d M Y') }} – {{ $pengajuan->tanggal_selesai->translatedFormat('d M Y') }}</small>
                    </td>
                    <td data-label="Pembimbing">{{ $pengajuan->pembimbing?->nama ?? 'Belum ditentukan' }}</td>
                    <td data-label="Status">
                        @if ($adaNilaiAkhir)
                            <x-status jenis="disetujui">Tersedia</x-status>
                        @else
                            <x-status jenis="menunggu">Belum diunggah</x-status>
                        @endif
                    </td>
                    <td data-label="Berkas">
                        @if ($adaNilaiAkhir)
                            <div class="flex flex-wrap gap-2">
                                @if (strtolower(pathinfo($pengajuan->file_nilai_akhir, PATHINFO_EXTENSION)) === 'pdf')
                                    <x-tombol gaya="garis" kecil :href="route('nilai-akhir.pratinjau', [$pengajuan, 'hasil'])" target="_blank">
                                        <i class="bi bi-eye"></i> Pratinjau
                                    </x-tombol>
                                @endif
                                <x-tombol kecil :href="route('nilai-akhir.unduh', [$pengajuan, 'hasil'])">
                                    <i class="bi bi-download"></i> Unduh
                                </x-tombol>
                            </div>
                        @else
                            <span class="text-xs text-abu">Belum ada berkas</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-abu">Belum ada mahasiswa diterima pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </x-tabel>
</x-kartu>
@endsection
