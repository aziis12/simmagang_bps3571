@php
    $jam = $absen?->{"jam_$waktu"};
    $label = $absen?->labelKerja($waktu);
    $statusWaktu = $waktu === 'masuk' ? $absen?->status_masuk : $absen?->statusPulang();
    $aturanPeta = once(fn () => \App\Models\PeriodeMagang::where('aktif', true)->first());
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
            <button type="button" data-peta
                data-judul="Presensi {{ $waktu }}, {{ $absen->{"jarak_$waktu"} }} meter dari kantor"
                data-lat="{{ $absen->{"latitude_$waktu"} }}"
                data-lng="{{ $absen->{"longitude_$waktu"} }}"
                data-kantor-lat="{{ config('magang.latitude') }}"
                data-kantor-lng="{{ config('magang.longitude') }}"
                data-radius="{{ $aturanPeta->radius_meter }}"
                class="cursor-pointer text-xs font-semibold text-biru">
                <i class="bi bi-geo-alt-fill"></i> {{ $absen->{"jarak_$waktu"} }} m · Lihat peta
            </button>
        @endif
        @if ($absen->{"alasan_$waktu"})
            <br><small class="text-abu">Alasan: {{ $absen->{"alasan_$waktu"} }}</small>
        @endif
    @elseif ($waktu === 'pulang' && $absen?->statusPulang() === 'cepat')
        <x-status jenis="cepat" />
        <br><small class="text-abu">Tidak presensi pulang</small>
    @else
        -
    @endif
</div>