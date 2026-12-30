@extends('layouts.admin')

@section('judul', 'Logbook')
@section('subjudul', 'Rekap '.$bulan->translatedFormat('F Y'))

@section('konten')
@php($kotak = 'min-h-11 rounded-xl border border-garis bg-white px-3 py-2 text-base')

<x-kartu>
    <form method="GET" class="grid gap-2 md:grid-cols-3 xl:grid-cols-6">
        <input type="month" name="bulan" value="{{ $bulan->format('Y-m') }}" max="{{ today()->format('Y-m') }}" aria-label="Bulan" required class="{{ $kotak }}">
        <input type="date" name="dari" value="{{ $dari }}" aria-label="Tanggal mulai" class="{{ $kotak }}">
        <input type="date" name="sampai" value="{{ $sampai }}" aria-label="Tanggal akhir" class="{{ $kotak }}">
        <input type="search" name="cari" value="{{ $cari }}" placeholder="Cari nama atau kampus" class="{{ $kotak }}">
        <select name="tingkat" aria-label="Keaktifan" class="{{ $kotak }}">
            <option value="">Semua keaktifan</option>
            @foreach (['Rajin', 'Cukup', 'Kurang', 'Belum dinilai'] as $label)
                <option value="{{ $label }}" @selected($tingkat === $label)>{{ $label }}</option>
            @endforeach
        </select>
        <x-tombol>Terapkan</x-tombol>
    </form>

    @if ($bulan->format('Y-m') <= today()->format('Y-m'))
        <x-tombol gaya="garis" kecil class="mt-2" :href="route('admin.laporan.rekap-logbook', ['bulan' => $bulan->format('Y-m'), 'pratinjau' => 1])">
            Pratinjau rekap logbook
        </x-tombol>
    @endif
</x-kartu>

<x-kartu>
    <x-tabel>
        <thead>
            <tr><th>Nama</th><th>Jam</th><th>Hari terisi</th><th>Kegiatan</th><th>Keaktifan</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @forelse ($daftar as $item)
                @php($r = $item->ringkasan)
                <tr>
                    <td><strong>{{ $item->pengajuan->user->name }}</strong><br><small class="text-abu">{{ $item->pengajuan->user->profil?->universitas }}</small></td>
                    <td>{{ $r['jam'] }}</td>
                    <td>{{ $r['terisi'] }}/{{ $r['wajib'] }}</td>
                    <td>{{ $r['kegiatan'] }}</td>
                    <td>
                        <span class="rounded-lg px-2 py-0.5 text-xs font-semibold" style="background: {{ $r['warna'] }}; color: {{ $r['teks'] }}">
                            {{ $r['persen'] !== null ? $r['persen'].'% ' : '' }}{{ $r['label'] }}
                        </span>
                    </td>
                    <td><x-tombol gaya="garis" kecil :href="route('admin.logbook.peserta', [$item->pengajuan, 'bulan' => $bulan->format('Y-m'), 'dari' => $dari, 'sampai' => $sampai])">Detail</x-tombol></td>
                </tr>
            @empty
                <tr><td colspan="6">Tidak ada peserta pada filter ini.</td></tr>
            @endforelse
        </tbody>
    </x-tabel>
</x-kartu>
@endsection