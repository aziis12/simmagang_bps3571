@extends('layouts.admin')

@section('judul', 'Kuesioner')
@section('subjudul', 'Pertanyaan penilaian untuk BPS dan pembimbing')

@section('konten')
@if ($daftar->where('aktif', true)->isEmpty())
    <x-catatan>Belum ada pertanyaan aktif. Mahasiswa belum bisa mengunduh sertifikat sebelum pertanyaan dibuat.</x-catatan>
@endif

<x-kartu judul="Tambah pertanyaan">
    <form method="POST" action="{{ route('admin.kuesioner.simpan') }}">
        @csrf
        <x-select label="Menilai" name="untuk">
            @foreach (\App\Models\Pertanyaan::UNTUK as $nilai => $label)
                <option value="{{ $nilai }}" @selected(old('untuk') === $nilai)>{{ $label }}</option>
            @endforeach
        </x-select>
        <x-select label="Bentuk jawaban" name="jenis">
            @foreach (\App\Models\Pertanyaan::JENIS as $nilai => $label)
                <option value="{{ $nilai }}" @selected(old('jenis') === $nilai)>{{ $label }}</option>
            @endforeach
        </x-select>
        <x-input label="Pertanyaan" type="text" name="teks" maxlength="255" value="{{ old('teks') }}" required />
        <x-tombol class="w-full md:w-auto">Tambah</x-tombol>
    </form>
</x-kartu>

<x-kartu :judul="'Daftar pertanyaan dan hasil ('.$daftar->count().')'">
    <p class="mb-3 text-xs text-abu">Jawaban ditampilkan tanpa nama mahasiswa.</p>

    @forelse ($daftar as $item)
        <div class="border-t border-garis py-3 first:border-0">
            <div class="flex items-start justify-between gap-2">
                <div class="min-w-0">
                    <strong class="block wrap-anywhere">{{ $item->teks }}</strong>
                    <small class="text-abu">{{ \App\Models\Pertanyaan::UNTUK[$item->untuk] }} · {{ \App\Models\Pertanyaan::JENIS[$item->jenis] }} · {{ $item->jawaban->count() }} jawaban</small>
                </div>
                <x-status :jenis="$item->aktif ? 'disetujui' : 'selesai'">{{ $item->aktif ? 'Aktif' : 'Nonaktif' }}</x-status>
            </div>

            @if ($item->jawaban->isNotEmpty())
                @php($kelompok = $item->untuk === 'pembimbing'
                    ? $item->jawaban->groupBy(fn ($j) => $j->pengajuan->pembimbing?->nama ?? 'Tanpa pembimbing')
                    : collect(['' => $item->jawaban]))

                @foreach ($kelompok as $nama => $jawaban)
                    <div class="mt-2 rounded-xl bg-latar px-3 py-2 text-sm">
                        @if ($nama)
                            <strong class="block">{{ $nama }}</strong>
                        @endif

                        @if ($item->jenis === 'nilai')
                            Rata-rata <strong>{{ number_format($jawaban->avg('nilai'), 1, ',', '.') }}</strong> dari 5
                        @else
                            @foreach ($jawaban->shuffle() as $j)
                                <p class="whitespace-pre-line wrap-anywhere">• {{ $j->isian }}</p>
                            @endforeach
                        @endif
                    </div>
                @endforeach
            @endif

            <div class="mt-2 flex flex-wrap gap-2">
                <form method="POST" action="{{ route('admin.kuesioner.ubah', $item) }}">
                    @csrf
                    @method('PUT')
                    <x-tombol gaya="garis" kecil>{{ $item->aktif ? 'Nonaktifkan' : 'Aktifkan' }}</x-tombol>
                </form>
                <form method="POST" action="{{ route('admin.kuesioner.hapus', $item) }}" onsubmit="return confirm('Hapus pertanyaan ini?')">
                    @csrf
                    @method('DELETE')
                    <x-tombol gaya="merah" kecil>Hapus</x-tombol>
                </form>
            </div>
        </div>
    @empty
        <p class="text-sm text-abu">Belum ada pertanyaan.</p>
    @endforelse
</x-kartu>
@endsection