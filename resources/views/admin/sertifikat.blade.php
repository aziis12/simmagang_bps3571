@extends('layouts.admin')

@section('judul', 'Sertifikat')
@section('subjudul', 'Unggah hasil scan sertifikat peserta')

@section('konten')
<div class="mb-3 flex flex-wrap gap-2">
    @foreach (['perlu' => 'Perlu dibuat ('.$perlu->count().')', 'sudah' => 'Sudah diunggah', 'semua' => 'Semua peserta'] as $kunci => $label)
        <x-saring :href="route('admin.sertifikat', ['lihat' => $kunci])" :aktif="$lihat === $kunci">{{ $label }}</x-saring>
    @endforeach
</div>

<p class="mb-2 text-xs text-abu">PDF, JPG, atau PNG · Maksimal 2 MB</p>

<x-kartu>
    <x-tabel>
        <thead>
            <tr><th>Nama</th><th>Selesai</th><th>Kuesioner</th><th>Status</th><th>Sertifikat</th></tr>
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
                    <td class="min-w-52">
                        <form method="POST" action="{{ route('admin.sertifikat.simpan', $p) }}" enctype="multipart/form-data" class="flex flex-wrap items-center gap-2">
                            @csrf
                            <label for="sertifikat-{{ $p->id }}" class="relative inline-flex h-9 max-w-full cursor-pointer items-center gap-2 rounded-lg border border-garis bg-white px-3 text-sm font-semibold text-biru hover:bg-biru-muda">
                                <i class="bi bi-folder2-open"></i>
                                <span class="nama-berkas truncate">{{ $s?->file ? 'Pilih pengganti' : 'Pilih berkas sertifikat' }}</span>
                                <input id="sertifikat-{{ $p->id }}" type="file" name="file" accept=".pdf,.jpg,.jpeg,.png" required class="absolute inset-0 h-full w-full cursor-pointer opacity-0">
                            </label>
                            <x-tombol kecil>{{ $s?->file ? 'Simpan pengganti' : 'Unggah sertifikat' }}</x-tombol>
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
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">Tidak ada peserta pada daftar ini.</td></tr>
            @endforelse
        </tbody>
    </x-tabel>
</x-kartu>
<script>
    document.querySelectorAll('input[type="file"][name="file"]').forEach((input) => {
        input.addEventListener('change', () => {
            const nama = input.closest('label').querySelector('.nama-berkas');
            nama.textContent = input.files.length ? input.files[0].name : 'Pilih berkas sertifikat';
        });
    });
</script>
@endsection