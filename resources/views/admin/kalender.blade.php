@extends('layouts.admin')

@section('judul', 'Kalender')
@section('subjudul', 'Jadwal WFA dan hari libur')

@section('konten')
@php
    $nasional = \App\Support\LiburNasional::semua();
    $keteranganLibur = [];

    foreach ($nasional as $kunci => $nama) {
        if (str_starts_with($kunci, $bulan->format('Y-m'))) {
            $keteranganLibur[$kunci] = $nama;
        }
    }

    foreach ($libur as $kunci => $item) {
        $keteranganLibur[$kunci] = $item->keterangan ?: 'Libur kantor';
    }

    ksort($keteranganLibur);
@endphp

<form method="POST" action="{{ route('admin.kalender.simpan') }}"
    class="mx-auto grid max-w-6xl items-start gap-x-4 lg:grid-cols-[minmax(0,1fr)_17rem]">
    @csrf

    {{-- Kalender --}}
    <x-kartu>
        <div class="mb-3 flex items-center justify-center gap-6">
            <a href="{{ route('admin.kalender', ['bulan' => $bulan->copy()->subMonth()->format('Y-m')]) }}" aria-label="Bulan sebelumnya" class="px-3 py-1 text-biru"><i class="bi bi-chevron-left"></i></a>
            <strong class="w-40 text-center text-lg">{{ $bulan->locale('id')->translatedFormat('F Y') }}</strong>
            <a href="{{ route('admin.kalender', ['bulan' => $bulan->copy()->addMonth()->format('Y-m')]) }}" aria-label="Bulan berikutnya" class="px-3 py-1 text-biru"><i class="bi bi-chevron-right"></i></a>
        </div>

        <div class="grid grid-cols-7 gap-1 md:gap-1.5">
            @foreach (['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $hari)
                <span class="text-center text-xs font-bold text-abu">{{ $hari }}</span>
            @endforeach

            @for ($i = 1; $i < $bulan->dayOfWeekIso; $i++)
                <span></span>
            @endfor

            @for ($nomor = 1; $nomor <= $bulan->daysInMonth; $nomor++)
                @php
                    $tanggal = $bulan->copy()->day($nomor);
                    $kunci = $tanggal->toDateString();
                    $namaLibur = $keteranganLibur[$kunci] ?? null;
                    $hijau = ! $namaLibur && $wfa->has($kunci);
                    $mati = $tanggal->isWeekend() || isset($nasional[$kunci]);
                @endphp

                {{-- Tinggi kotak di laptop mengikuti tinggi layar: minimal 3rem, maksimal 5.5rem --}}
                <label title="{{ $namaLibur }}" @class([
                    'relative flex h-12 min-w-0 cursor-pointer flex-col items-center justify-center overflow-hidden rounded-lg border p-0.5 text-center has-checked:ring-2 has-checked:ring-biru md:h-16 lg:h-[clamp(3rem,calc((100dvh_-_19rem)/6),5.5rem)]',
                    'border-red-200 bg-red-100 text-red-700' => $namaLibur,
                    'border-green-200 bg-green-100 text-green-800' => $hijau,
                    'border-garis bg-latar text-red-400' => ! $namaLibur && $tanggal->isWeekend(),
                    'border-garis bg-white' => ! $namaLibur && ! $hijau && ! $tanggal->isWeekend(),
                    '!border-2 !border-biru' => $tanggal->isToday(),
                ])>
                    <input type="checkbox" name="tanggal[]" value="{{ $kunci }}" class="sr-only" @disabled($mati)>
                    <strong class="leading-tight">{{ $nomor }}</strong>

                    @if ($namaLibur)
                        <span class="line-clamp-2 text-[11px] leading-tight max-md:hidden">{{ $namaLibur }}</span>
                    @elseif ($hijau)
                        <span class="text-[11px] leading-tight">WFA</span>
                    @endif
                </label>
            @endfor
        </div>
    </x-kartu>

    {{-- Panel aksi dan daftar libur --}}
    <x-kartu>
        <p class="mb-3 text-sm text-abu">Klik tanggal di kalender, lalu pilih aksinya.</p>

        <x-input label="Keterangan libur (boleh kosong)" type="text" name="keterangan_libur" maxlength="255"
            onkeydown="if (event.key === 'Enter') event.preventDefault()" />

        <div class="grid grid-cols-3 gap-2">
            <x-tombol kecil name="aksi" value="wfa" class="!border-green-600 !bg-green-600">WFA</x-tombol>
            <x-tombol kecil name="aksi" value="libur" gaya="merah">Libur</x-tombol>
            <x-tombol kecil name="aksi" value="hapus" gaya="garis">Hapus</x-tombol>
        </div>

        @if ($keteranganLibur)
            <div class="mt-4 border-t border-garis pt-3 lg:max-h-48 lg:overflow-y-auto">
                <strong class="text-sm">Libur bulan ini</strong>
                @foreach ($keteranganLibur as $kunci => $nama)
                    <p class="mt-2 text-sm">
                        <strong class="text-red-700">{{ \Carbon\Carbon::parse($kunci)->locale('id')->translatedFormat('d F') }}</strong>
                        <span class="text-abu">{{ $nama }}</span>
                    </p>
                @endforeach
            </div>
        @endif
    </x-kartu>
</form>
@endsection