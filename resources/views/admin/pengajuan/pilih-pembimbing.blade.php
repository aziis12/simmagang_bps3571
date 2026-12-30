<x-select label="Pembimbing{{ $keterangan ?? '' }}" name="pembimbing_id">
    <option value="">Pilih pembimbing</option>
    @foreach ($pegawai as $orang)
        <option value="{{ $orang->id }}" @selected((int) old('pembimbing_id', $pengajuan->pembimbing_id) === $orang->id)>{{ $orang->nama }}</option>
    @endforeach
</x-select>