@extends('layouts.admin')

@section('judul', 'Pengaturan')
@section('subjudul', 'Aturan magang')

@section('konten')
<x-kartu>
    <form method="POST" action="{{ route('admin.pengaturan.update') }}">
        @csrf
        @method('PUT')

        <div class="grid items-end gap-x-4 md:grid-cols-2">
            <x-input label="Kuota peserta aktif" type="number" name="kuota" min="1" max="1000"
                value="{{ old('kuota', $aturan->kuota) }}" />
            <x-input label="Batas jam masuk" type="time" name="batas_masuk" required
                value="{{ old('batas_masuk', substr($aturan->batas_masuk, 0, 5)) }}" />
            <x-input label="Jam buka presensi pulang" type="time" name="buka_pulang" required
                value="{{ old('buka_pulang', substr($aturan->buka_pulang, 0, 5)) }}" />
            <x-input label="Jam buka logbook" type="time" name="buka_logbook" required
                value="{{ old('buka_logbook', substr($aturan->buka_logbook, 0, 5)) }}" />
            <x-input label="Radius kantor (meter)" type="number" name="radius_meter" min="10" required
                value="{{ old('radius_meter', $aturan->radius_meter) }}" />
            <x-input label="Toleransi di luar radius (meter)" type="number" name="toleransi_meter" min="0" required
                value="{{ old('toleransi_meter', $aturan->toleransi_meter) }}" />
        </div>

        <x-tombol class="w-full md:w-auto">Simpan</x-tombol>
    </form>
</x-kartu>

<x-kartu judul="Hari libur kantor">
    <form method="POST" action="{{ route('admin.pengaturan.libur.tambah') }}" class="grid gap-3 md:grid-cols-[180px_1fr_auto] md:items-end">
        @csrf
        <x-input label="Tanggal" type="date" name="tanggal" value="{{ old('tanggal') }}" required />
        <x-input label="Keterangan" type="text" name="keterangan" value="{{ old('keterangan') }}" maxlength="255"
            placeholder="Contoh: Cuti bersama" />
        <x-tombol kecil>Tambah libur</x-tombol>
    </form>

    @if ($daftarLibur->isNotEmpty())
        <div class="mt-4">
            @foreach ($daftarLibur as $libur)
                <div class="flex items-center gap-3 border-t border-garis py-3 first:border-0 first:pt-0">
                    <div class="min-w-0 flex-1">
                        <strong class="block">{{ $libur->tanggal->translatedFormat('l, d F Y') }}</strong>
                        @if ($libur->keterangan)
                            <small class="text-abu">{{ $libur->keterangan }}</small>
                        @endif
                    </div>

                    <form method="POST" action="{{ route('admin.pengaturan.libur.hapus', $libur) }}">
                        @csrf
                        @method('DELETE')
                        <x-tombol type="submit" gaya="merah" kecil onclick="return confirm('Hapus tanggal libur ini?')">Hapus</x-tombol>
                    </form>
                </div>
            @endforeach
        </div>
    @else
        <p class="mt-4 text-sm text-abu">Belum ada tanggal libur khusus admin.</p>
    @endif
</x-kartu>
@endsection