@props(['label', 'bantuan' => null])

@php($gaya = 'block min-h-12 w-full rounded-xl border border-garis bg-white px-3.5 py-2.5 text-base font-normal placeholder:text-abu/70 focus:border-biru focus:outline-3 focus:outline-biru-muda disabled:bg-latar')

<label class="mb-3.5 block text-sm font-semibold">
    {{ $label }}

    @if ($bantuan)
        <span class="mt-0.5 block font-normal text-abu">{{ $bantuan }}</span>
    @endif

    @if ($attributes->get('type') === 'password')
        <span class="relative mt-1.5 block">
            <input {{ $attributes->merge(['class' => $gaya.' pr-12']) }}>
            <button type="button" aria-label="Lihat password" class="absolute inset-y-0 right-0 w-12 cursor-pointer text-lg text-abu"
                onclick="const kotak = this.previousElementSibling; const lihat = kotak.type === 'password'; kotak.type = lihat ? 'text' : 'password'; this.firstElementChild.className = lihat ? 'bi bi-eye-slash' : 'bi bi-eye';">
                <i class="bi bi-eye"></i>
            </button>
        </span>
    @else
        <input {{ $attributes->merge(['class' => 'mt-1.5 '.$gaya]) }}>
    @endif
</label>