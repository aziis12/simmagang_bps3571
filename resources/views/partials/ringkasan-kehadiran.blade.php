<div class="grid grid-cols-2 gap-3 md:grid-cols-4">
    <x-statistik gaya="ubin" warna="hijau" label="Hadir" :angka="$ringkasan['hadir']" />
    <x-statistik gaya="ubin" warna="kuning" label="Terlambat masuk" :angka="$ringkasan['terlambat']" />
    <x-statistik gaya="ubin" warna="biru" label="Sakit / Izin" :angka="$ringkasan['izin']" />
    <x-statistik gaya="ubin" warna="merah" label="Alpa" :angka="$ringkasan['alpa']" />
</div>