@extends('layouts.admin')

@section('judul', 'Sertifikat')
@section('subjudul', 'Unggah hasil scan sertifikat peserta')

@section('konten')
<div class="mb-3 flex flex-wrap gap-2">
    @foreach (['perlu' => 'Perlu dibuat ('.$perlu->count().')', 'sudah' => 'Sudah diunggah', 'semua' => 'Semua peserta'] as $kunci => $label)
        <x-saring :href="route('admin.sertifikat', ['lihat' => $kunci])" :aktif="$lihat === $kunci">{{ $label }}</x-saring>
    @endforeach
</div>

<x-kartu>
    @forelse ($daftar as $p)
        @php($s = $sertifikat->get($p->id))
        <div class="border-t border-garis py-4 first:border-0 first:pt-0 last:pb-0">
            <div class="flex items-center gap-3">
                <x-avatar :user="$p->user" ukuran="size-11" />
                <div class="min-w-0 flex-1">
                    <strong class="block truncate">{{ $p->user->name }}</strong>
                    <small class="block truncate text-abu">{{ $p->user->profil?->universitas }}</small>
                    <small class="block text-abu">Selesai {{ $p->tanggal_selesai->translatedFormat('d M Y') }}</small>
                </div>
                @if ($s?->file)
                    <x-status jenis="disetujui">Sudah diunggah</x-status>
                @elseif ($perlu->contains($p->id))
                    <x-status jenis="menunggu">Perlu dibuat</x-status>
                @else
                    <x-status jenis="selesai">Belum ada</x-status>
                @endif
            </div>

            <small class="mt-1 block text-abu">Kuesioner: {{ $s?->kuesioner_pada ? 'sudah diisi' : 'belum diisi' }}</small>

            <form method="POST" action="{{ route('admin.sertifikat.simpan', $p) }}" enctype="multipart/form-data" class="mt-2">
                @csrf
                <x-berkas :label="$s?->file ? 'Ganti sertifikat' : 'File sertifikat'" bantuan="PDF, JPG, atau PNG, paling besar 2 MB."
                    name="file" :id="'sertifikat-'.$p->id" accept=".pdf,.jpg,.jpeg,.png" required />
                <x-tombol kecil><i class="bi bi-upload"></i> Unggah</x-tombol>
            </form>

            @if ($s?->file)
                <div class="mt-2 flex flex-wrap gap-2">
                    <x-tombol gaya="garis" kecil :href="route('admin.sertifikat.unduh', $p)" target="_blank">Lihat</x-tombol>
                    <form method="POST" action="{{ route('admin.sertifikat.hapus', $p) }}" onsubmit="return confirm('Hapus sertifikat ini?')">
                        @csrf
                        @method('DELETE')
                        <x-tombol gaya="merah" kecil>Hapus</x-tombol>
                    </form>
                </div>
            @endif
        </div>
    @empty
        <p class="text-sm text-abu">Tidak ada peserta pada daftar ini.</p>
    @endforelse
</x-kartu>
@endsection