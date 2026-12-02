@if ($absen?->{"jam_$waktu"})
    <strong>{{ substr($absen->{"jam_$waktu"}, 0, 5) }}</strong><br>
    @if ($waktu === 'pulang' && $absen->pulang_cepat)
        <span class="lokasi toleransi">Pulang cepat</span>
    @else
        <span class="lokasi {{ $absen->{"lokasi_$waktu"} }}">
            {{ ucfirst(str_replace('_', ' ', $absen->{"lokasi_$waktu"})) }}
        </span>
    @endif
    @if ($absen->{"latitude_$waktu"})
        <a href="https://www.google.com/maps?q={{ $absen->{"latitude_$waktu"} }},{{ $absen->{"longitude_$waktu"} }}" target="_blank">
            {{ $absen->{"jarak_$waktu"} }} m
        </a>
    @endif
    <br><small>{{ $absen->{"alasan_$waktu"} }}</small>
@else
    -
@endif