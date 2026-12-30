@extends('layouts.admin')

@section('judul', 'Sertifikat')
@section('subjudul', 'Unggah hasil scan sertifikat peserta')

@section('konten')
<div class="mb-3 flex flex-wrap gap-2">
    @foreach (['perlu' => 'Perlu dibuat ('.$perlu->count().')', 'sudah' => 'Sudah diunggah', 'semua' => 'Semua peserta'] as $kunci => $label)
        <x-saring :href="route('admin.sertifikat', ['lihat' => $kunci])" :aktif="$lihat === $kunci">{{ $label }}</x-saring>
    @endforeach
</div>

<p class="mb-2 text-xs text-abu">Pilih berkas sertifikat PDF, JPG, atau PNG (maksimal 2 MB), lalu klik “Unggah sertifikat” untuk mengirimkannya.</p>

<x-kartu>
    <x-tabel>
        <thead>
            <tr><th>Nama</th><th>Selesai</th><th>Kuesioner</th><th>Status</th><th>Unggah</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @forelse ($daftar as $p)
                @php($s = $sertifikat->get($p->id))
                <tr>
                    <td><strong>{{ $p->user->name }}</strong><br><small class="text-abu">{{ $p->user->profil?->universitas }}</small></td>
                    <td>{{ $p->tanggal_selesai->translatedFormat('d M Y') }}</td>
                    <td>{{ $s?->kuesioner_pada ? 'Sudah diisi' : 'Belum diisi' }}</td>
                    <td>
                        @if ($s?->file)
                            <x-status jenis="disetujui">Sudah diunggah</x-status>
                        @elseif ($perlu->contains($p->id))
                            <x-status jenis="menunggu">Perlu dibuat</x-status>
                        @else
                            <x-status jenis="selesai">Belum ada</x-status>
                        @endif
                    </td>
                    <td>
                        <form method="POST" action="{{ route('admin.sertifikat.simpan', $p) }}" enctype="multipart/form-data" class="flex flex-col items-start gap-2">
                            @csrf
                            <label class="text-xs font-semibold" for="sertifikat-{{ $p->id }}">Pilih berkas sertifikat</label>
                            <input id="sertifikat-{{ $p->id }}" type="file" name="file" accept=".pdf,.jpg,.jpeg,.png" required class="w-48 text-xs">
                            <x-tombol kecil>{{ $s?->file ? 'Unggah sertifikat pengganti' : 'Unggah sertifikat' }}</x-tombol>
                        </form>
                    </td>
                    <td>
                        @if ($s?->file)
                            <div class="flex flex-wrap gap-2">
                                <x-tombol gaya="garis" kecil :href="route('admin.sertifikat.pratinjau', $p)" target="_blank">Pratinjau</x-tombol>
                                <x-tombol kecil :href="route('admin.sertifikat.unduh', $p)"><i class="bi bi-download"></i> Unduh</x-tombol>
                                <form method="POST" action="{{ route('admin.sertifikat.hapus', $p) }}" onsubmit="return confirm('Hapus sertifikat ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <x-tombol gaya="merah" kecil>Hapus</x-tombol>
                                </form>
                            </div>
                        @else
                            -
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">Tidak ada peserta pada daftar ini.</td></tr>
            @endforelse
        </tbody>
    </x-tabel>
</x-kartu>
@endsection