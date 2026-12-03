@props(['jenis'])

<span {{ $attributes->class([
    'inline-block rounded-full px-3 py-0.5 text-xs font-bold',
    match ($jenis) {
        'diterima', 'hadir', 'disetujui' => 'bg-green-100 text-green-800',
        'revisi', 'terlambat', 'menunggu' => 'bg-amber-100 text-amber-800',
        'ditolak', 'alpa', 'perbaikan' => 'bg-red-100 text-red-800',
        default => 'bg-biru-muda text-biru-tua',
    },
]) }}>{{ $slot->isEmpty() ? ucfirst($jenis) : $slot }}</span>