@php
    $jam = $absen?->{"jam_$waktu"};
    $label = $absen?->labelKerja($waktu);
    $statusWaktu = $waktu === 'masuk' ? $absen?->status_masuk : $absen?->statusPulang();
@endphp

<div>
    @if ($jam)
        <strong>{{ substr($jam, 0, 5) }}</strong>
        @if ($statusWaktu)
            <x-status :jenis="$statusWaktu" />
        @endif
        <br>
        @if ($label)
            <x-status :jenis="$label" />
        @endif
        @if ($absen->{"latitude_$waktu"})
            <a href="https://www.google.com/maps?q={{ $absen->{"latitude_$waktu"} }},{{ $absen->{"longitude_$waktu"} }}" target="_blank" class="text-xs font-semibold text-biru">
                {{ $absen->{"jarak_$waktu"} }} m
            </a>
        @endif
        @if ($absen->{"alasan_$waktu"})
            <br><small class="text-abu">Alasan: {{ $absen->{"alasan_$waktu"} }}</small>
        @endif
    @elseif ($waktu === 'pulang' && $absen?->statusPulang() === 'tidak_absen')
        <x-status jenis="tidak_absen" />
    @else
        -
    @endif
</div>