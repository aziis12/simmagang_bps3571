@extends('layouts.admin')

@section('judul', 'Logbook')
@section('subjudul', 'Rekap '.$bulan->translatedFormat('F Y'))

@section('konten')
<x-kartu>
    <form method="GET" class="flex items-center gap-2.5">
        <input type="month" name="bulan" value="{{ $bulan->format('Y-m') }}" aria-label="Bulan" max="{{ today()->format('Y-m') }}" required
            class="min-h-11 min-w-0 flex-1 rounded-xl border border-garis bg-white px-3 py-2 text-base focus:border-biru focus:outline-3 focus:outline-biru-muda">
        <x-tombol>Tampilkan</x-tombol>
    </form>

    @if ($bulan->format('Y-m') <= today()->format('Y-m'))
        <x-tombol class="mt-2.5 w-full md:w-auto" :href="route('admin.laporan.rekap-logbook', ['bulan' => $bulan->format('Y-m'), 'pratinjau' => 1])">
            <i class="bi bi-eye"></i> Pratinjau Rekap Logbook {{ $bulan->translatedFormat('F Y') }}
        </x-tombol>
    @endif

    <p class="mt-2 text-xs text-abu">Keaktifan = jam mengerjakan tugas dibagi (hari kerja x {{ str_replace('.', ',', config('magang.jam_per_hari')) }} jam). Sakit dan izin tidak dihitung. Rajin 80% ke atas, Cukup 50-79%, Kurang di bawah 50%.</p>
</x-kartu>

<x-kartu judul="Semua peserta">
    @forelse ($daftar as $item)
        @php($r = $item->ringkasan)
        <a href="{{ route('admin.logbook.peserta', [$item->pengajuan, 'bulan' => $bulan->format('Y-m')]) }}" class="flex items-center gap-3 border-t border-garis py-3 first:border-0 first:pt-0 last:pb-0">
            <x-avatar :user="$item->pengajuan->user" ukuran="size-11" />
            <span class="min-w-0 flex-1">
                <strong class="block truncate">{{ $item->pengajuan->user->name }}</strong>
                <small class="block truncate text-abu">{{ $item->pengajuan->user->profil?->universitas }}</small>
                <small class="text-abu">{{ $r['jam'] }} jam, {{ $r['terisi'] }}/{{ $r['wajib'] }} hari, {{ $r['kegiatan'] }} kegiatan</small>
            </span>
            <span class="shrink-0 rounded-xl px-2.5 py-1 text-center text-xs font-semibold" style="background: {{ $r['warna'] }}; color: {{ $r['teks'] }}">
                @if ($r['persen'] !== null)
                    <span class="block text-base font-bold">{{ $r['persen'] }}%</span>
                @endif
                {{ $r['label'] }}
            </span>
            <i class="bi bi-chevron-right text-abu"></i>
        </a>
    @empty
        <p class="text-sm text-abu">Tidak ada peserta magang pada bulan ini.</p>
    @endforelse
</x-kartu>
@endsection