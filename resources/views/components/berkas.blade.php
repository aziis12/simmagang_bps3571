@props(['label', 'bantuan' => null, 'jenis' => null, 'nama' => null])

@php($id = $attributes->get('id', 'berkas-'.($jenis ?? $attributes->get('name'))))

<div class="mb-4" @if ($jenis) data-berkas="{{ $jenis }}" @endif>
    <label for="{{ $id }}" class="block text-sm font-semibold">{{ $label }}</label>

    @if ($bantuan)
        <span class="mt-0.5 block text-sm text-abu">{{ $bantuan }}</span>
    @endif

    <input type="file" id="{{ $id }}" @if ($jenis) data-jenis="{{ $jenis }}" @endif
        {{ $attributes->except('id')->merge(['class' => 'mt-2 block w-full max-w-full rounded-xl border border-dashed border-garis bg-latar p-2 text-sm file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-biru file:px-3 file:py-2 file:font-semibold file:text-white']) }}>

    @if ($jenis)
        <div class="mt-2 flex flex-wrap items-center gap-2 text-sm">
            <span data-status @class(['font-semibold', 'text-green-700' => $nama, 'text-abu' => ! $nama])>{{ $nama ? '✓ '.$nama : 'Belum ada berkas.' }}</span>
            <x-tombol type="button" gaya="merah" kecil data-hapus :hidden="! $nama">Hapus</x-tombol>
        </div>
    @endif
</div>