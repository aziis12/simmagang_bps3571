@extends('layouts.admin')

@section('judul', 'Logbook')
@section('subjudul', 'Pilih mahasiswa untuk meninjau logbook-nya')

@section('konten')
<div class="mb-5 flex flex-wrap gap-2">
    @foreach (['semua' => 'Semua', 'menunggu' => 'Menunggu tinjauan', 'perbaikan' => 'Perlu perbaikan'] as $pilihan => $label)
        <x-saring :href="route('admin.logbook', ['saring' => $pilihan])" :aktif="$saring === $pilihan">
            {{ $label }} ({{ $jumlah[$pilihan] }})
        </x-saring>
    @endforeach
</div>

<x-kartu>
    <x-tabel>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Total</th>
                <th>Menunggu</th>
                <th>Perlu perbaikan</th>
                <th>Disetujui</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($daftar as $item)
                <tr>
                    <td>
                        <strong>{{ $item->pengajuan->user->name }}</strong><br>
                        <small class="text-abu">{{ $item->pengajuan->user->profil?->universitas }}</small>
                    </td>
                    <td>{{ $item->total }}</td>
                    <td>
                        @if ($item->menunggu)
                            <x-status jenis="menunggu">{{ $item->menunggu }}</x-status>
                        @else
                            0
                        @endif
                    </td>
                    <td>
                        @if ($item->perbaikan)
                            <x-status jenis="perbaikan">{{ $item->perbaikan }}</x-status>
                        @else
                            0
                        @endif
                    </td>
                    <td>{{ $item->disetujui }}</td>
                    <td>
                        <x-tombol gaya="garis" kecil :href="route('admin.logbook.peserta', $item->pengajuan)">Lihat Detail</x-tombol>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Tidak ada mahasiswa pada filter ini.</td>
                </tr>
            @endforelse
        </tbody>
    </x-tabel>
</x-kartu>
@endsection