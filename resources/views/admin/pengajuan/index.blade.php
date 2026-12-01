@extends('layouts.admin')

@section('judul', 'Pengajuan')
@section('subjudul', 'Daftar pengajuan magang')

@section('konten')
<div class="saring">
    <a href="{{ route('admin.pengajuan.index') }}" class="{{ $status ? '' : 'aktif' }}">Semua</a>

    @foreach (['diajukan', 'diproses', 'revisi', 'diterima', 'ditolak'] as $pilihan)
        <a href="{{ route('admin.pengajuan.index', ['status' => $pilihan]) }}" class="{{ $status === $pilihan ? 'aktif' : '' }}">
            {{ ucfirst($pilihan) }}
        </a>
    @endforeach
</div>

<div class="kartu">
    <div class="tabel">
        <table>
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
                        <td><a href="{{ route('admin.pengajuan.show', $item) }}">{{ $item->user->name }}</a></td>
                        <td>{{ $item->user->profil?->universitas }}</td>
                        <td>{{ $item->tanggal_mulai->format('d/m/Y') }} - {{ $item->tanggal_selesai->format('d/m/Y') }}</td>
                        <td><span class="status {{ $item->labelStatus() }}">{{ ucfirst($item->labelStatus()) }}</span></td>
                        <td><a href="{{ route('admin.pengajuan.show', $item) }}" class="tombol kecil">Periksa</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">Tidak ada pengajuan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection