@php($pesanBaru = \App\Models\Pesan::ringkasanBaru(auth()->user()))

<a data-pesan-masuk href="{{ $pesanBaru['link'] ?? '#' }}" @if (! $pesanBaru) hidden @endif
    class="-mx-4 flex items-center gap-2 bg-amber-100 px-4 py-2.5 text-sm font-semibold text-amber-900 md:-mx-8 md:px-8 [&[hidden]]:hidden">
    <i class="bi bi-envelope-fill"></i>
    <span data-pesan-teks class="min-w-0 flex-1">{{ $pesanBaru['teks'] ?? '' }}</span>
    <span class="flex-none underline">Lihat</span>
</a>