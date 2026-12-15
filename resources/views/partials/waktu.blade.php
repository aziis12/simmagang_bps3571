@php
    $jam = $absen?->{"jam_$waktu"};
    $lokasi = $absen?->{"lokasi_$waktu"};
    $statusWaktu = $waktu === 'masuk' ? $absen?->status_masuk : $absen?->statusPulang();
    $warna = match ($lokasi) {
        'valid' => 'text-green-800',
        'toleransi' => 'text-amber-800',
        'luar', 'tidak_tersedia' => 'text-red-800',
        default => 'text-abu',
    };
@endphp

<div>
    @if ($jam)
        <strong>{{ substr($jam, 0, 5) }}</strong>
        @if ($statusWaktu)
            <x-status :jenis="$statusWaktu" />
        @endif
        <br>
        @if ($lokasi)
            <span class="text-xs font-bold {{ $warna }}">
                {{ ucfirst(str_replace('_', ' ', $lokasi)) }}
            </span>
        @endif
        @if ($absen->{"latitude_$waktu"})
            <a href="https://www.google.com/maps?q={{ $absen->{"latitude_$waktu"} }},{{ $absen->{"longitude_$waktu"} }}" target="_blank" class="text-xs font-semibold text-biru">
                {{ $absen->{"jarak_$waktu"} }} m
            </a>
        @endif
        <br><small class="text-abu">{{ $absen->{"alasan_$waktu"} }}</small>
    @elseif ($waktu === 'pulang' && $absen?->statusPulang() === 'tidak_absen')
        <x-status jenis="tidak_absen" />
    @else
        -
    @endif
</div>