@php
    $terisi = $periode->jumlahTerisi();
    $sisa = $periode->sisaKuota();
@endphp

<x-kartu judul="Kuota Magang">
    @if ($periode->kuota === null)
        <p class="text-abu">
            Peserta magang aktif saat ini: <strong class="text-teks">{{ $terisi }}</strong>.
            Kuota belum dibatasi, pengajuan tetap dibuka.
        </p>
    @else
        <div class="mt-3 grid grid-cols-3 gap-3 text-center">
            @foreach (['Kuota' => $periode->kuota, 'Peserta aktif' => $terisi, 'Sisa kuota' => $sisa] as $nama => $angka)
                <div class="rounded-xl bg-biru-muda p-3.5">
                    <small class="block text-abu">{{ $nama }}</small>
                    <strong class="text-2xl text-biru-tua">{{ $angka }}</strong>
                </div>
            @endforeach
        </div>

        @if ($sisa === 0)
            <x-catatan :merah="true">Kuota magang sudah penuh. Pengajuan baru belum bisa dikirim.</x-catatan>
        @endif
    @endif
</x-kartu>