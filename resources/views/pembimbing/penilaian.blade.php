@extends($layout ?? 'layouts.pembimbing')

@section('judul', $judul ?? 'Penilaian bulanan')
@section('subjudul', $subjudul ?? $periode?->nama ?? 'Rekap nilai anak didik berdasarkan periode magang')

@push('gaya')
<style>
    .rekap-penilaian [data-nilai-cell]:empty::before { content: attr(data-placeholder); color: #64748b; font-size: 0.75rem; font-weight: 500; }
    .rekap-penilaian [data-nilai-cell][data-editing="true"]:empty::before { content: none; }
    .rekap-penilaian [data-nilai-cell][aria-busy="true"] { opacity: 0.55; }
    .rekap-penilaian [data-nilai-cell] { min-width: 5.5rem; height: 2.75rem; vertical-align: middle; transition: background-color 150ms, box-shadow 150ms, opacity 150ms; }
    .rekap-penilaian table { border-collapse: separate; border-spacing: 0; }
    .rekap-penilaian .kolom-beku { position: sticky; left: 0; }
    .rekap-penilaian tbody .kolom-beku { z-index: 2; background: #fff; box-shadow: 3px 0 5px -4px rgba(15, 23, 42, .45); }
    .rekap-penilaian thead .kolom-beku { z-index: 4; background: #eff6ff; }
    .rekap-penilaian { cursor: grab; }
    .rekap-penilaian.sedang-geser { cursor: grabbing; user-select: none; }
    .rekap-penilaian.sedang-geser * { user-select: none; }
</style>
@endpush

@section('konten')
@if (in_array($mode ?? 'pembimbing', ['admin', 'pembimbing']))
    <div class="mb-3 flex flex-wrap gap-2">
        <x-saring :href="route($routePenilaian, $periode ? ['periode' => $periode->id] : [])" :aktif="! ($arsip ?? false)">Peserta berjalan</x-saring>
        <x-saring :href="route($routePenilaian, array_filter(['periode' => $periode?->id, 'arsip' => 1]))" :aktif="$arsip ?? false">Sudah selesai magang</x-saring>
    </div>
@endif

<div class="mb-4 flex flex-wrap items-end justify-between gap-3">
    @if (($mode ?? 'pembimbing') !== 'mahasiswa')
        <form method="GET" action="{{ route($routePenilaian ?? 'pembimbing.penilaian') }}" class="flex flex-wrap items-end gap-2">
            @if ($arsip ?? false)
                <input type="hidden" name="arsip" value="1">
            @endif
            <x-select label="Periode Magang" name="periode" class="w-64">
                @foreach ($periodePilihan as $opsi)
                    <option value="{{ $opsi->id }}" @selected($opsi->id === $periode?->id)>{{ $opsi->nama }}</option>
                @endforeach
            </x-select>
            <x-tombol gaya="garis">Tampilkan</x-tombol>
        </form>
    @endif

    @if ($periode && ($bisaUnduh ?? false))
        <x-tombol :href="route($routePenilaian, ['periode' => $periode->id, 'unduh' => 1])">
            <i class="bi bi-download"></i> Unduh rekap
        </x-tombol>
    @endif

    @if (($mode ?? 'pembimbing') === 'mahasiswa')
        <x-tombol gaya="garis" :href="route('mahasiswa.penilaian-akhir')">
            <i class="bi bi-award"></i> Penilaian akhir
        </x-tombol>
    @endif
</div>

@if ($periode)
    <div class="mb-2 flex flex-wrap items-center justify-between gap-2 text-xs text-abu">
        <p>
            @if (($mode ?? 'pembimbing') === 'mahasiswa')
                Rekap pribadi · {{ $bulanList->count() }} bulan
            @else
                {{ $peserta->count() }} mahasiswa · {{ $bulanList->count() }} bulan
            @endif
        </p>
        <p>
            @if (($mode ?? 'pembimbing') === 'pembimbing' && ! ($arsip ?? false))
                Klik nilai untuk mengisi, Enter untuk menyimpan, kosongkan lalu Enter untuk menghapus.
            @elseif (($mode ?? 'pembimbing') === 'pembimbing')
                Arsip peserta selesai magang · hanya dapat dilihat.
            @else
                Rekap hanya dapat dilihat. Klik nama mahasiswa untuk membuka logbook.
            @endif
            Tahan tombol kiri mouse lalu geser untuk melihat bulan lainnya.
        </p>
    </div>

    <div class="rekap-penilaian max-w-full overflow-x-auto rounded-lg border border-garis bg-white">
        <table class="w-max min-w-full text-center text-sm">
            <thead class="bg-blue-50 text-blue-900">
                <tr>
                    <th class="kolom-beku min-w-52 border-b border-r border-garis px-3 py-3 text-left font-semibold">Mahasiswa</th>
                    <th class="min-w-40 border-b border-garis px-3 py-3 text-left font-semibold">Masa magang</th>
                    @foreach ($bulanList as $bulan)
                        <th class="min-w-28 whitespace-nowrap border-b border-l border-garis px-3 py-3 font-semibold">
                            {{ $bulan['nama'] }}
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @forelse ($peserta as $baris)
                    <tr id="mahasiswa-{{ $baris['pengajuan']->id }}" class="group">
                        <th scope="row" class="kolom-beku min-w-52 border-b border-r border-garis px-3 py-3 text-left group-hover:bg-blue-50">
                            @php
                                $modeTampilan = $mode ?? 'pembimbing';
                                $tautanLogbook = match ($modeTampilan) {
                                    'admin' => route('admin.logbook.peserta', $baris['pengajuan']),
                                    'mahasiswa' => route('mahasiswa.logbook'),
                                    default => route('pembimbing.peserta', $baris['pengajuan']),
                                };
                            @endphp
                            @if ($modeTampilan !== 'pembimbing' || $baris['dapat_dibuka'])
                                <a href="{{ $tautanLogbook }}" class="block font-semibold text-biru hover:underline">
                                    {{ $baris['nama'] }}
                                </a>
                            @else
                                <strong class="block">{{ $baris['nama'] }}</strong>
                            @endif
                            @if ($baris['universitas'])
                                <small class="block text-xs font-normal text-abu">{{ $baris['universitas'] }}</small>
                            @endif
                            @if ($baris['pengajuan']->selesai())
                                <small class="block text-xs font-normal text-abu">Selesai magang</small>
                            @endif
                        </th>
                        <td class="whitespace-nowrap border-b border-garis px-3 py-3 text-left text-xs text-abu">
                            {{ $baris['mulai']->locale('id')->translatedFormat('d M Y') }} – {{ $baris['selesai']->locale('id')->translatedFormat('d M Y') }}
                        </td>
                        @foreach ($baris['bulan'] as $teks => $sel)
                            @php
                                $status = match ($sel['status']) {
                                    'dinilai' => 'Sudah dinilai',
                                    'belum' => 'Belum diisi',
                                    'mendatang' => 'Belum waktunya dinilai',
                                    'belum_mulai' => 'Mahasiswa belum mulai magang',
                                    default => 'Di luar periode magang',
                                };
                                $formKey = $baris['pengajuan']->id.'_'.str_replace('-', '', $teks);
                                $bisaEdit = ! ($bacaSaja ?? false)
                                    && in_array($sel['status'], ['dinilai', 'belum'])
                                    && $baris['dapat_dibuka'];
                            @endphp
                            <td
                                @class([
                                    'min-w-28 border-b border-l border-garis p-2 align-middle',
                                    'bg-slate-100 text-slate-500' => $sel['status'] === 'di_luar_periode',
                                    'bg-green-100 text-green-900' => $sel['status'] === 'dinilai',
                                    'bg-amber-100 text-amber-900' => $sel['status'] === 'belum',
                                    'border-blue-200 bg-blue-50' => in_array($sel['status'], ['mendatang', 'belum_mulai']),
                                    'cursor-cell font-semibold outline-none hover:ring-2 hover:ring-biru focus:ring-2 focus:ring-biru' => $bisaEdit,
                                ])
                                @if ($bisaEdit)
                                    contenteditable="true"
                                    role="textbox"
                                    aria-label="Nilai {{ $baris['nama'] }} {{ $bulanList->firstWhere('teks', $teks)['nama'] }}"
                                    aria-multiline="false"
                                    inputmode="numeric"
                                    spellcheck="false"
                                    tabindex="0"
                                    data-nilai-cell
                                    data-editing="false"
                                    data-nilai="{{ $sel['nilai'] ?? '' }}"
                                    data-placeholder="{{ $sel['status'] === 'belum' ? 'Belum diisi' : '—' }}"
                                    data-bulan="{{ $teks }}"
                                    data-field="nilai_{{ $formKey }}"
                                    data-url="{{ route('pembimbing.nilai', $baris['pengajuan']) }}"
                                    data-hapus-url="{{ route('pembimbing.nilai.hapus', $baris['pengajuan']) }}"
                                    data-status="{{ $sel['status'] }}"
                                    data-status-text="{{ $status }}"
                                    data-mahasiswa="{{ $baris['nama'] }}"
                                    data-bulan-nama="{{ $bulanList->firstWhere('teks', $teks)['nama'] }}"
                                @endif
                            >
                                @if ($sel['status'] === 'di_luar_periode')
                                    <span class="sr-only">{{ $status }}</span>
                                @elseif ($sel['status'] === 'dinilai')
                                    {{ $sel['nilai'] }}
                                @elseif ($sel['status'] === 'belum')
                                    <span class="pointer-events-none text-xs font-medium text-amber-900">Belum diisi</span>
                                @else
                                    <span class="mx-auto block w-fit rounded-full bg-blue-100 px-2.5 py-1 text-[11px] font-semibold text-blue-800" title="{{ $status }}">
                                        {{ $sel['status'] === 'belum_mulai' ? 'Nanti' : 'Belum waktunya' }}
                                    </span>
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $bulanList->count() + 2 }}" class="p-6 text-center text-abu">Belum ada mahasiswa pada periode magang ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3 flex flex-wrap gap-x-4 gap-y-2 text-xs text-abu" aria-label="Keterangan warna rekap">
        <span><i class="mr-1 inline-block h-3 w-3 rounded-sm bg-green-200"></i>Sudah dinilai</span>
        <span><i class="mr-1 inline-block h-3 w-3 rounded-sm bg-amber-200"></i>Belum diisi</span>
        <span><i class="mr-1 inline-block h-3 w-3 rounded-sm bg-blue-200"></i>Belum waktunya / belum mulai</span>
        <span><i class="mr-1 inline-block h-3 w-3 rounded-sm bg-slate-300"></i>Di luar masa magang</span>
    </div>
@else
    <div class="rounded-2xl border border-dashed border-garis bg-white p-8 text-center">
        <i class="bi bi-calendar-x mb-2 block text-3xl text-abu"></i>
        <strong class="block">Belum ada periode magang</strong>
        <p class="mt-1 text-sm text-abu">Data mahasiswa dan periode magang akan muncul di sini setelah tersedia.</p>
    </div>
@endif

@endsection
