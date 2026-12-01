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

@if ($logbook->contains('status', 'menunggu'))
    <form method="POST" action="{{ route('admin.logbook.setujui') }}" id="form-massal" class="kartu kepala-baris">
        @csrf
        @method('PUT')
        <label class="centang">
            <input type="checkbox" onclick="document.querySelectorAll('.pilih').forEach(kotak => kotak.checked = this.checked)">
            Pilih semua
        </label>
        <button type="submit" class="tombol">Setujui yang Dicentang</button>
    </form>
@endif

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
                {{ $absen->status }}, masuk {{ substr($absen->jam_masuk, 0, 5) }}, pulang {{ substr($absen->jam_pulang ?? '-', 0, 5) }}
            @else
                {{ $absen->status }}
            @endif
        </p>

        @if ($item->catatan_admin)
            <div class="catatan">Catatan perbaikan: {{ $item->catatan_admin }}</div>
        @endif

        @if ($item->status !== 'disetujui')
            <div class="aksi">
                @if ($item->status === 'menunggu')
                    <label class="centang">
                        <input type="checkbox" class="pilih" name="pilih[]" value="{{ $item->id }}" form="form-massal">
                        Pilih
                    </label>
                @endif

                <form method="POST" action="{{ route('admin.logbook.setujui') }}">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="pilih[]" value="{{ $item->id }}">
                    <button type="submit" class="tombol kecil">Setujui</button>
                </form>
            </div>
        @endif

        <details>
            <summary>Minta perbaikan</summary>
            <form method="POST" action="{{ route('admin.logbook.perbaikan', $item) }}">
                @csrf
                @method('PUT')
                <label>Catatan
                    <textarea name="catatan_admin" rows="2" maxlength="500" required></textarea>
                </label>
                <button type="submit" class="tombol kuning kecil">Kirim</button>
            </form>
        </details>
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