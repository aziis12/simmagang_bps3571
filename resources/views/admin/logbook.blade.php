@extends('layouts.admin')

@section('judul', 'Logbook')
@section('subjudul', 'Verifikasi kegiatan peserta magang')

@section('konten')
<div class="saring">
    @foreach (['menunggu', 'perbaikan', 'disetujui', 'semua'] as $pilihan)
        <a href="{{ route('admin.logbook', ['status' => $pilihan]) }}" class="{{ $status === $pilihan ? 'aktif' : '' }}">
            {{ ucfirst($pilihan) }}
        </a>
    @endforeach
</div>

@forelse ($logbook as $item)
    @php($absen = $item->pengajuan->absensi->first(fn ($data) => $data->tanggal->isSameDay($item->tanggal)))
    <div class="kartu">
        <div class="kepala-baris">
            <div>
                <h3>{{ $item->pengajuan->user->name }}</h3>
                <p>{{ $item->tanggal->translatedFormat('l, d F Y') }}</p>
            </div>
            <span class="status {{ $item->status }}">{{ ucfirst($item->status) }}</span>
        </div>

        <p class="kegiatan">{{ $item->kegiatan }}</p>

        <p class="kecil">
            Absen hari itu:
            @if (! $absen)
                tidak ada
            @elseif ($absen->jam_masuk)
                {{ $absen->status }}, masuk {{ substr($absen->jam_masuk, 0, 5) }}, pulang {{ substr($absen->jam_pulang ?? '-', 0, 5) }}{{ $absen->pulang_cepat ? ' (pulang cepat)' : '' }}
            @else
                {{ $absen->status }}
            @endif
        </p>

        @if ($item->catatan_admin)
            <div class="catatan">Catatan perbaikan: {{ $item->catatan_admin }}</div>
        @endif

        <input type="checkbox" id="perbaiki-{{ $item->id }}" class="buka" hidden>

        <div class="aksi">
            @if ($item->status !== 'disetujui')
                <form method="POST" action="{{ route('admin.logbook.setujui', $item) }}">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="tombol kecil"><i class="bi bi-check-lg"></i> Setujui</button>
                </form>
            @endif

            <label for="perbaiki-{{ $item->id }}" class="tombol kuning kecil">
                <i class="bi bi-pencil"></i> Minta Perbaikan
            </label>
        </div>

        <form method="POST" action="{{ route('admin.logbook.perbaikan', $item) }}" class="form-perbaiki">
            @csrf
            @method('PUT')
            <label>Catatan untuk mahasiswa
                <textarea name="catatan_admin" rows="2" maxlength="500" required></textarea>
            </label>
            <button type="submit" class="tombol kuning kecil">Kirim</button>
        </form>
    </div>
@empty
    <div class="kartu">
        <p>Tidak ada logbook.</p>
    </div>
@endforelse

@if ($logbook->hasPages())
    <div class="aksi">
        @if ($logbook->previousPageUrl())
            <a href="{{ $logbook->previousPageUrl() }}" class="tombol garis">Sebelumnya</a>
        @endif
        @if ($logbook->nextPageUrl())
            <a href="{{ $logbook->nextPageUrl() }}" class="tombol garis">Berikutnya</a>
        @endif
    </div>
@endif
@endsection