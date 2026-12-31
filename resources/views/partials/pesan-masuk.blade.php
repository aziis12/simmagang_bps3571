@php($pesanBaru = \App\Models\Pesan::ringkasanBaru(auth()->user()))

<div data-pesan-masuk @if (! $pesanBaru) hidden @endif
    class="-mx-4 flex items-center gap-2 bg-amber-100 px-4 py-2.5 text-sm font-semibold text-amber-900 md:-mx-8 md:px-8 [&[hidden]]:hidden">
    <i class="bi bi-envelope-fill"></i>
    <span data-pesan-teks class="min-w-0 flex-1">{{ $pesanBaru['teks'] ?? '' }}</span>
    <a data-link-pesan href="{{ $pesanBaru['link'] ?? '#' }}" class="flex-none underline">Lihat</a>
    <button type="button" data-tutup-pesan aria-label="Tutup pemberitahuan pesan"
        class="grid size-8 flex-none place-items-center rounded-lg hover:bg-amber-200">
        <i class="bi bi-x-lg"></i>
    </button>
</div>