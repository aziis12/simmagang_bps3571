@php
    $puncak = max(1, collect($grafik)->max(fn ($g) => $g['diterima'] + $g['booking']));
    $namaBulan = $dipilih->locale('id')->translatedFormat('F Y');
    $kolom = 'min-h-11 min-w-0 rounded-xl border border-garis bg-white px-3 py-2 text-base';
@endphp

<x-kartu judul="Peserta magang per bulan">
    <form method="GET" class="mb-3 flex flex-wrap items-end gap-2">
        <label class="flex-1 text-xs text-abu">Dari
            <input type="month" name="dari" value="{{ $dari->format('Y-m') }}" class="{{ $kolom }} block w-full">
        </label>
        <label class="flex-1 text-xs text-abu">Sampai
            <input type="month" name="sampai" value="{{ $sampai->format('Y-m') }}" class="{{ $kolom }} block w-full">
        </label>
        <input type="hidden" name="bulan" value="{{ $dipilih->format('Y-m') }}">
        <x-tombol>Tampilkan</x-tombol>
    </form>

    <div class="mb-4 grid grid-cols-3 gap-2">
        <x-statistik gaya="ubin" warna="hijau" label="Diterima" :angka="$total['diterima']" />
        <x-statistik gaya="ubin" warna="kuning" label="Booking" :angka="$total['booking']" />
        <x-statistik gaya="ubin" warna="biru" label="Menunggu" :angka="$total['menunggu']" />
    </div>

    <div class="mb-2 flex gap-4 text-xs text-abu">
        <span><i class="bi bi-square-fill text-green-600"></i> Diterima</span>
        <span><i class="bi bi-square-fill text-amber-500"></i> Booking</span>
    </div>

    <div class="overflow-x-auto">
        <div class="flex gap-2">
            @foreach ($grafik as $g)
                @php($kunci = $g['bulan']->format('Y-m'))
                <div class="min-w-20 flex-1 text-center text-xs">
                    <a href="{{ route('admin.dashboard', ['dari' => $dari->format('Y-m'), 'sampai' => $sampai->format('Y-m'), 'bulan' => $kunci]) }}"
                        title="Lihat daftar {{ $g['bulan']->locale('id')->translatedFormat('F Y') }}"
                        @class(['block rounded-lg p-1', 'bg-biru-muda' => $g['bulan']->isSameMonth($dipilih)])>
                        <strong class="block">{{ $g['diterima'] + $g['booking'] }} orang</strong>
                        <span class="flex h-32 flex-col justify-end px-3">
                            <span class="bg-amber-500" style="height: {{ $g['booking'] / $puncak * 100 }}%"></span>
                            <span class="bg-green-600" style="height: {{ $g['diterima'] / $puncak * 100 }}%"></span>
                        </span>
                        <span class="mt-1 block font-semibold">{{ $g['bulan']->locale('id')->translatedFormat('M Y') }}</span>
                        <span class="block text-abu">{{ $g['diterima'] }} terima, {{ $g['booking'] }} booking</span>
                    </a>

                    <form method="POST" action="{{ route('admin.kebutuhan') }}" class="mt-1.5">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="bulan" value="{{ $kunci }}">
                        <input type="hidden" name="butuh" value="{{ $g['butuh'] ? 0 : 1 }}">
                        <button title="Klik untuk mengubah" @class([
                            'w-full cursor-pointer rounded-lg px-1 py-1.5 font-bold',
                            'bg-amber-100 text-amber-800' => $g['butuh'],
                            'bg-green-100 text-green-800' => ! $g['butuh'],
                        ])>{{ $g['butuh'] ? 'Masih butuh' : 'Cukup' }}</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
    <p class="mt-2 text-xs text-abu">Klik batang untuk melihat nama. Klik label untuk mengubah "Masih butuh" atau "Cukup".</p>
</x-kartu>

<x-kartu :judul="'Pemagang '.$namaBulan">
    <p class="mb-2 text-sm text-abu">
        <strong class="text-teks">{{ $daftarBulan->count() }} orang</strong>,
        {{ $mulaiBulan }} mulai dan {{ $selesaiBulan }} selesai di bulan ini.
    </p>

    @forelse ($daftarBulan as $p)
        <a href="{{ route('admin.pengajuan.show', $p) }}" class="flex items-center gap-3 border-t border-garis py-3">
            <x-avatar :user="$p->user" ukuran="size-10" />
            <span class="min-w-0 flex-1 text-sm">
                <strong class="block truncate">{{ $p->user->name }}</strong>
                <small class="block truncate text-abu">{{ $p->user->profil?->universitas }}</small>
                <small class="block">{{ $p->tanggal_mulai->locale('id')->translatedFormat('d M Y') }} sampai {{ $p->tanggal_selesai->locale('id')->translatedFormat('d M Y') }}</small>
                @if ($p->nama_pembimbing)
                    <small class="block text-abu">Pembimbing: {{ $p->nama_pembimbing }}</small>
                @elseif ($p->batas_berkas && $p->status === 'booking')
                    <small class="block text-abu">Batas berkas: {{ $p->batas_berkas->locale('id')->translatedFormat('d M Y') }}</small>
                @endif
            </span>
            <x-status :jenis="$p->status === 'diterima' ? 'diterima' : 'booking'">{{ $p->status === 'diterima' ? 'Diterima' : 'Booking' }}</x-status>
        </a>
    @empty
        <p class="text-sm text-abu">Belum ada pemagang di bulan ini.</p>
    @endforelse
</x-kartu>