@props(['pengajuan', 'tombol' => false])

<div class="mb-3 flex gap-3 rounded-2xl border-2 border-biru bg-biru-muda p-4 text-biru-tua">
    <i class="bi bi-patch-check-fill text-3xl"></i>
    <div class="min-w-0 flex-1">
        <strong class="block text-lg leading-tight">Kamu dinyatakan lolos seleksi!</strong>
        <p class="mt-1 text-sm">
            Silakan unggah berkas yang diperlukan paling lambat
            <strong>{{ $pengajuan->batas_berkas?->translatedFormat('d F Y') }}</strong>.
        </p>

        @if ($tombol)
            <x-tombol class="mt-3" :href="route('mahasiswa.pengajuan.index')">Unggah berkas</x-tombol>
        @endif
    </div>
</div>