@extends('layouts.mahasiswa')

@section('judul', 'Logbook')
@section('subjudul', today()->translatedFormat('l, d F Y'))

@section('konten')
@php
    $pemberi = (int) request()->query('pemberi');
    $daftarPemberi = $daftar->pluck('pegawai')->filter()->unique('id')->sortBy('nama');
    $tersaring = $daftar
        ->filter(fn ($item) => ! $pemberi
            || ($pemberi === -1 ? $item->pegawai_id === null : (int) $item->pegawai_id === $pemberi));
@endphp

@if ($halangan)
    <x-catatan>{{ $halangan }}</x-catatan>
@else
    <details class="mb-3" @if ($diubah || $errors->any()) open @endif>
        <summary class="tombol inline-flex min-h-11 cursor-pointer list-none items-center gap-2 rounded-xl border-2 border-biru bg-biru px-5 py-2 font-semibold text-white">
            <i class="bi bi-{{ $diubah ? 'pencil' : 'plus-lg' }}"></i> {{ $diubah ? 'Ubah logbook' : 'Tambah logbook' }}
        </summary>

        <x-kartu class="mt-3">
            <form method="POST"
                action="{{ $diubah ? route('mahasiswa.logbook.ubah', $diubah) : route('mahasiswa.logbook.simpan') }}"
                data-simpan="logbook-{{ auth()->id() }}-{{ today()->format('Ymd') }}-{{ $diubah?->id ?? 'baru' }}"
                @if ($errors->any()) data-eror @endif>
                @csrf
                @if ($diubah)
                    @method('PUT')
                @endif

                <div class="grid grid-cols-2 gap-x-3 md:grid-cols-3">
                    <div class="col-span-2 md:col-span-1">
                        <x-input label="Tanggal" type="date" name="tanggal" required min="{{ $tanggalAwal }}" max="{{ $tanggalAkhir }}"
                            value="{{ old('tanggal', $diubah?->tanggal->toDateString() ?? $tanggalAkhir) }}" />
                    </div>
                    <x-input label="Jam mulai" type="time" name="jam_mulai" required
                        value="{{ old('jam_mulai', $diubah ? substr((string) $diubah->jam_mulai, 0, 5) : $jamLanjut) }}" />
                    <x-input label="Jam selesai" type="time" name="jam_selesai" required
                        value="{{ old('jam_selesai', substr((string) $diubah?->jam_selesai, 0, 5)) }}" />
                </div>

                <x-select label="Pemberi tugas" name="pegawai_id" required>
                    <option value="">Pilih pegawai</option>
                    <option value="{{ \App\Models\Logbook::LAINNYA }}"
                        @selected(old('pegawai_id') === \App\Models\Logbook::LAINNYA
                            || ($diubah && $diubah->pegawai_id === null && ! old('pegawai_id')))>
                        Tidak Ada / Lainnya
                    </option>
                    @foreach ($pegawai as $orang)
                        <option value="{{ $orang->id }}" @selected((int) old('pegawai_id', $diubah?->pegawai_id) === $orang->id)>{{ $orang->nama }}</option>
                    @endforeach
                </x-select>

                <x-textarea label="Kegiatan" name="kegiatan" rows="3" minlength="5" maxlength="2000" required>{{ old('kegiatan', $diubah?->kegiatan) }}</x-textarea>

                <div class="flex flex-wrap gap-2">
                    <x-tombol>{{ $diubah ? 'Simpan perubahan' : 'Simpan logbook' }}</x-tombol>
                    @if ($diubah)
                        <x-tombol gaya="garis" :href="route('mahasiswa.logbook')">Batal</x-tombol>
                    @endif
                </div>
            </form>
        </x-kartu>
    </details>
@endif

