@extends('layouts.admin')

@section('judul', 'Penilaian')
@section('subjudul', 'Nilai logbook '.$bulan->locale('id')->translatedFormat('F Y'))

@section('konten')
<x-kartu>
    <form method="GET" class="flex items-center gap-2.5">
        <input type="month" name="bulan" value="{{ $bulan->format('Y-m') }}" aria-label="Bulan" max="{{ today()->format('Y-m') }}" required
            class="min-h-11 min-w-0 flex-1 rounded-xl border border-garis bg-white px-3 py-2 text-base focus:border-biru focus:outline-3 focus:outline-biru-muda">
        <x-tombol>Tampilkan</x-tombol>
    </form>

    @if ($bulan->format('Y-m') <= today()->format('Y-m'))
        <x-tombol gaya="garis" kecil class="mt-2" :href="route('admin.laporan.rekap-nilai', ['bulan' => $bulan->format('Y-m'), 'pratinjau' => 1])">
            Pratinjau rekap nilai {{ $bulan->copy()->locale('id')->translatedFormat('F Y') }}
        </x-tombol>
    @endif
</x-kartu>

<div class="mb-3 grid grid-cols-3 gap-2.5">
    <x-statistik gaya="ubin" warna="hijau" label="Sudah dinilai" :angka="$sudah->count()" />
    <x-statistik gaya="ubin" warna="kuning" label="Belum dinilai" :angka="$daftar->count() - $sudah->count()" />
    <x-statistik gaya="ubin" warna="biru" label="Rata-rata" :angka="$rata" />
</div>

<x-cari teks="Cari nama, kampus, atau pembimbing" />

<x-kartu judul="Semua peserta">
    <x-tabel>
        <thead>
            <tr><th>Nama</th><th>Pembimbing</th><th>Keaktifan logbook</th><th>Nilai</th><th>Nilai akhir</th></tr>
        </thead>
        <tbody>
            @forelse ($daftar as $item)
                @php
                    $p = $item->pengajuan;
                    $r = $item->ringkasan;
                    $n = $item->penilaian;
                @endphp
                <tr data-cari="{{ $p->user->name }} {{ $p->user->profil?->universitas }} {{ $p->pembimbing?->nama }}">
                    <td><strong>{{ $p->user->name }}</strong><br><small class="text-abu">{{ $p->user->profil?->universitas }}</small></td>
                    <td>{{ $p->pembimbing?->nama ?? '-' }}</td>
                    <td>
                        <div>
                            <span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-bold whitespace-nowrap" style="background: {{ $r['warna'] }}; color: {{ $r['teks'] }}">
                                {{ $r['persen'] !== null ? $r['persen'].'% ' : '' }}{{ $r['label'] }}
                            </span>
                            <small class="mt-1 block text-abu">{{ $r['terisi'] }}/{{ $r['wajib'] }} hari · {{ $r['kegiatan'] }} kegiatan</small>
                        </div>
                    </td>
                    <td>
                        <div>
                            @if ($n)
                                <strong class="text-2xl leading-none text-biru-tua">{{ $n->nilai }}</strong>
                                @if ($n->catatan)
                                    <small class="mt-1 block max-w-48 whitespace-pre-line wrap-anywhere text-abu">{{ $n->catatan }}</small>
                                @endif
                            @else
                                <x-status jenis="menunggu">Belum dinilai</x-status>
                            @endif
                        </div>
                    </td>
                    <td>
                        @if ($p->file_nilai_akhir)
                            <div class="flex flex-wrap justify-end gap-2 md:justify-start">
                                @if (strtolower(pathinfo($p->file_nilai_akhir, PATHINFO_EXTENSION)) === 'pdf')
                                    <x-tombol gaya="garis" kecil :href="route('nilai-akhir.pratinjau', [$p, 'hasil'])" target="_blank">
                                        <i class="bi bi-eye"></i> Pratinjau
                                    </x-tombol>
                                @endif
                                <x-tombol kecil :href="route('nilai-akhir.unduh', [$p, 'hasil'])">
                                    <i class="bi bi-download"></i> Unduh
                                </x-tombol>
                            </div>
                        @else
                            <x-status jenis="selesai">Belum ada</x-status>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">Tidak ada peserta magang pada bulan ini.</td></tr>
            @endforelse
        </tbody>
    </x-tabel>
</x-kartu>

@include('partials.nilai.template')
@endsection