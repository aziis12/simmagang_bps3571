@extends('layouts.mahasiswa')

@section('judul', 'Logbook')
@section('subjudul', today()->translatedFormat('l, d F Y'))

@section('konten')
<x-kartu :judul="$diubah ? 'Ubah kegiatan' : 'Tambah kegiatan'">
    @if ($halangan)
        <p class="text-sm text-abu">{{ $halangan }}</p>
    @elseif ($pegawai->isEmpty())
        <p class="text-sm text-abu">Daftar pegawai pemberi tugas belum diisi admin. Hubungi admin dulu.</p>
    @else
        <form method="POST"
            action="{{ $diubah ? route('mahasiswa.logbook.ubah', $diubah) : route('mahasiswa.logbook.simpan') }}"
            data-simpan="logbook-{{ auth()->id() }}-{{ today()->format('Ymd') }}-{{ $diubah?->id ?? 'baru' }}"
            @if ($errors->any()) data-eror @endif>
            @csrf
            @if ($diubah)
                @method('PUT')
            @endif

            <div class="grid grid-cols-2 gap-x-3">
                <x-input label="Jam mulai" type="time" name="jam_mulai" required
                    value="{{ old('jam_mulai', $diubah ? substr((string) $diubah->jam_mulai, 0, 5) : $jamLanjut) }}" />
                <x-input label="Jam selesai" type="time" name="jam_selesai" required
                    value="{{ old('jam_selesai', substr((string) $diubah?->jam_selesai, 0, 5)) }}" />
            </div>

            <x-select label="Pemberi tugas" name="pegawai_id" required>
                <option value="">Pilih pegawai</option>
                @foreach ($pegawai as $orang)
                    <option value="{{ $orang->id }}" @selected((int) old('pegawai_id', $diubah?->pegawai_id) === $orang->id)>{{ $orang->nama }}</option>
                @endforeach
            </x-select>

            <x-textarea label="Kegiatan" name="kegiatan" rows="3" minlength="5" maxlength="2000" required>{{ old('kegiatan', $diubah?->kegiatan) }}</x-textarea>
            <x-textarea label="Hasil" name="hasil" rows="3" minlength="3" maxlength="2000" required>{{ old('hasil', $diubah?->hasil) }}</x-textarea>

            <x-tombol class="w-full">{{ $diubah ? 'Simpan perubahan' : 'Tambah kegiatan' }}</x-tombol>
            @if ($diubah)
                <x-tombol gaya="garis" class="mt-2 w-full" :href="route('mahasiswa.logbook')">Batal</x-tombol>
            @endif
        </form>
        <p class="mt-2 text-xs text-abu">Bisa diisi berkali-kali. Hanya untuk hari ini, ditutup pukul 24.00.</p>
    @endif
</x-kartu>

<x-kartu :judul="'Kegiatan hari ini ('.$hariIni->count().')'">
    @forelse ($hariIni as $item)
        <div class="border-t border-garis py-3 first:border-0 first:pt-0 last:pb-0">
            <strong class="text-sm">{{ $item->rentangJam() }}</strong>
            <p class="text-xs text-abu">Pemberi tugas: {{ $item->pegawai?->nama ?? '-' }}</p>
            <p class="mt-1 text-sm whitespace-pre-line wrap-anywhere">{{ $item->kegiatan }}</p>
            <p class="mt-1 text-sm whitespace-pre-line wrap-anywhere text-abu">Hasil: {{ $item->hasil ?? '-' }}</p>

            @unless ($halangan)
                <div class="mt-2 flex gap-2">
                    <x-tombol gaya="garis" kecil :href="route('mahasiswa.logbook', ['ubah' => $item->id])">Ubah</x-tombol>
                    <form method="POST" action="{{ route('mahasiswa.logbook.hapus', $item) }}" onsubmit="return confirm('Hapus kegiatan ini?')">
                        @csrf
                        @method('DELETE')
                        <x-tombol gaya="merah" kecil>Hapus</x-tombol>
                    </form>
                </div>
            @endunless
        </div>
    @empty
        <p class="text-sm text-abu">Belum ada kegiatan hari ini.</p>
    @endforelse
</x-kartu>

<x-kartu judul="Riwayat">
    @forelse ($riwayat as $isi)
        <div class="border-t border-garis py-3 first:border-0 first:pt-0 last:pb-0">
            <strong class="text-sm">{{ $isi->first()->tanggal->translatedFormat('D, d M Y') }}</strong>

            @foreach ($isi as $item)
                <div class="mt-2 border-l-4 border-biru-muda pl-3">
                    <p class="text-xs text-abu">{{ $item->rentangJam() }} · {{ $item->pegawai?->nama ?? '-' }}</p>
                    <p class="text-sm whitespace-pre-line wrap-anywhere">{{ $item->kegiatan }}</p>
                    @if ($item->hasil)
                        <p class="text-sm whitespace-pre-line wrap-anywhere text-abu">Hasil: {{ $item->hasil }}</p>
                    @endif
                </div>
            @endforeach
        </div>
    @empty
        <p class="text-sm text-abu">Belum ada riwayat.</p>
    @endforelse
</x-kartu>
@endsection