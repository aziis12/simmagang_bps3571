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

<x-kartu class="w-full">
    <div class="mb-4 flex items-center justify-center gap-6">
        <a href="{{ route('admin.kalender', ['bulan' => $bulan->copy()->subMonth()->format('Y-m')]) }}" class="px-3 py-1 text-biru"><i class="bi bi-chevron-left"></i></a>
        <strong class="w-40 text-center text-lg">{{ $bulan->locale('id')->translatedFormat('F Y') }}</strong>
        <a href="{{ route('admin.kalender', ['bulan' => $bulan->copy()->addMonth()->format('Y-m')]) }}" class="px-3 py-1 text-biru"><i class="bi bi-chevron-right"></i></a>
    </div>

    <form method="POST" action="{{ route('admin.kalender.simpan') }}">
        @csrf

        <div class="grid w-full grid-cols-7 gap-1 md:gap-2">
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

                <label @class([
                    'relative flex min-h-14 min-w-0 cursor-pointer flex-col items-center justify-center rounded-lg border p-1 text-center has-checked:ring-2 has-checked:ring-biru md:min-h-24',
                    'border-red-200 bg-red-100 text-red-700' => $namaLibur,
                    'border-green-200 bg-green-100 text-green-800' => $hijau,
                    'border-garis bg-latar text-red-400' => ! $namaLibur && $tanggal->isWeekend(),
                    'border-garis bg-white' => ! $namaLibur && ! $hijau && ! $tanggal->isWeekend(),
                    '!border-2 !border-biru' => $tanggal->isToday(),
                ])>
                    <input type="checkbox" name="tanggal[]" value="{{ $kunci }}" class="sr-only" @disabled($mati)>
                    <strong>{{ $nomor }}</strong>

                    @if ($namaLibur)
                        <span class="hidden text-xs leading-tight md:block">{{ $namaLibur }}</span>
                    @elseif ($hijau)
                        <span class="text-xs">WFA</span>
                    @endif
                </label>
            @endfor
        </div>

        <div class="mt-4">
            <x-input label="Keterangan libur (boleh kosong)" type="text" name="keterangan_libur" maxlength="255" />
        </div>

        <div class="flex flex-wrap justify-center gap-2">
            <x-tombol kecil name="aksi" value="wfa" class="!border-green-600 !bg-green-600">WFA</x-tombol>
            <x-tombol kecil name="aksi" value="libur" gaya="merah">Libur</x-tombol>
            <x-tombol kecil name="aksi" value="hapus" gaya="garis">Hapus</x-tombol>
        </div>
    </form>

    @foreach ($keteranganLibur as $kunci => $nama)
        <p class="mt-2 text-sm">
            <strong class="text-red-700">{{ \Carbon\Carbon::parse($kunci)->locale('id')->translatedFormat('d F') }}</strong>
            <span class="text-abu">{{ $nama }}</span>
        </p>
    @endforeach
</x-kartu>
@endsection