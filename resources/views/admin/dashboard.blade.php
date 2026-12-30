@extends('layouts.admin')

@section('judul', 'Dashboard')
@section('subjudul', 'Ringkasan peserta magang tahun '.$tahun)

@push('gaya')
<style>
    .kartu-angka { --w: #0a6c9f; --m: #e6f4fb; min-height: 96px; transition: background-color .2s, border-color .2s; }
    .kartu-angka[aria-pressed="true"] { border-color: var(--w); background: var(--m); box-shadow: 0 0 0 1px var(--w); }
    .ikon-angka { color: var(--w); background: var(--m); }
    .batang { transition: background-color .2s; }
    .batang:hover, .batang[aria-pressed="true"] { background: #e6f4fb; }
    .tumpuk { display: flex; flex-direction: column; justify-content: flex-end; height: 100px; max-width: 28px; margin: 4px auto; border-radius: 8px; background: #f1f6f9; overflow: hidden; }
    .tumpuk span { display: block; }
    .baris { transition: background-color .2s; }
    .baris:hover { background: #f3f8fb; }
</style>
@endpush

@section('konten')
@php
    $tgl = fn ($t) => $t->locale('id')->translatedFormat('d M Y');
    $puncak = max(1, $grafik->max(fn ($g) => $g['diterima'] + $g['booking']));
    $namaDepan = $bulanDepan->locale('id')->translatedFormat('F Y');

    $kartu = [
        'menunggu' => ['Menunggu', 'Pengajuan perlu ditinjau', 'clock-fill', '#c2410c', '#ffedd5'],
        'booking' => ['Booking', 'Menunggu berkas / mulai', 'bookmark-fill', '#b45309', '#fef3c7'],
        'aktif' => ['Aktif', 'Sedang menjalani magang', 'people-fill', '#15803d', '#dcfce7'],
        'hampir' => ['Hampir selesai', 'Masa magang segera berakhir', 'hourglass-split', '#6d28d9', '#ede9fe'],
        'tamat' => ['Selesai', 'Masa magang telah berakhir', 'mortarboard-fill', '#0a6c9f', '#e6f4fb'],
        'batal' => ['Dibatalkan', 'Dibatalkan atau kedaluwarsa', 'x-circle-fill', '#475569', '#f1f5f9'],
        'tolak' => ['Ditolak', 'Pengajuan tidak diterima', 'slash-circle-fill', '#b91c1c', '#fee2e2'],
    ];
@endphp

<div class="mb-3 flex flex-wrap items-center justify-between gap-2 rounded-2xl bg-biru-tua px-4 py-3 text-white">
    <div>
        <strong class="block">{{ $butuh ? 'Masih butuh peserta' : 'Peserta sudah cukup' }}</strong>
        <small class="text-sky-100">{{ $namaDepan }}: {{ $diterimaDepan }} diterima, {{ $bookingDepan }} booking</small>
    </div>
    <form method="POST" action="{{ route('admin.kebutuhan') }}">
        @csrf
        @method('PUT')
        <input type="hidden" name="bulan" value="{{ $bulanDepan->format('Y-m') }}">
        <input type="hidden" name="butuh" value="{{ $butuh ? 0 : 1 }}">
        <x-tombol gaya="putih" kecil>Tandai {{ $butuh ? 'cukup' : 'masih butuh' }}</x-tombol>
    </form>
</div>

<div class="mb-3 flex items-center justify-center gap-3">
    <x-tombol gaya="garis" kecil :href="route('admin.dashboard', ['tahun' => $tahun - 1])" aria-label="Tahun sebelumnya"><i class="bi bi-chevron-left"></i></x-tombol>
    <strong>Tahun {{ $tahun }}</strong>
    <x-tombol gaya="garis" kecil :href="route('admin.dashboard', ['tahun' => $tahun + 1])" aria-label="Tahun berikutnya"><i class="bi bi-chevron-right"></i></x-tombol>
</div>

<div class="mb-3 grid grid-cols-2 gap-2 sm:grid-cols-3 xl:grid-cols-7">
    @foreach ($kartu as $kunci => [$label, $keterangan, $ikon, $warna, $muda])
        <button type="button" data-pilih="{{ $kunci }}" data-judul="{{ $label }}"
            class="kartu-angka flex min-w-0 cursor-pointer items-start justify-between gap-2 rounded-2xl border border-garis bg-white px-3 py-3 text-left shadow-sm"
            style="--w: {{ $warna }}; --m: {{ $muda }}">
            <span class="min-w-0">
                <strong class="block text-2xl leading-tight">{{ $jumlah[$kunci] }}</strong>
                <span class="mt-1 block text-sm font-bold">{{ $label }}</span>
                <small class="mt-0.5 block text-[11px] leading-tight text-abu">{{ $keterangan }}</small>
            </span>
            <span class="ikon-angka grid size-9 flex-none place-items-center rounded-xl text-base">
                <i class="bi bi-{{ $ikon }}"></i>
            </span>
        </button>
    @endforeach
</div>

<x-kartu :judul="'Peserta per bulan, tahun '.$tahun">
    <div class="grid grid-cols-6 gap-1 md:grid-cols-12">
        @foreach ($grafik as $i => $g)
            <button type="button" data-pilih="bulan{{ $i }}"
                data-judul="Peserta {{ $g['bulan']->locale('id')->translatedFormat('F Y') }}"
                title="{{ $g['diterima'] }} diterima, {{ $g['booking'] }} booking"
                class="batang min-w-0 cursor-pointer rounded-xl py-1 text-center text-xs">
                <strong class="block">{{ $g['diterima'] + $g['booking'] }}</strong>
                <span class="tumpuk">
                    <span style="background:#f59e0b;height:{{ round($g['booking'] / $puncak * 100) }}px"></span>
                    <span style="background:#0a6c9f;height:{{ round($g['diterima'] / $puncak * 100) }}px"></span>
                </span>
                <span class="font-semibold text-abu">{{ $g['bulan']->locale('id')->translatedFormat('M') }}</span>
            </button>
        @endforeach
    </div>
    <p class="mt-2 text-center text-xs text-abu">
        <i class="bi bi-circle-fill" style="color:#0a6c9f"></i> Diterima &nbsp;
        <i class="bi bi-circle-fill" style="color:#f59e0b"></i> Booking &nbsp; Klik bulan untuk melihat nama
    </p>
</x-kartu>

<x-kartu>
    <div class="mb-2 flex flex-wrap items-center justify-between gap-2">
        <h3 id="judul-daftar" class="text-base font-bold"></h3>
        <input type="search" id="cari" placeholder="Cari nama atau kampus" aria-label="Cari nama atau kampus"
            class="w-full rounded-full border border-garis bg-latar px-4 py-2 md:w-64">
    </div>

    <x-tabel>
        <thead>
            <tr><th>Mahasiswa / Sekolah atau Universitas</th><th>Periode</th><th>Status</th></tr>
        </thead>
        <tbody>
            @foreach ($daftar as $item)
                @php($p = $item->p)
                <tr class="baris" data-grup="{{ implode(' ', $item->grup) }}"
                    data-cari="{{ mb_strtolower($p->user->name.' '.$p->user->profil?->universitas) }}">
                    <td>
                        <a href="{{ route('admin.pengajuan.show', $p) }}" class="font-bold text-biru hover:underline">{{ $p->user->name }}</a>
                        <small class="block text-abu">{{ $p->user->profil?->universitas ?: 'Sekolah/universitas belum diisi' }}</small>
                    </td>
                    <td class="whitespace-nowrap">{{ $tgl($p->tanggal_mulai) }} – {{ $tgl($p->tanggal_selesai) }}</td>
                    <td>
                        <x-status :jenis="$p->labelStatus()" />
                        @if ($p->status === 'booking' && $p->batas_berkas)
                            <small class="mt-1 block text-amber-700">Belum unggah berkas, batas {{ $tgl($p->batas_berkas) }}</small>
                        @elseif ($p->status === 'dibatalkan')
                            <small class="mt-1 block text-red-700">{{ $p->alasan_batal }}</small>
                        @elseif ($p->status === 'ditolak')
                            <small class="mt-1 block text-red-700">{{ $p->catatan_admin }}</small>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </x-tabel>

    <p id="kosong" class="py-6 text-center text-sm text-abu" hidden>Tidak ada data.</p>
</x-kartu>

<script>
    (() => {
        const tombol = document.querySelectorAll('[data-pilih]');
        const baris = document.querySelectorAll('[data-grup]');
        const cari = document.getElementById('cari');
        let aktif = 'menunggu';

        function tampil() {
            const kata = cari.value.trim().toLowerCase();
            let jumlah = 0;

            baris.forEach((el) => {
                const cocok = el.dataset.grup.split(' ').includes(aktif) && el.dataset.cari.includes(kata);
                el.style.display = cocok ? '' : 'none';
                if (cocok) jumlah++;
            });

            tombol.forEach((t) => {
                const dipilih = t.dataset.pilih === aktif;
                t.setAttribute('aria-pressed', dipilih);
                if (dipilih) document.getElementById('judul-daftar').textContent = t.dataset.judul + ' (' + jumlah + ')';
            });

            document.getElementById('kosong').hidden = jumlah > 0;
        }

        tombol.forEach((t) => t.addEventListener('click', () => {
            aktif = t.dataset.pilih;
            tampil();
        }));

        cari.addEventListener('input', tampil);
        tampil();
    })();
</script>
@endsection