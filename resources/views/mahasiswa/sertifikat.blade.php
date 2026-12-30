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
        @foreach ($pertanyaan as $untuk => $daftar)
            <x-kartu :judul="'Penilaian untuk '.\App\Models\Pertanyaan::UNTUK[$untuk].($untuk === 'pembimbing' && $pengajuan->nama_pembimbing ? ' ('.$pengajuan->nama_pembimbing.')' : '')">
                @foreach ($daftar as $p)
                    @if ($p->jenis === 'nilai')
                        <fieldset class="mb-4">
                            <legend class="mb-1.5 text-sm font-semibold">{{ $p->teks }}</legend>
                            <div class="flex gap-2">
                                @for ($n = 1; $n <= 5; $n++)
                                    <label class="flex-1 cursor-pointer">
                                        <input type="radio" name="jawab[{{ $p->id }}]" value="{{ $n }}" class="peer sr-only" required @checked(old('jawab.'.$p->id) == $n)>
                                        <span class="grid min-h-11 place-items-center rounded-xl border border-garis font-bold peer-checked:border-biru peer-checked:bg-biru peer-checked:text-white peer-focus-visible:outline-3 peer-focus-visible:outline-biru-muda">{{ $n }}</span>
                                    </label>
                                @endfor
                            </div>
                            <div class="mt-1 flex justify-between text-xs text-abu"><span>Sangat kurang</span><span>Sangat baik</span></div>
                        </fieldset>
                    @else
                        <x-textarea :label="$p->teks" name="jawab[{{ $p->id }}]" rows="3" maxlength="1000" required>{{ old('jawab.'.$p->id) }}</x-textarea>
                    @endif
                @endforeach
            </x-kartu>
        @endforeach
        <x-tombol class="w-full md:w-auto">Kirim kuesioner</x-tombol>
    </form>
@endif
@endsection