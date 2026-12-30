@php($kotak = 'w-full rounded-xl border border-garis bg-white px-3 py-2 text-base')

<div data-soal class="mb-3 rounded-2xl border border-garis bg-white p-4">
    <input type="hidden" name="soal[{{ $i }}][id]" value="{{ $s['id'] ?? '' }}">
    <input type="text" name="soal[{{ $i }}][teks]" value="{{ $s['teks'] ?? '' }}" placeholder="Tulis pertanyaan" maxlength="255" required class="{{ $kotak }}">

    <select name="soal[{{ $i }}][jenis]" aria-label="Bentuk jawaban" class="{{ $kotak }} mt-2">
        @foreach (\App\Models\Pertanyaan::JENIS as $nilai => $label)
            <option value="{{ $nilai }}" @selected(($s['jenis'] ?? '') === $nilai)>{{ $label }}</option>
        @endforeach
    </select>

    <textarea name="soal[{{ $i }}][opsi]" rows="4" maxlength="2000" required aria-label="Pilihan jawaban"
        placeholder="Pilihan jawaban, satu per baris" class="{{ $kotak }} mt-2">{{ $s['opsi'] ?? '' }}</textarea>

    <div class="mt-2 flex items-center justify-between">
        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="soal[{{ $i }}][aktif]" value="1" @checked($s['aktif'] ?? false)> Aktif
        </label>
        <button type="button" data-hapus class="cursor-pointer text-sm font-semibold text-red-700">Hapus</button>
    </div>
</div>