@extends('layouts.mahasiswa')

@section('judul', 'Logbook')
@section('subjudul', today()->translatedFormat('l, d F Y'))

@section('konten')
<div class="kartu">
    <h3>Logbook Hari Ini</h3>

    @if ($hariIni?->status === 'disetujui')
        <p>Logbook hari ini sudah disetujui.</p>
    @elseif ($hariIni?->status === 'perbaikan')
        <p>Logbook hari ini perlu diperbaiki. Lihat di bagian Riwayat.</p>
    @elseif ($halangan)
        <p>{{ $halangan }}</p>
    @else
        <form method="POST" action="{{ route('mahasiswa.logbook.simpan') }}">
            @csrf
            <label>Kegiatan
                <textarea name="kegiatan" rows="5" minlength="10" maxlength="2000" required>{{ old('id') ? $hariIni?->kegiatan : old('kegiatan', $hariIni?->kegiatan) }}</textarea>
            </label>
            <button type="submit" class="tombol">{{ $hariIni ? 'Simpan Perubahan' : 'Simpan' }}</button>
        </form>
        <p class="kecil">Hanya untuk hari ini, ditutup pukul 24.00.</p>
    @endif
</div>

<div class="kartu">
    <h3>Riwayat</h3>

    @forelse ($logbook as $item)
        <div class="entri">
            <div class="kepala-baris">
                <strong>{{ $item->tanggal->translatedFormat('l, d F Y') }}</strong>
                <span class="status {{ $item->status }}">{{ ucfirst($item->status) }}</span>
            </div>
            <p class="kegiatan">{{ $item->kegiatan }}</p>

            @if ($item->status === 'perbaikan')
                <div class="catatan">Catatan admin: {{ $item->catatan_admin }}</div>

                <form method="POST" action="{{ route('mahasiswa.logbook.perbaiki', $item) }}">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="id" value="{{ $item->id }}">
                    <label>Perbaikan
                        <textarea name="kegiatan" rows="4" minlength="10" maxlength="2000" required>{{ old('id') == $item->id ? old('kegiatan') : $item->kegiatan }}</textarea>
                    </label>
                    <button type="submit" class="tombol">Kirim Perbaikan</button>
                </form>
            @endif
        </div>
    @empty
        <p>Belum ada logbook.</p>
    @endforelse
</div>
@endsection