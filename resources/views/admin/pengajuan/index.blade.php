@extends('layouts.admin')

@section('judul', 'Pengajuan')
@section('subjudul', 'Daftar pengajuan magang')

@section('konten')
<div class="mb-5 flex flex-wrap gap-2">
    <x-saring :href="route('admin.pengajuan.index')" :aktif="! $status">Semua</x-saring>

    @foreach (['diajukan' => 'Diajukan', 'diproses' => 'Diproses', 'diterima' => 'Berjalan', 'selesai' => 'Selesai', 'ditolak' => 'Ditolak'] as $pilihan => $label)
        <x-saring :href="route('admin.pengajuan.index', ['status' => $pilihan])" :aktif="$status === $pilihan">
            {{ $label }}
        </x-saring>
    @endforeach
</div>

<x-kartu>
    <x-tabel>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Universitas</th>
                <th>Periode</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($daftar as $item)
                <tr>
                    <td><a href="{{ route('admin.pengajuan.show', $item) }}" class="font-semibold text-biru">{{ $item->user->name }}</a></td>
                    <td>{{ $item->user->profil?->universitas }}</td>
                    <td>{{ $item->tanggal_mulai->format('d/m/Y') }} - {{ $item->tanggal_selesai->format('d/m/Y') }}</td>
                    <td><x-status :jenis="$item->labelStatus()" /></td>
                    <td><x-tombol kecil :href="route('admin.pengajuan.show', $item)">Periksa</x-tombol></td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Tidak ada pengajuan.</td>
                </tr>
            @endforelse
        </tbody>
    </x-tabel>
</x-kartu>
@endsection