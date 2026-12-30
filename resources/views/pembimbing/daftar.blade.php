@extends('layouts.pembimbing')

@section('judul', 'Peserta')
@section('subjudul', 'Anak didik '.$pembimbing->nama)

@section('konten')
<div class="grid items-start gap-x-4 md:grid-cols-2">
    @forelse ($daftar as $p)
        <x-kartu>
            <div class="flex items-center gap-3">
                <x-avatar :user="$p->user" />
                <div class="min-w-0 flex-1">
                    <strong class="block truncate">{{ $p->user->name }}</strong>
                    <small class="block truncate text-abu">{{ $p->user->profil?->universitas }}</small>
                </div>
                <x-status :jenis="$p->labelStatus()" />
            </div>

            <p class="mt-2 text-sm text-abu">{{ $p->tanggal_mulai->translatedFormat('d M Y') }} sampai {{ $p->tanggal_selesai->translatedFormat('d M Y') }}</p>

            @foreach (array_reverse($p->daftarBulan()) as $teks)
                @php($bulan = \Carbon\Carbon::createFromFormat('!Y-m', $teks))
                <a href="{{ route('pembimbing.peserta', [$p, 'bulan' => $teks]) }}" class="mt-2 flex items-center justify-between gap-2 border-t border-garis pt-2 text-sm">
                    <span>Logbook {{ $bulan->translatedFormat('F Y') }}</span>
                    <i class="bi bi-chevron-right text-abu"></i>
                </a>
            @endforeach
        </x-kartu>
    @empty
        <x-kartu><p class="text-sm text-abu">Belum ada anak didik yang sudah mulai magang.</p></x-kartu>
    @endforelse
</div>
@endsection