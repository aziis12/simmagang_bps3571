@props(['jenis'])

@php
    $label = match ($jenis) {
        'tepat' => 'Tepat waktu',
        'cepat' => 'Pulang cepat',
        'tidak_absen' => 'Tidak presensi pulang',
        'belum' => 'Belum presensi',
        'wfo' => 'WFO',
        'wfa' => 'WFA',
        'tanpa_lokasi' => 'Tanpa lokasi',
        'booking' => 'Lolos seleksi',
        'cek_berkas' => 'Cek berkas',
        default => ucfirst($jenis),
    };
@endphp

<span {{ $attributes->class([
    'inline-block rounded-full px-2.5 py-0.5 text-xs font-bold whitespace-nowrap',
    match ($jenis) {
        'diterima', 'hadir', 'disetujui', 'tepat', 'normal', 'wfo' => 'bg-green-100 text-green-800',
        'revisi', 'terlambat', 'menunggu', 'cepat', 'tanpa_lokasi', 'booking', 'cek_berkas' => 'bg-amber-100 text-amber-800',
        'ditolak', 'alpa', 'perbaikan', 'tidak_absen', 'hangus' => 'bg-red-100 text-red-800',
        'selesai' => 'bg-slate-200 text-slate-700',
        default => 'bg-biru-muda text-biru-tua',
    },
]) }}>{{ $slot->isEmpty() ? $label : $slot }}</span>