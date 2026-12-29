@props(['pengajuan', 'tombol' => false])

@php($diterima = $pengajuan->status === 'diterima')

<div @class([
    'mb-4 flex items-start gap-3 rounded-2xl p-4 text-white shadow-lg md:gap-4 md:p-6',
    'bg-green-700' => $diterima,
    'bg-biru' => ! $diterima,
])>
    <span @class([
        'grid size-12 flex-none place-items-center rounded-full bg-white text-2xl md:size-16 md:text-4xl',
        'text-green-700' => $diterima,
        'text-biru' => ! $diterima,
    ])>
        <i class="bi {{ $diterima ? 'bi-trophy-fill' : 'bi-patch-check-fill' }}"></i>
    </span>

    <div class="min-w-0 flex-1">
        @if ($diterima)
            <strong class="block text-xl leading-tight font-extrabold md:text-2xl">Selamat, kamu DITERIMA magang!</strong>
            <p class="mt-1.5 text-sm md:text-base">
                Periode <strong>{{ $pengajuan->tanggal_mulai->translatedFormat('d F Y') }}</strong>
                sampai <strong>{{ $pengajuan->tanggal_selesai->translatedFormat('d F Y') }}</strong>.
            </p>

            @if ($pengajuan->file_loa)
                <a href="{{ route('mahasiswa.pengajuan.loa', $pengajuan) }}" target="_blank"
                    class="mt-3 inline-flex min-h-11 items-center gap-2 rounded-xl bg-white px-5 py-2 font-bold text-green-800">
                    <i class="bi bi-download"></i> Unduh Surat LOA
                </a>
            @endif
        @else
            <strong class="block text-xl leading-tight font-extrabold md:text-2xl">Kamu LOLOS seleksi!</strong>
            <p class="mt-1.5 text-sm md:text-base">
                Silakan unggah berkas yang diperlukan paling lambat
                <strong>{{ $pengajuan->batas_berkas?->translatedFormat('d F Y') }}</strong>.
            </p>

            @if ($tombol)
                <a href="{{ route('mahasiswa.pengajuan.index') }}"
                    class="mt-3 inline-flex min-h-11 items-center gap-2 rounded-xl bg-white px-5 py-2 font-bold text-biru-tua">
                    <i class="bi bi-upload"></i> Unggah berkas
                </a>
            @endif
        @endif
    </div>
</div>