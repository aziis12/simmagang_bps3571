@extends('layouts.pembimbing')

@section('judul', 'Beranda')
@section('subjudul', $pembimbing?->nama ?? 'Pilih nama kamu dulu')

@section('konten')
@if (! $pembimbing)
    <x-kartu judul="Siapa kamu?" class="mx-auto max-w-md">
        @if ($pilihan->isEmpty())
            <p class="text-sm text-abu">Belum ada pembimbing yang punya anak didik.</p>
        @else
            <form method="POST" action="{{ route('pembimbing.pilih') }}">
                @csrf
                <x-select label="Nama pembimbing" name="pembimbing_id" required>
                    <option value="">Pilih nama</option>
                    @foreach ($pilihan as $orang)
                        <option value="{{ $orang->id }}">{{ $orang->nama }}</option>
                    @endforeach
                </x-select>
                <x-tombol class="w-full">Masuk</x-tombol>
            </form>
        @endif
    </x-kartu>
@else
    @php($perlu = $daftar->sum(fn ($p) => count($p->belum)))

    <div>
        <div class="mb-4 flex items-center justify-between gap-3 rounded-2xl bg-biru-tua p-5 text-white">
            <div class="min-w-0">
                <h2 class="text-xl font-bold">Halo, {{ $pembimbing->nama }}</h2>
                <p class="text-sm text-white/80">
                    {{ $perlu ? 'Ada '.$perlu.' nilai yang belum kamu isi.' : 'Tidak ada nilai yang tertunda.' }}
                </p>
            </div>
            <form method="POST" action="{{ route('pembimbing.ganti') }}" class="flex-none">
                @csrf
                <x-tombol gaya="garis-putih" kecil>Ganti nama</x-tombol>
            </form>
        </div>

        <div class="mb-4 grid grid-cols-2 gap-3">
            <x-statistik gaya="ubin" label="Anak didik" :angka="$daftar->count()" />
            <x-statistik gaya="ubin" label="Perlu dinilai" :angka="$perlu" :warna="$perlu ? 'kuning' : 'hijau'" />
        </div>

        <h3 class="mb-2 font-bold">Perlu dinilai</h3>
        <div class="divide-y divide-garis rounded-2xl border border-garis bg-white">
            @forelse ($daftar->filter(fn ($p) => $p->belum) as $p)
                @foreach ($p->belum as $teks)
                    <div class="flex items-center gap-3 p-4">
                        <x-avatar :user="$p->user" />
                        <div class="min-w-0 flex-1">
                            <strong class="block truncate">{{ $p->user->name }}</strong>
                            <small class="block text-abu">{{ \Carbon\Carbon::createFromFormat('!Y-m', $teks)->locale('id')->translatedFormat('F Y') }}</small>
                        </div>
                        <x-tombol kecil :href="route('pembimbing.penilaian.detail', [$p, 'bulan' => $teks])">Nilai</x-tombol>
                    </div>
                @endforeach
            @empty
                <p class="p-6 text-center text-sm text-abu"><i class="bi bi-check-circle mb-1 block text-2xl text-green-700"></i> Semua sudah beres.</p>
            @endforelse
        </div>
    </div>
@endif
@endsection