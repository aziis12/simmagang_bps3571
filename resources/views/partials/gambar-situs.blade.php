@php
    $url = \App\Models\Situs::gambar($kunci);
    [$nama, $saran] = \App\Models\Situs::GAMBAR[$kunci];
@endphp

<div class="mt-4 border-t border-garis pt-4">
    <strong class="text-sm">{{ $nama }}</strong>
    <p class="text-sm text-abu">{{ $saran }}</p>

    <div class="mt-3 grid h-32 w-full max-w-xs place-items-center overflow-hidden rounded-xl border border-garis bg-biru-muda">
        @if ($url)
            <img src="{{ $url }}" alt="{{ $nama }}" class="size-full object-cover">
        @else
            <i class="bi bi-image text-3xl text-abu"></i>
        @endif
    </div>

    <form method="POST" action="{{ route('admin.tampilan.unggah', $kunci) }}" enctype="multipart/form-data" class="mt-3">
        @csrf
        @method('PUT')
        <input type="file" name="gambar" accept="image/jpeg,image/png,image/webp" aria-label="Pilih {{ $nama }}" required
            class="block w-full max-w-full rounded-xl border border-dashed border-garis bg-latar p-2 text-sm file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-biru file:px-3 file:py-2 file:font-semibold file:text-white">
        <x-tombol kecil class="mt-2">Unggah</x-tombol>
    </form>

    @if ($url)
        <form method="POST" action="{{ route('admin.tampilan.hapus', $kunci) }}" class="mt-2"
            onsubmit="return confirm('Kembalikan ke bawaan?')">
            @csrf
            @method('DELETE')
            <x-tombol gaya="merah" kecil>Hapus gambar</x-tombol>
        </form>
    @else
        <p class="mt-2 text-sm text-abu">Belum ada gambar, memakai tampilan bawaan.</p>
    @endif
</div>