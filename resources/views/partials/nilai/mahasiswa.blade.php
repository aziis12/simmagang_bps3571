<div class="mt-3 rounded-xl bg-biru-muda p-3.5 text-sm">
    <strong class="block">Penilaian akhir</strong>

    @if ($item->file_nilai_akhir)
        <p class="mb-2">Penilaian dari pembimbing sudah tersedia.</p>
        <x-tombol kecil :href="route('nilai-akhir.unduh', [$item, 'hasil'])"><i class="bi bi-download"></i> Unduh nilai</x-tombol>
    @else
        <p class="mb-2">Punya rubrik dari kampus? Unggah di sini. Kalau tidak, pembimbing memakai template kantor.</p>

        <form method="POST" action="{{ route('mahasiswa.pengajuan.rubrik', $item) }}" enctype="multipart/form-data">
            @csrf
            <x-berkas label="Rubrik kampus" bantuan="PDF atau Word, paling besar 2 MB." name="file_rubrik" accept=".pdf,.doc,.docx" required />
            <x-tombol kecil>{{ $item->file_rubrik ? 'Ganti rubrik' : 'Kirim rubrik' }}</x-tombol>
            @if ($item->file_rubrik)
                <x-tombol gaya="garis" kecil :href="route('nilai-akhir.unduh', [$item, 'rubrik'])">Lihat rubrik terkirim</x-tombol>
            @endif
        </form>
    @endif
</div>