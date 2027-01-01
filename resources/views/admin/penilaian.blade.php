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
</x-kartu>

<div class="mb-3 grid grid-cols-3 gap-2.5">
    <x-statistik gaya="ubin" warna="hijau" label="Sudah dinilai" :angka="$sudah->count()" />
    <x-statistik gaya="ubin" warna="kuning" label="Belum dinilai" :angka="$daftar->count() - $sudah->count()" />
    <x-statistik gaya="ubin" warna="biru" label="Rata-rata" :angka="$rata" />
</div>

<p class="mb-2 text-xs text-abu">Berkas PDF dapat dipratinjau di browser. Berkas Word tersedia melalui tombol unduh.</p>

<x-cari teks="Cari nama, kampus, atau pembimbing" />

<x-kartu judul="Semua peserta">
    @forelse ($daftar as $item)
        @php($p = $item->pengajuan)
        @php($r = $item->ringkasan)
        <div class="border-t border-garis py-3 first:border-0 first:pt-0 last:pb-0"
            data-cari="{{ $p->user->name }} {{ $p->user->profil?->universitas }} {{ $p->pembimbing?->nama }}">
            <div class="flex items-center gap-3">
                <x-avatar :user="$p->user" ukuran="size-11" />
                <div class="min-w-0 flex-1">
                    <strong class="block truncate">{{ $p->user->name }}</strong>
                    <small class="block truncate text-abu">Pembimbing: {{ $p->pembimbing?->nama ?? '-' }}</small>
                    <small class="block text-abu">
                        Rekap logbook: {{ $r['jam'] }} jam, {{ $r['kegiatan'] }} kegiatan,
                        {{ $r['terisi'] }}/{{ $r['wajib'] }} hari,
                        {{ $r['persen'] !== null ? $r['persen'].'% ' : '' }}{{ $r['label'] }}
                    </small>
                </div>
                @if ($item->penilaian)
                    <x-status jenis="disetujui">Nilai logbook {{ $item->penilaian->nilai }}/100</x-status>
                @else
                    <x-status jenis="menunggu">Belum dinilai</x-status>
                @endif
            </div>

            @if ($item->penilaian?->catatan)
                <p class="mt-2 text-sm whitespace-pre-line wrap-anywhere text-abu">Catatan: {{ $item->penilaian->catatan }}</p>
            @endif

            <div class="mt-3 flex flex-wrap items-center gap-2 border-t border-garis pt-3">
                <a href="{{ route('admin.logbook.peserta', [$p, 'bulan' => $bulan->format('Y-m')]) }}"
                    class="inline-flex min-h-9 items-center gap-2 rounded-lg border border-garis px-3 text-sm font-semibold text-biru hover:bg-biru-muda">
                    <i class="bi bi-journal-text"></i> Logbook bulan ini
                </a>
                @if ($p->file_rubrik || $p->file_nilai_akhir)
                    <details class="relative">
                        <summary class="inline-flex min-h-9 cursor-pointer list-none items-center gap-2 rounded-lg border border-garis bg-white px-3 text-sm font-semibold text-teks hover:bg-latar">
                            <i class="bi bi-folder2-open text-biru"></i> Dokumen penilaian
                            <i class="bi bi-chevron-down text-xs"></i>
                        </summary>
                        <div class="mt-2 grid min-w-64 gap-2 rounded-xl border border-garis bg-white p-3 shadow-lg sm:absolute sm:right-0 sm:z-10">
                            @if ($p->file_rubrik)
                                <div class="flex items-center justify-between gap-3 rounded-lg bg-latar px-3 py-2">
                                    <span class="text-sm font-semibold">Rubrik kampus</span>
                                    <span class="flex items-center gap-3 text-xs font-semibold">
                                        @if (strtolower(pathinfo($p->file_rubrik, PATHINFO_EXTENSION)) === 'pdf')
                                            <a href="{{ route('nilai-akhir.pratinjau', [$p, 'rubrik']) }}" target="_blank" class="text-biru hover:underline">Pratinjau</a>
                                        @endif
                                        <a href="{{ route('nilai-akhir.unduh', [$p, 'rubrik']) }}" class="text-biru hover:underline">Unduh</a>
                                    </span>
                                </div>
                            @endif
                            @if ($p->file_nilai_akhir)
                                <div class="flex items-center justify-between gap-3 rounded-lg bg-latar px-3 py-2">
                                    <span class="text-sm font-semibold">Nilai akhir</span>
                                    <span class="flex items-center gap-3 text-xs font-semibold">
                                        @if (strtolower(pathinfo($p->file_nilai_akhir, PATHINFO_EXTENSION)) === 'pdf')
                                            <a href="{{ route('nilai-akhir.pratinjau', [$p, 'hasil']) }}" target="_blank" class="text-biru hover:underline">Pratinjau</a>
                                        @endif
                                        <a href="{{ route('nilai-akhir.unduh', [$p, 'hasil']) }}" class="text-biru hover:underline">Unduh</a>
                                    </span>
                                </div>
                            @endif
                        </div>
                    </details>
                @endif
            </div>
        </div>
    @empty
        <p class="text-sm text-abu">Tidak ada peserta magang pada bulan ini.</p>
    @endforelse
</x-kartu>

@include('partials.nilai.template')
@endsection