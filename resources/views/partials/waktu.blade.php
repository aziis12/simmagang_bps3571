@php
    $jam = $absen?->{"jam_$waktu"};
    $lokasi = $absen?->{"lokasi_$waktu"};
    $warna = match ($lokasi) {
        'valid' => 'text-green-800',
        'toleransi' => 'text-amber-800',
        'luar', 'tidak_tersedia' => 'text-red-800',
        default => 'text-abu',
    };
@endphp

@if ($jam)
    <strong>{{ substr($jam, 0, 5) }}</strong><br>
    @if ($waktu === 'pulang' && $absen->pulang_cepat)
        <span class="text-xs font-bold text-amber-800">Pulang cepat</span>
    @else
        <span class="text-xs font-bold {{ $warna }}">
            {{ ucfirst(str_replace('_', ' ', $lokasi ?? '')) }}
        </span>
    @endif
    @if ($absen->{"latitude_$waktu"})
        <a href="https://www.google.com/maps?q={{ $absen->{"latitude_$waktu"} }},{{ $absen->{"longitude_$waktu"} }}" target="_blank" class="font-semibold text-biru">
            {{ $absen->{"jarak_$waktu"} }} m
        </a>
    @endif
    <br><small class="text-abu">{{ $absen->{"alasan_$waktu"} }}</small>
@else
    -
@endif