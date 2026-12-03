@if ($absen)
    @if ($absen->tinjauan)
        <br><small class="text-abu">{{ ucfirst($absen->tinjauan) }} admin</small>
        <form method="POST" action="{{ route('admin.absensi.batal', $absen) }}" class="mt-1">
            @csrf
            @method('PUT')
            <x-tombol gaya="garis" kecil>Batalkan</x-tombol>
        </form>
    @elseif (in_array($absen->status, ['sakit', 'izin']))
        <form method="POST" action="{{ route('admin.absensi.tolak', $absen) }}" class="mt-1"
            onsubmit="return confirm('Ubah menjadi alpa?')">
            @csrf
            @method('PUT')
            <x-tombol gaya="merah" kecil>Tolak</x-tombol>
        </form>
    @elseif ($absen->perluTinjauan())
        @foreach ($absen->daftarTanda() as $tanda)
            <div class="text-[13px] text-red-800">{{ $tanda }}</div>
        @endforeach
        <form method="POST" action="{{ route('admin.absensi.tinjau') }}" class="mt-1 flex gap-1.5">
            @csrf
            @method('PUT')
            <input type="hidden" name="pilih[]" value="{{ $absen->id }}">
            <x-tombol kecil name="aksi" value="terima">Terima</x-tombol>
            <x-tombol gaya="merah" kecil name="aksi" value="tolak"
                onclick="return confirm('Ubah menjadi alpa?')">Tolak</x-tombol>
        </form>
    @endif
@endif