<x-kartu :judul="'Daftar logbook ('.$tersaring->count().')'">
    <div class="mb-3 rounded-xl border border-garis bg-latar p-3">
        <p class="mb-2 text-sm font-semibold">Filter daftar logbook</p>
        <form method="GET" class="flex flex-wrap items-end gap-2">
            <label class="grid gap-1 text-xs font-medium text-abu">Bulan
                <input type="month" name="bulan" value="{{ $bulan->format('Y-m') }}" min="{{ $bulanAwal->format('Y-m') }}" max="{{ $bulanAkhir->format('Y-m') }}" aria-label="Bulan"
                    class="h-10 rounded-lg border border-garis bg-white px-3 text-sm">
            </label>
            <label class="grid gap-1 text-xs font-medium text-abu">Dari
                <input type="date" name="dari" value="{{ $dari }}" min="{{ $bulanAwal->format('Y-m-d') }}" max="{{ $tanggalAkhir }}" aria-label="Tanggal mulai"
                    class="h-10 rounded-lg border border-garis bg-white px-3 text-sm">
            </label>
            <label class="grid gap-1 text-xs font-medium text-abu">Sampai
                <input type="date" name="sampai" value="{{ $sampai }}" min="{{ $bulanAwal->format('Y-m-d') }}" max="{{ $tanggalAkhir }}" aria-label="Tanggal akhir"
                    class="h-10 rounded-lg border border-garis bg-white px-3 text-sm">
            </label>
            <label class="grid min-w-44 flex-1 gap-1 text-xs font-medium text-abu">Saring pemberi tugas
                <select name="pemberi" aria-label="Saring pemberi tugas" class="h-10 rounded-lg border border-garis bg-white px-3 text-sm">
                <option value="">Semua pemberi tugas</option>
                @if ($daftar->contains(fn ($item) => $item->pegawai_id === null))
                    <option value="-1" @selected($pemberi === -1)>Tidak Ada / Lainnya</option>
                @endif
                @foreach ($daftarPemberi as $orang)
                    <option value="{{ $orang->id }}" @selected($pemberi === $orang->id)>{{ $orang->nama }}</option>
                @endforeach
                </select>
            </label>
            <x-tombol kecil>Terapkan filter</x-tombol>
            @if ($dari || $sampai || $pemberi || request()->query('bulan'))
                <x-tombol gaya="garis" kecil :href="route('mahasiswa.logbook')">Reset filter</x-tombol>
            @endif
        </form>
    </div>

    <p class="mb-2 text-xs text-abu">Rekap bulanan {{ $bulan->locale('id')->translatedFormat('F Y') }}.</p>
    <div class="mb-3 grid grid-cols-2 gap-2 sm:grid-cols-4">
        <x-statistik gaya="ubin" warna="biru" label="Total jam" :angka="$ringkasan['jam']" />
        <x-statistik gaya="ubin" warna="hijau" label="Kegiatan" :angka="$ringkasan['kegiatan']" />
        <x-statistik gaya="ubin" warna="kuning" label="Hari terisi" :angka="$ringkasan['terisi'].'/'.$ringkasan['wajib']" />
        <x-statistik gaya="ubin" warna="biru" label="Keaktifan" :angka="$ringkasan['persen'] !== null ? $ringkasan['persen'].'% '.$ringkasan['label'] : $ringkasan['label']" />
    </div>

    <x-tabel>
        <thead>
            <tr><th>Tanggal</th><th>Waktu</th><th>Pemberi tugas</th><th>Kegiatan</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @forelse ($tersaring as $item)
                <tr>
                    <td><strong>{{ $item->tanggal->translatedFormat('D, d M Y') }}</strong></td>
                    <td>{{ $item->rentangJam() }}</td>
                    <td>{{ $item->pegawai?->nama ?? 'Tidak Ada / Lainnya' }}</td>
                    <td><div class="whitespace-pre-line wrap-anywhere">{{ $item->kegiatan }}</div></td>
                    <td>
                        @if ($halangan)
                            -
                        @else
                            <div class="flex gap-2">
                                <x-tombol gaya="garis" kecil :href="route('mahasiswa.logbook', ['ubah' => $item->id, 'bulan' => $item->tanggal->format('Y-m')])">Ubah</x-tombol>
                                <form method="POST" action="{{ route('mahasiswa.logbook.hapus', $item) }}" onsubmit="return confirm('Hapus kegiatan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <x-tombol gaya="merah" kecil>Hapus</x-tombol>
                                </form>
                            </div>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">Belum ada logbook.</td></tr>
            @endforelse
        </tbody>
    </x-tabel>
</x-kartu>
@endsection