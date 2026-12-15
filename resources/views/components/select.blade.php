@props(['label'])

<label class="mb-3.5 block text-sm font-semibold">
    {{ $label }}
    <select {{ $attributes->class('mt-1.5 block min-h-12 w-full rounded-xl border border-garis bg-white px-3.5 py-2.5 text-base font-normal focus:border-biru focus:outline-3 focus:outline-biru-muda') }}>
        {{ $slot }}
    </select>
</label>