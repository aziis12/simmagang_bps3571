@props(['label', 'bantuan' => null])

<label class="mb-4 block text-sm font-bold">
    {{ $label }}

    @if ($bantuan)
        <span class="mt-0.5 block font-normal text-abu">{{ $bantuan }}</span>
    @endif

    <textarea {{ $attributes->class('mt-1.5 block w-full resize-y rounded-xl border border-garis bg-white px-3 py-2.5 text-base font-normal focus:border-biru focus:outline-3 focus:outline-biru-muda') }}>{{ $slot }}</textarea>
</label>