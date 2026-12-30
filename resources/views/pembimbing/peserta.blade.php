@extends('layouts.pembimbing')

@section('judul', $pengajuan->user->name)
@section('subjudul', 'Logbook '.$bulan->locale('id')->translatedFormat('F Y'))

@section('konten')
<x-tombol gaya="garis" kecil class="mb-3" :href="route('pembimbing.peserta.daftar')"><i class="bi bi-arrow-left"></i> Kembali</x-tombol>

<div class="mb-3 flex flex-wrap gap-2">
    @foreach ($pilihan as $teks)
        <x-saring :href="route('pembimbing.peserta', [$pengajuan, 'bulan' => $teks])" :aktif="$bulan->format('Y-m') === $teks">
            {{ \Carbon\Carbon::createFromFormat('!Y-m', $teks)->locale('id')->translatedFormat('M Y') }}
        </x-saring>
    @endforeach
</div>

<div class="grid items-start gap-x-4 lg:grid-cols-3">
    <div class="lg:order-2 lg:sticky lg:top-24">
        <x-kartu judul="Ringkasan logbook">
            <p class="text-sm text-abu">
                {{ $ringkasan['kegiatan'] }} kegiatan, {{ $ringkasan['terisi'] }} dari {{ $ringkasan['wajib'] }} hari kerja terisi
                ({{ $ringkasan['persen'] !== null ? $ringkasan['persen'].'% ' : '' }}{{ $ringkasan['label'] }}).
            </p>
        </x-kartu>


        @include('partials.nilai.pembimbing')
        
        <x-kartu judul="Penilaian bulan ini">
            @if ($bisaDinilai)
                <form method="POST" action="{{ route('pembimbing.nilai', $pengajuan) }}">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="bulan" value="{{ $bulan->format('Y-m') }}">
                    <x-input label="Nilai (0 sampai 100)" type="number" name="nilai" min="0" max="100" required value="{{ old('nilai', $penilaian?->nilai) }}" />
                    <x-textarea label="Catatan (boleh kosong)" name="catatan" rows="3" maxlength="1000">{{ old('catatan', $penilaian?->catatan) }}</x-textarea>
                    <x-tombol class="w-full">{{ $penilaian ? 'Ubah nilai' : 'Simpan nilai' }}</x-tombol>
                </form>
            @else
                <p class="text-sm text-abu">Bisa dinilai setelah bulan ini selesai atau masa magangnya berakhir.</p>
            @endif
        </x-kartu>
    </div>

    <div class="lg:order-1 lg:col-span-2">
        @forelse ($logbook as $isi)
            <x-kartu>
                <strong class="text-sm">{{ $isi->first()->tanggal->locale('id')->translatedFormat('D, d M Y') }}</strong>
                @foreach ($isi as $item)
                    <div class="mt-2 border-l-4 border-biru-muda pl-3">
                        <p class="text-xs font-semibold text-abu">{{ $item->rentangJam() }} · Pemberi tugas: {{ $item->pegawai?->nama ?? '-' }}</p>
                        <p class="text-sm whitespace-pre-line wrap-anywhere">{{ $item->kegiatan }}</p>
                        <p class="text-sm whitespace-pre-line wrap-anywhere text-abu">Hasil: {{ $item->hasil ?? '-' }}</p>
                    </div>
                @endforeach
            </x-kartu>
        @empty
            <x-kartu><p class="text-sm text-abu">Tidak ada logbook pada bulan ini.</p></x-kartu>
        @endforelse
    </div>
</div>
@endsection