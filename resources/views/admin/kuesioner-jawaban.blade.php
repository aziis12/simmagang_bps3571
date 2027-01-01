@extends('layouts.admin')

@section('judul', 'Kuesioner')
@section('subjudul', 'Hasil jawaban mahasiswa')

@section('konten')
<div class="mb-3 flex flex-wrap gap-2">
    <x-saring :href="route('admin.kuesioner')">Pertanyaan</x-saring>
    <x-saring :href="route('admin.kuesioner', ['lihat' => 'jawaban'])" :aktif="true">Hasil jawaban</x-saring>
</div>

@if ($dipilih)
    @php
        $miliknya = $jawaban->where('pengajuan_id', $dipilih->id)->keyBy('pertanyaan_id');
    @endphp

    <a href="{{ route('admin.kuesioner', ['lihat' => 'jawaban']) }}" class="mb-3 inline-block text-sm font-semibold text-biru hover:underline">
        <i class="bi bi-arrow-left"></i> Kembali ke daftar mahasiswa
    </a>

    <x-kartu>
        <strong class="block text-lg">{{ $dipilih->user->name }}</strong>
        <p class="text-sm text-abu">
            {{ $dipilih->user->profil?->universitas }}
            · Diisi {{ $tanggal->get($dipilih->id)?->translatedFormat('d F Y') ?? '-' }}
        </p>
    </x-kartu>

    @foreach ($daftar->whereIn('id', $miliknya->keys())->groupBy('aspek') as $aspek => $isi)
        <x-kartu :judul="$aspek">
            @foreach ($isi as $p)
                <div class="flex items-start justify-between gap-4 border-b border-garis py-2.5 text-sm last:border-0">
                    <div class="min-w-0">
                        <p class="wrap-anywhere">{{ $loop->iteration }}. {{ $p->teks }}</p>
                        @if ($p->jenis === 'uraian')
                            <p class="mt-1.5 rounded-xl bg-biru-muda px-3 py-2 whitespace-pre-line wrap-anywhere">{{ $miliknya[$p->id]->isian }}</p>
                        @endif
                    </div>
                    @if ($p->jenis === 'skala')
                        <strong class="flex-none">{{ $miliknya[$p->id]->nilai }} / 5</strong>
                    @elseif ($p->jenis === 'ya_tidak')
                        <strong class="flex-none">{{ $miliknya[$p->id]->isian }}</strong>
                    @endif
                </div>
            @endforeach
        </x-kartu>
    @endforeach
@else
    <x-cari />

    <x-kartu judul="Daftar mahasiswa yang sudah mengisi">
        <x-tabel>
            <thead>
                <tr><th>Nama</th><th>Diisi</th><th>Rata-rata</th><th>Integritas</th><th></th></tr>
            </thead>
            <tbody>
                @forelse ($peserta->sortByDesc(fn ($p) => $tanggal->get($p->id)) as $p)
                    @php
                        $miliknya = $jawaban->where('pengajuan_id', $p->id);
                        $nilai = $miliknya->whereNotNull('nilai');
                        $adaYa = $miliknya->contains('isian', 'Ya');
                    @endphp
                    <tr data-cari="{{ $p->user->name }} {{ $p->user->profil?->universitas }}">
                        <td><strong>{{ $p->user->name }}</strong><br><small class="text-abu">{{ $p->user->profil?->universitas }}</small></td>
                        <td>{{ $tanggal->get($p->id)?->translatedFormat('d M Y') ?? '-' }}</td>
                        <td>{{ $nilai->isEmpty() ? '-' : number_format($nilai->avg('nilai'), 2, ',', '.') }}</td>
                        <td>
                            @if ($adaYa)
                                <x-status jenis="ditolak">Menjawab Ya</x-status>
                            @else
                                <x-status jenis="disetujui">Aman</x-status>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.kuesioner', ['lihat' => 'jawaban', 'peserta' => $p->id]) }}" class="font-semibold text-biru hover:underline">Lihat</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5">Belum ada jawaban.</td></tr>
                @endforelse
            </tbody>
        </x-tabel>
    </x-kartu>

    @if ($jawaban->whereNotNull('nilai')->isNotEmpty())
        <x-kartu judul="Rata-rata per aspek">
            @foreach ($daftar->where('jenis', 'skala')->groupBy('aspek') as $aspek => $isi)
                @php
                    $nilai = $jawaban->whereIn('pertanyaan_id', $isi->pluck('id'))->whereNotNull('nilai');
                @endphp
                <div class="flex justify-between gap-3 border-b border-garis py-2 text-sm last:border-0">
                    <span>{{ $aspek }}</span>
                    <strong class="flex-none">{{ $nilai->isEmpty() ? '-' : number_format($nilai->avg('nilai'), 2, ',', '.') }}</strong>
                </div>
            @endforeach
        </x-kartu>
    @endif
@endif
@endsection