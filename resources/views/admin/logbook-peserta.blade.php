@extends('layouts.admin')

@section('judul', $pengajuan->user->name)
@section('subjudul', 'Logbook kegiatan '.$bulan->locale('id')->translatedFormat('F Y'))

@section('konten')
@php($kotak = 'h-10 rounded-lg border border-garis bg-white px-3 text-sm')

<x-kartu>
    <p class="mb-3 text-sm text-abu">
        {{ $ringkasan['jam'] }} jam dari {{ $ringkasan['kegiatan'] }} kegiatan, {{ $ringkasan['terisi'] }} dari {{ $ringkasan['wajib'] }} hari kerja terisi.
    </p>

    <div class="rounded-xl border border-garis bg-latar p-3">
        <p class="mb-2 text-sm font-semibold">Filter daftar logbook</p>
        <form method="GET" class="flex flex-wrap items-end gap-2">
            <label class="grid gap-1 text-xs font-medium text-abu">Bulan
                <input type="month" name="bulan" value="{{ $bulan->format('Y-m') }}" min="{{ $bulanAwal->format('Y-m') }}" max="{{ $bulanAkhir->format('Y-m') }}" aria-label="Bulan" required class="{{ $kotak }}">
            </label>
            <label class="grid gap-1 text-xs font-medium text-abu">Dari
                <input type="date" name="dari" value="{{ request()->query('dari') }}" min="{{ $bulanAwal->format('Y-m-d') }}" max="{{ $bulanAkhir->copy()->endOfMonth()->min(today())->format('Y-m-d') }}" aria-label="Tanggal mulai" class="{{ $kotak }}">
            </label>
            <label class="grid gap-1 text-xs font-medium text-abu">Sampai
                <input type="date" name="sampai" value="{{ request()->query('sampai') }}" min="{{ $bulanAwal->format('Y-m-d') }}" max="{{ $bulanAkhir->copy()->endOfMonth()->min(today())->format('Y-m-d') }}" aria-label="Tanggal akhir" class="{{ $kotak }}">
            </label>
            <label class="grid min-w-48 flex-1 gap-1 text-xs font-medium text-abu">Saring pemberi tugas
                <select name="pegawai" aria-label="Saring pemberi tugas" class="{{ $kotak }}">
                <option value="">Semua pemberi tugas</option>
                @foreach ($daftarPegawai as $orang)
                    <option value="{{ $orang->id }}" @selected($pegawai === $orang->id)>{{ $orang->nama }}</option>
                @endforeach
                @if ($logbook->contains(fn ($item) => $item->pegawai_id === null))
                    <option value="-1" @selected($pegawai === -1)>Tidak Ada / Lainnya</option>
                @endif
                </select>
            </label>
            <x-tombol kecil>Terapkan filter</x-tombol>
        </form>
    </div>

    <div class="mt-3 flex flex-wrap gap-2">
        <x-tombol gaya="garis" kecil :href="route('admin.logbook', ['bulan' => $bulan->format('Y-m'), 'dari' => request()->query('dari'), 'sampai' => request()->query('sampai')])">Kembali</x-tombol>
        <x-tombol kecil :href="route('admin.laporan.logbook', ['pengajuan' => $pengajuan->id, 'bulan' => $bulan->format('Y-m'), 'pratinjau' => 1])">Pratinjau PDF</x-tombol>
    </div>
</x-kartu>

<x-kartu judul="Daftar kegiatan">
    <x-tabel>
        <thead>
            <tr><th>Tanggal</th><th>Jam dan kegiatan</th></tr>
        </thead>
        <tbody>
            @forelse ($harian as $isi)
                <tr>
                    <td class="whitespace-nowrap"><strong>{{ $isi->first()->tanggal->translatedFormat('D, d M Y') }}</strong></td>
                    <td>
                        <div class="w-full divide-y divide-garis text-left">
                            @foreach ($isi as $item)
                                <div class="flex flex-col gap-1 py-2 first:pt-0 last:pb-0 md:flex-row md:gap-4">
                                    <div class="flex-none md:w-40">
                                        <strong class="block">{{ $item->rentangJam() }}</strong>
                                        <small class="text-abu">{{ $item->pegawai?->nama ?? 'Tidak Ada / Lainnya' }}</small>
                                    </div>
                                    <p class="min-w-0 flex-1 whitespace-pre-line wrap-anywhere">{{ $item->kegiatan }}</p>
                                </div>
                            @endforeach
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="2">Tidak ada logbook pada filter ini.</td></tr>
            @endforelse
        </tbody>
    </x-tabel>
</x-kartu>
@endsection