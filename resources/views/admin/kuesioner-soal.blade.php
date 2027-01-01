@php($kotak = 'w-full rounded-xl border border-garis bg-white px-3 py-2 text-base')

<div data-soal class="mb-3 rounded-2xl border border-garis bg-white p-4">
    <input type="hidden" name="soal[{{ $i }}][id]" value="{{ $s['id'] ?? '' }}">

    <input type="text" name="soal[{{ $i }}][aspek]" value="{{ $s['aspek'] ?? '' }}" list="daftar-aspek"
        placeholder="Aspek evaluasi" aria-label="Aspek evaluasi" maxlength="100" required class="{{ $kotak }} font-semibold">

    <textarea name="soal[{{ $i }}][teks]" rows="2" maxlength="255" required aria-label="Pertanyaan"
        placeholder="Tulis pertanyaan" class="{{ $kotak }} mt-2">{{ $s['teks'] ?? '' }}</textarea>

    <select name="soal[{{ $i }}][jenis]" aria-label="Bentuk jawaban" class="{{ $kotak }} mt-2">
        @foreach (\App\Models\Pertanyaan::JENIS as $nilai => $label)
            <option value="{{ $nilai }}" @selected(($s['jenis'] ?? '') === $nilai)>{{ $label }}</option>
        @endforeach
    </select>

    <div class="mt-2 flex items-center justify-between">
        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="soal[{{ $i }}][aktif]" value="1" @checked($s['aktif'] ?? false)> Aktif
        </label>
        <button type="button" data-hapus class="cursor-pointer text-sm font-semibold text-red-700">Hapus</button>
    </div>
</div>