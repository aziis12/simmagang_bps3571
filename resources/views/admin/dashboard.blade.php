@extends('layouts.admin')

@section('judul', 'Dashboard')
@section('subjudul', 'Ringkasan peserta magang tahun '.$tahun)

@push('gaya')
<style>
    .kartu-angka { --w: #0a6c9f; --m: #e6f4fb; transition: background-color .2s, border-color .2s; }
    .kartu-angka[aria-pressed="true"] { border-color: var(--w); background: var(--m); box-shadow: 0 0 0 1px var(--w); }
    .ikon-angka { color: var(--w); }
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
        'menunggu' => ['Menunggu', 'clock-fill', '#c2410c', '#ffedd5'],
        'booking' => ['Booking', 'bookmark-fill', '#b45309', '#fef3c7'],
        'aktif' => ['Aktif', 'people-fill', '#15803d', '#dcfce7'],
        'hampir' => ['Hampir selesai', 'hourglass-split', '#6d28d9', '#ede9fe'],
        'tamat' => ['Selesai', 'mortarboard-fill', '#0a6c9f', '#e6f4fb'],
        'batal' => ['Dibatalkan', 'x-circle-fill', '#475569', '#f1f5f9'],
        'tolak' => ['Ditolak', 'slash-circle-fill', '#b91c1c', '#fee2e2'],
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

<div class="mb-3 grid grid-cols-2 gap-2 sm:grid-cols-4 xl:grid-cols-7">
    @foreach ($kartu as $kunci => [$label, $ikon, $warna, $muda])
        <button type="button" data-pilih="{{ $kunci }}" data-judul="{{ $label }}"
            class="kartu-angka min-w-0 cursor-pointer rounded-xl border border-garis bg-white px-3 py-2 text-left"
            style="--w: {{ $warna }}; --m: {{ $muda }}">
            <span class="flex items-center justify-between gap-2">
                <strong class="text-2xl leading-tight">{{ $jumlah[$kunci] }}</strong>
                <i class="ikon-angka bi bi-{{ $ikon }}"></i>
            </span>
            <span class="block truncate text-xs font-bold">{{ $label }}</span>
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

    @foreach ($daftar as $item)
        @php($p = $item->p)
        <a href="{{ route('admin.pengajuan.show', $p) }}" data-grup="{{ implode(' ', $item->grup) }}"
            data-cari="{{ mb_strtolower($p->user->name.' '.$p->user->profil?->universitas) }}"
            class="baris flex items-center gap-3 rounded-xl border-t border-garis px-2 py-2 text-sm">
            <x-avatar :user="$p->user" ukuran="size-9" />
            <span class="min-w-0 flex-1">
                <strong class="block truncate">{{ $p->user->name }}</strong>
                <small class="block truncate text-abu">{{ $p->user->profil?->universitas }}</small>
                <small class="block">{{ $tgl($p->tanggal_mulai) }} sampai {{ $tgl($p->tanggal_selesai) }}</small>
                @if ($p->status === 'booking' && $p->batas_berkas)
                    <small class="block text-amber-700">Belum unggah berkas, batas {{ $tgl($p->batas_berkas) }}</small>
                @elseif ($p->status === 'dibatalkan')
                    <small class="block text-red-700">{{ $p->alasan_batal }}</small>
                @elseif ($p->status === 'ditolak')
                    <small class="block text-red-700">{{ $p->catatan_admin }}</small>
                @endif
            </span>
            <x-status :jenis="$p->labelStatus()" />
        </a>
    @endforeach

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