@extends('layouts.admin')

@section('judul', 'Pengaturan')
@section('subjudul', 'Aturan magang')

@section('konten')
<x-kartu>
    <form method="POST" action="{{ route('admin.pengaturan.update') }}">
        @csrf
        @method('PUT')

        <div class="grid items-end gap-x-4 md:grid-cols-2">
            <x-input label="Kuota Peserta Aktif" type="number" name="kuota" min="1" max="1000"
                value="{{ old('kuota', $aturan->kuota) }}" />
            <x-input label="Batas Jam Masuk" type="time" name="batas_masuk" required
                value="{{ old('batas_masuk', substr($aturan->batas_masuk, 0, 5)) }}" />
            <x-input label="Jam Buka Presensi Pulang" type="time" name="buka_pulang" required
                value="{{ old('buka_pulang', substr($aturan->buka_pulang, 0, 5)) }}" />
            <x-input label="Jam Buka Logbook" type="time" name="buka_logbook" required
                value="{{ old('buka_logbook', substr($aturan->buka_logbook, 0, 5)) }}" />
            <x-input label="Radius Kantor (meter)" type="number" name="radius_meter" min="10" required
                value="{{ old('radius_meter', $aturan->radius_meter) }}" />
            <x-input label="Toleransi di Luar Radius (meter)" type="number" name="toleransi_meter" min="0" required
                value="{{ old('toleransi_meter', $aturan->toleransi_meter) }}" />
        </div>

        <x-tombol>Simpan</x-tombol>
    </form>
</x-kartu>
@endsection