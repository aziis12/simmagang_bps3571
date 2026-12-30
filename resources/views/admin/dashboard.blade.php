@extends('layouts.admin')

@section('judul', 'Dashboard')
@section('subjudul', 'Ringkasan peserta magang')

@push('gaya')
<style>
    .kartu-angka { --w: #0a6c9f; --m: #e6f4fb; transition: transform .2s, box-shadow .2s, border-color .2s; }
    .kartu-angka:hover { transform: translateY(-4px); box-shadow: 0 10px 24px rgb(7 72 109 / .12); }
    .kartu-angka[aria-pressed="true"] { border-color: var(--w); background: var(--m); box-shadow: 0 0 0 2px var(--w); }
    .ikon-angka { display: grid; place-items: center; width: 42px; height: 42px; border-radius: 14px; background: var(--m); color: var(--w); font-size: 20px; }
    .kartu-angka[aria-pressed="true"] .ikon-angka { background: var(--w); color: #fff; }

    .batang { transition: background-color .2s; }
    .batang:hover, .batang[aria-pressed="true"] { background: #e6f4fb; }
    .tumpuk { display: flex; flex-direction: column; justify-content: flex-end; height: 150px; max-width: 34px; margin: 6px auto; border-radius: 10px; background: #f1f6f9; overflow: hidden; }
    .tumpuk span { display: block; transform-origin: bottom; animation: naik .8s cubic-bezier(.22,1,.36,1) both; }

    .baris { transition: background-color .2s, transform .2s; animation: muncul .35s ease both; }
    .baris:hover { background: #f3f8fb; transform: translateX(4px); }

    @keyframes naik { from { transform: scaleY(0); } }
    @keyframes muncul { from { opacity: 0; transform: translateY(8px); } }
    @media (prefers-reduced-motion: reduce) {
        .tumpuk span, .baris { animation: none; }
        .kartu-angka:hover, .baris:hover { transform: none; }
    }
</style>
@endpush

@section('konten')
@php
    $tgl = fn ($t) => $t->locale('id')->translatedFormat('d M Y');
    $puncak = max(1, $grafik->max(fn ($g) => $g['diterima'] + $g['booking']));
    $namaDepan = $bulanDepan->locale('id')->translatedFormat('F Y');

    $kartu = [
        'aktif' => ['Aktif', 'people-fill', 'Sedang magang', '#15803d', '#dcfce7'],
        'booking' => ['Booking', 'bookmark-fill', $belumBerkas.' belum unggah berkas', '#b45309', '#fef3c7'],
        'hampir' => ['Hampir selesai', 'hourglass-split', 'Sampai bulan depan', '#6d28d9', '#ede9fe'],
        'tamat' => ['Sudah selesai', 'mortarboard-fill', 'Alumni magang', '#0a6c9f', '#e6f4fb'],
        'batal' => ['Dibatalkan', 'x-circle-fill', '3 bulan terakhir', '#b91c1c', '#fee2e2'],
    ];
@endphp

<div class="mb-4 flex flex-wrap items-center justify-between gap-3 rounded-3xl p-5 text-white"
    style="background: linear-gradient(120deg, #07486d, #0a6c9f 60%, #1493c4)">
    <div>
        <p class="text-sm" style="color:#cfeeff">Kebutuhan peserta {{ $namaDepan }}</p>
        <h2 class="text-2xl font-bold">{{ $butuh ? 'Masih butuh peserta' : 'Peserta sudah cukup' }}</h2>
        <p class="text-sm" style="color:#cfeeff">
            {{ $grafik[1]['diterima'] }} diterima, {{ $grafik[1]['booking'] }} booking
        </p>
    </div>

    <form method="POST" action="{{ route('admin.kebutuhan') }}">
        @csrf
        @method('PUT')
        <input type="hidden" name="bulan" value="{{ $bulanDepan->format('Y-m') }}">
        <input type="hidden" name="butuh" value="{{ $butuh ? 0 : 1 }}">
        <x-tombol gaya="putih">
            <i class="bi bi-arrow-repeat"></i> Tandai {{ $butuh ? 'cukup' : 'masih butuh' }}
        </x-tombol>
    </form>
</div>

<div class="mb-4 grid grid-cols-2 gap-3 md:grid-cols-5">
    @foreach ($kartu as $kunci => [$label, $ikon, $catatan, $warna, $muda])
        <button type="button" data-pilih="{{ $kunci }}" data-judul="{{ $label }}"
            class="kartu-angka cursor-pointer rounded-2xl border border-garis bg-white p-4 text-left {{ $loop->last ? 'col-span-2 md:col-span-1' : '' }}"
            style="--w: {{ $warna }}; --m: {{ $muda }}">
            <span class="ikon-angka"><i class="bi bi-{{ $ikon }}"></i></span>
            <strong class="mt-3 block text-3xl leading-none">{{ $jumlah[$kunci] }}</strong>
            <span class="mt-1 block text-sm font-bold">{{ $label }}</span>
            <small class="block text-xs text-abu">{{ $catatan }}</small>
        </button>
    @endforeach
</div>

<x-kartu judul="Peserta per bulan">
    <div class="flex gap-1 md:gap-3">
        @foreach ($grafik as $i => $g)
            <button type="button" data-pilih="bulan{{ $i }}"
                data-judul="Peserta {{ $g['bulan']->locale('id')->translatedFormat('F Y') }}"
                title="{{ $g['diterima'] }} diterima, {{ $g['booking'] }} booking"
                class="batang min-w-0 flex-1 cursor-pointer rounded-2xl py-2 text-center text-xs">
                <strong class="block text-base">{{ $g['diterima'] + $g['booking'] }}</strong>
                <span class="tumpuk">
                    <span style="background:#f59e0b;height:{{ round($g['booking'] / $puncak * 150) }}px"></span>
                    <span style="background:#0a6c9f;height:{{ round($g['diterima'] / $puncak * 150) }}px"></span>
                </span>
                <span class="font-semibold text-abu">{{ $g['bulan']->locale('id')->translatedFormat('M') }}</span>
            </button>
        @endforeach
    </div>
    <p class="mt-3 text-center text-xs text-abu">
        <i class="bi bi-circle-fill" style="color:#0a6c9f"></i> Diterima &nbsp;
        <i class="bi bi-circle-fill" style="color:#f59e0b"></i> Booking &nbsp;·&nbsp; Klik bulan untuk melihat nama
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
            class="baris flex items-center gap-3 rounded-xl border-t border-garis px-2 py-3 text-sm">
            <x-avatar :user="$p->user" ukuran="size-11" />
            <span class="min-w-0 flex-1">
                <strong class="block truncate">{{ $p->user->name }}</strong>
                <small class="block truncate text-abu">{{ $p->user->profil?->universitas }}</small>
                <small class="block"><i class="bi bi-calendar3"></i> {{ $tgl($p->tanggal_mulai) }} sampai {{ $tgl($p->tanggal_selesai) }}</small>
                @if ($p->status === 'booking' && $p->batas_berkas)
                    <small class="block text-amber-700">Belum unggah berkas, batas {{ $tgl($p->batas_berkas) }}</small>
                @elseif ($p->status === 'dibatalkan')
                    <small class="block text-red-700">{{ $p->alasan_batal }}</small>
                @endif
            </span>
            <x-status :jenis="$p->labelStatus()" />
            <i class="bi bi-chevron-right text-abu"></i>
        </a>
    @endforeach

    <div id="kosong" class="py-8 text-center text-sm text-abu" hidden>
        <i class="bi bi-inbox block text-4xl"></i>
        Tidak ada data.
    </div>
</x-kartu>

<script>
    (() => {
        const tombol = document.querySelectorAll('[data-pilih]');
        const baris = document.querySelectorAll('[data-grup]');
        const cari = document.getElementById('cari');
        let aktif = 'aktif';

        function tampil() {
            const kata = cari.value.trim().toLowerCase();
            let jumlah = 0;

            baris.forEach((el) => {
                const cocok = el.dataset.grup.split(' ').includes(aktif) && el.dataset.cari.includes(kata);
                el.style.display = cocok ? '' : 'none';
                if (cocok) el.style.animationDelay = Math.min(jumlah++ * 50, 400) + 'ms';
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