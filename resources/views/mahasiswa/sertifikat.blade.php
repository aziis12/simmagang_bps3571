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
    <x-catatan>
        Isi evaluasi pelaksanaan magang ini dulu untuk mengunduh sertifikat. Admin melihat jawabanmu beserta namamu.
        Isi jawaban tidak memengaruhi sertifikat.
    </x-catatan>

    <p class="mb-3 text-xs text-abu">
        Skala:
        @foreach (\App\Models\Pertanyaan::SKALA as $angka => $label)
            <span class="mr-2 inline-block">{{ $angka }} = {{ $label }}</span>
        @endforeach
    </p>

    <form method="POST" action="{{ route('mahasiswa.sertifikat.kuesioner') }}">
        @csrf

        @foreach ($pertanyaan->groupBy('aspek') as $aspek => $isi)
            <x-kartu :judul="$aspek">
                @foreach ($isi as $p)
                    <fieldset class="border-b border-garis py-3 last:border-0">
                        <legend class="sr-only">{{ $p->teks }}</legend>
                        <p class="mb-2 text-sm font-semibold">{{ $loop->iteration }}. {{ $p->teks }}</p>

                        @if ($p->jenis === 'skala')
                            <div class="grid max-w-sm grid-cols-5 gap-2">
                                @foreach (\App\Models\Pertanyaan::SKALA as $angka => $label)
                                    <label title="{{ $label }}" class="grid min-h-11 cursor-pointer place-items-center rounded-xl border border-garis font-semibold has-checked:border-biru has-checked:bg-biru has-checked:text-white">
                                        <input type="radio" name="jawab[{{ $p->id }}]" value="{{ $angka }}" class="sr-only" required @checked(old('jawab.'.$p->id) == $angka)>
                                        {{ $angka }}
                                    </label>
                                @endforeach
                            </div>
                        @elseif ($p->jenis === 'ya_tidak')
                            <div class="grid max-w-sm grid-cols-2 gap-2">
                                @foreach (['Ya', 'Tidak'] as $opsi)
                                    <label class="grid min-h-11 cursor-pointer place-items-center rounded-xl border border-garis font-semibold has-checked:border-biru has-checked:bg-biru has-checked:text-white">
                                        <input type="radio" name="jawab[{{ $p->id }}]" value="{{ $opsi }}" class="sr-only" required @checked(old('jawab.'.$p->id) === $opsi)>
                                        {{ $opsi }}
                                    </label>
                                @endforeach
                            </div>
                        @else
                            <textarea name="jawab[{{ $p->id }}]" rows="4" maxlength="1000" required aria-label="{{ $p->teks }}"
                                class="block w-full rounded-xl border border-garis bg-white px-3.5 py-2.5 text-base focus:border-biru focus:outline-3 focus:outline-biru-muda">{{ old('jawab.'.$p->id) }}</textarea>
                        @endif
                    </fieldset>
                @endforeach
            </x-kartu>
        @endforeach

        <x-tombol class="w-full md:w-auto">Kirim kuesioner</x-tombol>
    </form>
@endif
@endsection