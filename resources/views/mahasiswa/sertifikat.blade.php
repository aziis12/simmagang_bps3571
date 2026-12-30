@extends('layouts.mahasiswa')

@section('judul', 'Sertifikat')
@section('subjudul', 'Sertifikat magang kamu')

@section('konten')
@if (! $waktunya)
    <x-catatan>
        Kuesioner dan sertifikat dibuka mulai
        {{ $pengajuan->tanggal_selesai->copy()->subDays(\App\Models\Sertifikat::HARI)->translatedFormat('d F Y') }}.
    </x-catatan>
@elseif ($sertifikat?->kuesioner_pada)
    <x-kartu judul="Sertifikat">
        @if ($sertifikat->file)
            <p class="mb-3 text-sm">Sertifikat kamu sudah tersedia.</p>
            <x-tombol class="w-full md:w-auto" :href="route('mahasiswa.sertifikat.unduh')">
                <i class="bi bi-download"></i> Unduh sertifikat
            </x-tombol>
        @else
            <p class="text-sm text-abu">Kuesioner sudah terkirim. Sertifikat masih disiapkan admin, kamu akan dapat notifikasi.</p>
        @endif
    </x-kartu>
@elseif ($pertanyaan->isEmpty())
    <x-catatan>Kuesioner belum disiapkan admin.</x-catatan>
@else
    <x-catatan>Isi kuesioner ini dulu untuk mengunduh sertifikat. Admin melihat jawabanmu tanpa nama.</x-catatan>

    <form method="POST" action="{{ route('mahasiswa.sertifikat.kuesioner') }}">
        @csrf
        @foreach ($pertanyaan as $p)
            <x-kartu>
                @if ($p->jenis === 'dropdown')
                    <x-select :label="$loop->iteration.'. '.$p->teks" name="jawab[{{ $p->id }}]" required>
                        <option value="">Pilih jawaban</option>
                        @foreach ($p->opsi as $opsi)
                            <option value="{{ $opsi }}" @selected(old('jawab.'.$p->id) === $opsi)>{{ $opsi }}</option>
                        @endforeach
                    </x-select>
                @else
                    <fieldset>
                        <legend class="mb-2 text-sm font-semibold">{{ $loop->iteration }}. {{ $p->teks }}</legend>
                        @foreach ($p->opsi as $opsi)
                            <label class="flex min-h-9 items-center gap-2 text-sm">
                                <input type="radio" name="jawab[{{ $p->id }}]" value="{{ $opsi }}" class="size-4 accent-biru" required @checked(old('jawab.'.$p->id) === $opsi)>
                                {{ $opsi }}
                            </label>
                        @endforeach
                    </fieldset>
                @endif
            </x-kartu>
        @endforeach
        <x-tombol class="w-full md:w-auto">Kirim kuesioner</x-tombol>
    </form>
@endif
@endsection