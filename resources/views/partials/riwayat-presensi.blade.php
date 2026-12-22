@foreach ($daftar as $baris)
    @php($absen = $baris['absen'])
    <div class="flex items-center gap-3 border-t border-garis py-2.5 first:border-0">
        <div class="w-10 flex-none text-center leading-tight">
            <strong class="block text-lg">{{ $baris['tanggal']->format('d') }}</strong>
            <small class="text-xs text-abu">{{ $baris['tanggal']->translatedFormat('D') }}</small>
        </div>

        <div class="min-w-0 flex-1 text-sm">
            @if ($absen?->jam_masuk)
                <span @class(['font-semibold', 'text-amber-700' => $baris['masuk'] === 'terlambat'])>{{ substr($absen->jam_masuk, 0, 5) }}</span>
                <span class="text-abu">sampai</span>
                @if ($absen->jam_pulang)
                    <span @class(['font-semibold', 'text-amber-700' => $baris['pulang'] === 'cepat'])>{{ substr($absen->jam_pulang, 0, 5) }}</span>
                @elseif ($baris['pulang'] === 'tidak_absen')
                    <span class="font-semibold text-red-700">tanpa pulang</span>
                @else
                    <span class="text-abu">belum pulang</span>
                @endif
            @else
                <span class="text-abu">Tanpa jam presensi</span>
            @endif

            @if ($absen?->jam_masuk)
                @foreach (['masuk' => 'Masuk', 'pulang' => 'Pulang'] as $waktu => $nama)
                    @if ($absen->labelKerja($waktu))
                        <div class="mt-1 text-xs text-abu">
                            {{ $nama }} <x-status :jenis="$absen->labelKerja($waktu)" />
                            {{ $absen->{"alasan_$waktu"} }}
                        </div>
                    @endif
                @endforeach
            @endif

            @if ($absen?->tinjauan === 'ditolak')
                <small class="block text-xs text-abu">Ditolak admin</small>
            @endif
        </div>

        <x-status :jenis="$baris['status']" />
    </div>
@endforeach