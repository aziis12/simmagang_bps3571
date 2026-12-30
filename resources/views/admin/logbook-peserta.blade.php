@extends('layouts.admin')

@section('judul', $pengajuan->user->name)
@section('subjudul', 'Logbook kegiatan '.$bulan->locale('id')->translatedFormat('F Y'))

@section('konten')
@php($profil = $pengajuan->user->profil)

<x-kartu>
    <div class="flex items-start justify-between gap-3">
        <div class="min-w-0 text-sm text-abu">
            <x-status :jenis="$pengajuan->labelStatus()" class="mb-1.5" />
            <p>{{ $profil?->universitas }}, {{ $profil?->jurusan }}</p>
            <p>NIM {{ $profil?->nim }}</p>
            <p>{{ $pengajuan->tanggal_mulai->translatedFormat('d M Y') }} sampai {{ $pengajuan->tanggal_selesai->translatedFormat('d M Y') }}</p>
        </div>

        <x-tombol gaya="garis" kecil :href="route('admin.logbook', ['bulan' => $bulan->format('Y-m')])"><i class="bi bi-arrow-left"></i> Kembali</x-tombol>
    </div>

    <p class="mt-3 text-sm text-abu">
        {{ $ringkasan['jam'] }} jam dari {{ $ringkasan['kegiatan'] }} kegiatan, {{ $ringkasan['terisi'] }} dari {{ $ringkasan['wajib'] }} hari kerja terisi.
        <span class="ml-1 inline-block rounded-lg px-2 py-0.5 text-xs font-semibold" style="background: {{ $ringkasan['warna'] }}; color: {{ $ringkasan['teks'] }}">
            {{ $ringkasan['persen'] !== null ? $ringkasan['persen'].'% ' : '' }}{{ $ringkasan['label'] }}
        </span>
    </p>

    <form method="GET" class="mt-3 flex items-center gap-2.5">
        <input type="month" name="bulan" value="{{ $bulan->format('Y-m') }}" aria-label="Bulan"
            min="{{ $bulanAwal->format('Y-m') }}" max="{{ $bulanAkhir->format('Y-m') }}" required
            class="min-h-11 min-w-0 flex-1 rounded-xl border border-garis bg-white px-3 py-2 text-base focus:border-biru focus:outline-3 focus:outline-biru-muda">
        <x-tombol gaya="garis">Tampilkan</x-tombol>
    </form>

    <x-tombol class="mt-3 w-full md:w-auto"
        :href="route('admin.laporan.logbook', ['pengajuan' => $pengajuan->id, 'bulan' => $bulan->format('Y-m'), 'pratinjau' => 1])">
        <i class="bi bi-eye"></i> Pratinjau PDF Logbook
    </x-tombol>
</x-kartu>

<x-kartu judul="Daftar kegiatan">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[640px] border-collapse text-sm">
            <thead>
                <tr class="bg-biru-muda text-left text-biru-tua">
                    <th class="p-3">Tanggal</th>
                    <th class="p-3">Waktu</th>
                    <th class="p-3">Pemberi tugas</th>
                    <th class="p-3">Kegiatan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kelompok as $minggu)
                    @foreach ($minggu->hari as $isi)
                        @foreach ($isi as $item)
                            <tr class="border-b border-garis align-top">
                                <td class="p-3 whitespace-nowrap">{{ $item->tanggal->translatedFormat('D, d M Y') }}</td>
                                <td class="p-3 whitespace-nowrap">{{ $item->rentangJam() }}</td>
                                <td class="p-3">{{ $item->pegawai?->nama ?? '-' }}</td>
                                <td class="p-3 whitespace-pre-line wrap-anywhere">{{ $item->kegiatan }}</td>
                            </tr>
                        @endforeach
                    @endforeach
                @empty
                    <tr><td colspan="4" class="p-4 text-center text-abu">Tidak ada logbook pada bulan ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-kartu>
@endsection