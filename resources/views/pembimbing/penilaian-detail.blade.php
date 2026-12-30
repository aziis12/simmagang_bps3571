@extends('layouts.pembimbing')

@section('judul', $pengajuan->user->name)
@section('subjudul', 'Penilaian '.$bulan->locale('id')->translatedFormat('F Y'))

@section('konten')
<div class="mb-3 flex flex-wrap gap-2">
    <x-tombol gaya="garis" kecil :href="route('pembimbing.penilaian', ['bulan' => $bulan->format('Y-m')])"><i class="bi bi-arrow-left"></i> Kembali</x-tombol>
    <x-tombol gaya="garis" kecil :href="route('pembimbing.peserta', [$pengajuan, 'bulan' => $bulan->format('Y-m')])"><i class="bi bi-journal-text"></i> Lihat logbook</x-tombol>
</div>

<div class="mb-3 flex flex-wrap gap-2">
    @foreach ($pilihan as $teks)
        <x-saring :href="route('pembimbing.penilaian.detail', [$pengajuan, 'bulan' => $teks])" :aktif="$bulan->format('Y-m') === $teks">
            {{ \Carbon\Carbon::createFromFormat('!Y-m', $teks)->locale('id')->translatedFormat('M Y') }}
        </x-saring>
    @endforeach
</div>

<div class="grid items-start gap-x-4 md:grid-cols-2">
    <div>
        <x-kartu judul="Ringkasan logbook">
            <p class="text-sm text-abu">
                {{ $ringkasan['kegiatan'] }} kegiatan, {{ $ringkasan['terisi'] }} dari {{ $ringkasan['wajib'] }} hari kerja terisi
                ({{ $ringkasan['persen'] !== null ? $ringkasan['persen'].'% ' : '' }}{{ $ringkasan['label'] }}).
            </p>
        </x-kartu>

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

    <div>
        @include('partials.nilai.pembimbing')
    </div>
</div>
@endsection