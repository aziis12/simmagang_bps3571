@extends('layouts.pembimbing')

@section('judul', 'Penilaian')
@section('subjudul', 'Bulan '.$bulan->locale('id')->translatedFormat('F Y'))

@section('konten')
<x-kartu>
    <form method="GET" class="flex items-center gap-2.5">
        <input type="month" name="bulan" value="{{ $bulan->format('Y-m') }}" aria-label="Bulan" max="{{ today()->format('Y-m') }}" required
            class="min-h-11 min-w-0 flex-1 rounded-xl border border-garis bg-white px-3 py-2 text-base focus:border-biru focus:outline-3 focus:outline-biru-muda">
        <x-tombol>Tampilkan</x-tombol>
    </form>
</x-kartu>

<x-kartu judul="Anak didik">
    @forelse ($daftar as $p)
        @php($n = $p->penilaian->firstWhere('bulan', $bulan->format('Y-m')))
        <a href="{{ route('pembimbing.penilaian.detail', [$p, 'bulan' => $bulan->format('Y-m')]) }}" class="flex items-center gap-3 border-t border-garis py-3 first:border-0 first:pt-0 last:pb-0">
            <x-avatar :user="$p->user" />
            <span class="min-w-0 flex-1">
                <strong class="block truncate">{{ $p->user->name }}</strong>
                <small class="block truncate text-abu">{{ $p->user->profil?->universitas }}</small>
            </span>
            @if ($n)
                <x-status jenis="disetujui">Nilai {{ $n->nilai }}</x-status>
            @elseif ($p->bisaDinilai($bulan))
                <x-status jenis="menunggu">Belum dinilai</x-status>
            @else
                <x-status jenis="selesai">Sedang berjalan</x-status>
            @endif
        </a>
    @empty
        <p class="text-sm text-abu">Tidak ada anak didik pada bulan ini.</p>
    @endforelse
</x-kartu>
@endsection