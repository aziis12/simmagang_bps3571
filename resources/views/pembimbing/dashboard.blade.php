@extends('layouts.pembimbing')

@section('judul', 'Penilaian magang')
@section('subjudul', $pembimbing?->nama ?? 'Pilih nama kamu dulu')

@section('konten')
@if (! $pembimbing)
    <x-kartu judul="Siapa kamu?">
        @if ($pilihan->isEmpty())
            <p class="text-sm text-abu">Belum ada pembimbing yang punya anak didik. Admin memilihnya saat menerima pengajuan.</p>
        @else
            <form method="POST" action="{{ route('pembimbing.pilih') }}">
                @csrf
                <x-select label="Nama pembimbing" name="pembimbing_id" required>
                    <option value="">Pilih nama</option>
                    @foreach ($pilihan as $orang)
                        <option value="{{ $orang->id }}">{{ $orang->nama }}</option>
                    @endforeach
                </x-select>
                <x-tombol class="w-full">Lanjut</x-tombol>
            </form>
        @endif
    </x-kartu>
@else
    <form method="POST" action="{{ route('pembimbing.ganti') }}" class="mb-3">
        @csrf
        <x-tombol gaya="garis" kecil><i class="bi bi-arrow-repeat"></i> Ganti nama</x-tombol>
    </form>

    @forelse ($daftar as $p)
        <x-kartu>
            <strong class="block">{{ $p->user->name }}</strong>
            <small class="text-abu">{{ $p->user->profil?->universitas }}</small>

            @foreach (array_reverse($p->daftarBulan()) as $teks)
                @php($bulan = \Carbon\Carbon::createFromFormat('!Y-m', $teks))
                @php($n = $p->penilaian->firstWhere('bulan', $teks))
                <a href="{{ route('pembimbing.penilaian.detail', [$p, 'bulan' => $teks]) }}" class="mt-2 flex items-center justify-between gap-2 border-t border-garis pt-2 text-sm">
                    <span>{{ $bulan->locale('id')->translatedFormat('F Y') }}</span>
                    @if ($n)
                        <x-status jenis="disetujui">Nilai {{ $n->nilai }}</x-status>
                    @elseif ($p->bisaDinilai($bulan))
                        <x-status jenis="menunggu">Belum dinilai</x-status>
                    @else
                        <x-status jenis="selesai">Sedang berjalan</x-status>
                    @endif
                </a>
            @endforeach
        </x-kartu>
    @empty
        <x-kartu><p class="text-sm text-abu">Belum ada anak didik yang sudah mulai magang.</p></x-kartu>
    @endforelse
@endif
@endsection