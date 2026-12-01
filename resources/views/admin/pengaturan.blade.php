@extends('layouts.admin')

@section('judul', 'Pengaturan')
@section('subjudul', 'Aturan magang')

@section('konten')
<div class="kartu">
    <form method="POST" action="{{ route('admin.pengaturan.update') }}">
        @csrf
        @method('PUT')
        <div class="dua-kolom">
            <label>Kuota Peserta (boleh kosong)
                <input type="number" name="kuota" min="1" value="{{ old('kuota', $aturan->kuota) }}">
            </label>
            <label>Batas Jam Masuk
                <input type="time" name="batas_masuk" required value="{{ old('batas_masuk', substr($aturan->batas_masuk, 0, 5)) }}">
            </label>
            <label>Jam Buka Absen Pulang
                <input type="time" name="buka_pulang" required value="{{ old('buka_pulang', substr($aturan->buka_pulang, 0, 5)) }}">
            </label>
            <label>Jam Buka Logbook
                <input type="time" name="buka_logbook" required value="{{ old('buka_logbook', substr($aturan->buka_logbook, 0, 5)) }}">
            </label>
            <label>Radius Kantor (meter)
                <input type="number" name="radius_meter" min="10" required value="{{ old('radius_meter', $aturan->radius_meter) }}">
            </label>
            <label>Toleransi di Luar Radius (meter)
                <input type="number" name="toleransi_meter" min="0" required value="{{ old('toleransi_meter', $aturan->toleransi_meter) }}">
            </label>
        </div>
        <button type="submit" class="tombol">Simpan</button>
    </form>
</div>
@endsection