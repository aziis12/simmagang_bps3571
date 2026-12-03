@extends('layouts.admin')

@section('judul', 'Tinjauan Absen')
@section('subjudul', 'Absen yang ditandai sistem')

@section('konten')
<div class="mb-5 flex flex-wrap gap-2">
    @foreach (['belum' => 'Belum Ditinjau', 'diterima' => 'Diterima', 'ditolak' => 'Ditolak', 'semua' => 'Semua'] as $nilai => $label)
        <x-saring :href="route('admin.tinjauan', ['saring' => $nilai])" :aktif="$saring === $nilai">
            {{ $label }}
        </x-saring>
    @endforeach
</div>

@if ($absensi->isEmpty())
    <x-kartu>
        <p class="text-abu">Tidak ada data. Absen hari ini muncul setelah peserta absen pulang atau setelah harinya lewat.</p>
    </x-kartu>
@else
    <form method="POST" action="{{ route('admin.tinjauan.update') }}">
        @csrf
        @method('PUT')

        <x-kartu>
            <div class="flex flex-wrap items-center justify-between gap-2.5">
                <label class="flex cursor-pointer items-center gap-2 text-sm font-semibold">
                    <input type="checkbox" class="size-4"
                        onclick="document.querySelectorAll('.pilih').forEach(kotak => kotak.checked = this.checked)">
                    Pilih semua
                </label>

                <div class="flex flex-wrap gap-2">
                    <x-tombol kecil name="aksi" value="terima">Terima</x-tombol>
                    <x-tombol gaya="merah" kecil name="aksi" value="tolak"
                        onclick="return confirm('Ubah yang dicentang menjadi alpa?')">Tolak</x-tombol>

                    @if ($saring !== 'belum')
                        <x-tombol gaya="garis" kecil name="aksi" value="batal">Batalkan</x-tombol>
                    @endif
                </div>
            </div>

            <x-tabel>
                <thead>
                    <tr>
                        <th></th>
                        <th>Nama</th>
                        <th>Tanda</th>
                        <th>Masuk</th>
                        <th>Pulang</th>
                        <th>Keputusan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($absensi as $absen)
                        <tr>
                            <td><input type="checkbox" class="pilih size-4" name="pilih[]" value="{{ $absen->id }}"></td>
                            <td>
                                {{ $absen->pengajuan->user->name }}<br>
                                <small class="text-abu">{{ $absen->tanggal->format('d/m/Y') }}</small>
                            </td>
                            <td>
                                @foreach ($absen->daftarTanda() as $tanda)
                                    <div class="text-[13px] text-red-800">{{ $tanda }}</div>
                                @endforeach
                            </td>
                            <td>@include('partials.waktu', ['waktu' => 'masuk'])</td>
                            <td>@include('partials.waktu', ['waktu' => 'pulang'])</td>
                            <td>{{ ucfirst($absen->tinjauan ?? 'belum') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </x-tabel>
        </x-kartu>
    </form>
@endif

@if ($absensi->hasPages())
    <div class="flex flex-wrap gap-2">
        @if ($absensi->previousPageUrl())
            <x-tombol gaya="garis" :href="$absensi->previousPageUrl()">Sebelumnya</x-tombol>
        @endif
        @if ($absensi->nextPageUrl())
            <x-tombol gaya="garis" :href="$absensi->nextPageUrl()">Berikutnya</x-tombol>
        @endif
    </div>
@endif
@endsection