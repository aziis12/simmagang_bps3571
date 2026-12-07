@php
    $url = \App\Models\Situs::gambar($kunci);
    [$nama, $saran] = \App\Models\Situs::GAMBAR[$kunci];
@endphp

<div class="mt-5 border-t border-garis pt-5">
    <strong>{{ $nama }}</strong>
    <p class="text-sm text-abu">{{ $saran }}</p>

    <div class="mt-3 flex flex-wrap items-start gap-4">
        <div class="grid h-28 w-44 flex-none place-items-center overflow-hidden rounded-xl border border-garis bg-biru-muda">
            @if ($url)
                <img src="{{ $url }}" alt="{{ $nama }}" class="size-full object-cover">
            @else
                <i class="bi bi-image text-3xl text-abu"></i>
            @endif
        </div>

        <div class="min-w-0 flex-1 basis-64">
            <form method="POST" action="{{ route('admin.tampilan.unggah', $kunci) }}" enctype="multipart/form-data" class="flex flex-wrap items-center gap-2">
                @csrf
                @method('PUT')
                <input type="file" name="gambar" accept="image/jpeg,image/png,image/webp" aria-label="Pilih {{ $nama }}" required
                    class="block max-w-full text-sm file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-biru-muda file:px-3 file:py-1.5 file:font-semibold file:text-biru">
                <x-tombol kecil>Unggah</x-tombol>
            </form>

            @if ($url)
                <form method="POST" action="{{ route('admin.tampilan.hapus', $kunci) }}" class="mt-2"
                    onsubmit="return confirm('Kembalikan ke bawaan?')">
                    @csrf
                    @method('DELETE')
                    <x-tombol gaya="merah" kecil>Hapus Gambar</x-tombol>
                </form>
            @else
                <p class="mt-2 text-sm text-abu">Belum ada gambar, memakai tampilan bawaan.</p>
            @endif
        </div>
    </div>
</div>