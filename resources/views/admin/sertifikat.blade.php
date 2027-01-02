@extends('layouts.admin')

@section('judul', 'Sertifikat')
@section('subjudul', 'Unggah hasil scan sertifikat peserta')

@section('konten')
<div class="mb-3 flex flex-wrap gap-2">
    @foreach (['perlu' => 'Perlu dibuat ('.$perlu->count().')', 'sudah' => 'Sudah diunggah', 'semua' => 'Semua peserta', 'selesai' => 'Sudah selesai magang'] as $kunci => $label)
        <x-saring :href="route('admin.sertifikat', ['lihat' => $kunci])" :aktif="$lihat === $kunci">{{ $label }}</x-saring>
    @endforeach
</div>

<x-cari />

<p class="mb-2 text-xs text-abu">PDF, JPG, atau PNG · Maksimal 2 MB</p>

<x-kartu>
    <x-tabel>
        <thead>
            <tr><th>Nama</th><th>Selesai</th><th>Kuesioner</th><th>Status</th><th>Sertifikat</th></tr>
        </thead>
        <tbody>
            @forelse ($daftar as $p)
                @php($s = $sertifikat->get($p->id))
                <tr data-cari="{{ $p->user->name }} {{ $p->user->profil?->universitas }}">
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
                    <td class="min-w-52">
                        @if ($lihat === 'selesai')
                            @if ($s?->file)
                                <div class="flex flex-wrap gap-2">
                                    <a href="{{ route('admin.sertifikat.pratinjau', $p) }}" target="_blank" class="text-xs font-semibold text-biru hover:underline">Pratinjau</a>
                                    <a href="{{ route('admin.sertifikat.unduh', $p) }}" class="text-xs font-semibold text-biru hover:underline">Unduh</a>
                                </div>
                            @else
                                <span class="text-xs text-abu">Belum ada sertifikat.</span>
                            @endif
                        @else
                        <form method="POST" action="{{ route('admin.sertifikat.simpan', $p) }}" enctype="multipart/form-data" class="grid gap-2">
                            @csrf
                            <label for="sertifikat-{{ $p->id }}" class="text-xs font-semibold text-teks">
                                {{ $s?->file ? 'Pilih berkas pengganti' : 'Pilih berkas sertifikat' }}
                            </label>
                            <input id="sertifikat-{{ $p->id }}" type="file" name="file" accept=".pdf,.jpg,.jpeg,.png" required
                                class="block w-full max-w-full rounded-lg border border-garis bg-white p-1.5 text-xs text-abu file:mr-2 file:cursor-pointer file:rounded-md file:border-0 file:bg-biru file:px-2.5 file:py-1.5 file:text-xs file:font-semibold file:text-white hover:file:bg-biru-tua">
                            <x-tombol kecil>{{ $s?->file ? 'Unggah pengganti' : 'Unggah sertifikat' }}</x-tombol>
                        </form>
                        @if ($s?->file)
                            <details class="relative mt-2">
                                <summary class="w-fit cursor-pointer list-none text-xs font-semibold text-biru hover:underline">
                                    Kelola sertifikat <i class="bi bi-chevron-down"></i>
                                </summary>
                                <div class="mt-2 flex flex-wrap items-center gap-2 rounded-lg border border-garis bg-white p-2">
                                    <a href="{{ route('admin.sertifikat.pratinjau', $p) }}" target="_blank" class="text-xs font-semibold text-biru hover:underline">Pratinjau</a>
                                    <a href="{{ route('admin.sertifikat.unduh', $p) }}" class="text-xs font-semibold text-biru hover:underline">Unduh</a>
                                    <form method="POST" action="{{ route('admin.sertifikat.hapus', $p) }}" onsubmit="return confirm('Hapus sertifikat ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-semibold text-red-700 hover:underline">Hapus</button>
                                    </form>
                                </div>
                            </details>
                        @endif
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">Tidak ada peserta pada daftar ini.</td></tr>
            @endforelse
        </tbody>
    </x-tabel>
</x-kartu>
@endsection