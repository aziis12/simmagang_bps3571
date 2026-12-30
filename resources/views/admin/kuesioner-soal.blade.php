@php($kotak = 'w-full rounded-xl border border-garis bg-white px-3 py-2 text-base disabled:bg-latar')

<div data-soal class="mb-3 rounded-2xl border border-garis bg-white p-4">
    <input type="hidden" name="soal[{{ $i }}][id]" value="{{ $s['id'] ?? '' }}">
    <input type="text" name="soal[{{ $i }}][teks]" value="{{ $s['teks'] ?? '' }}" placeholder="Tulis pertanyaan" maxlength="255" required class="{{ $kotak }}">

    <div class="mt-2 grid gap-2 md:grid-cols-2">
        @foreach (['untuk' => \App\Models\Pertanyaan::UNTUK, 'jenis' => \App\Models\Pertanyaan::JENIS] as $kolom => $pilihan)
            <select name="soal[{{ $i }}][{{ $kolom }}]" aria-label="{{ $kolom }}" @disabled($kunci) class="{{ $kotak }}">
                @foreach ($pilihan as $nilai => $label)
                    <option value="{{ $nilai }}" @selected(($s[$kolom] ?? '') === $nilai)>{{ $label }}</option>
                @endforeach
            </select>
            @if ($kunci)
                <input type="hidden" name="soal[{{ $i }}][{{ $kolom }}]" value="{{ $s[$kolom] }}">
            @endif
        @endforeach
    </div>

    <div class="mt-2 flex items-center justify-between">
        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="soal[{{ $i }}][aktif]" value="1" @checked($s['aktif'] ?? false)> Aktif
        </label>
        <button type="button" data-hapus class="cursor-pointer text-sm font-semibold text-red-700">Hapus</button>
    </div>
</div>