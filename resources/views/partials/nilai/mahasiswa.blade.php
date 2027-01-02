<section class="rounded-2xl border border-garis bg-white p-4 shadow-sm md:p-5">
    <div class="flex items-start gap-3">
        <span class="grid size-11 flex-none place-items-center rounded-xl bg-biru-muda text-xl text-biru">
            <i class="bi bi-award"></i>
        </span>
        <div class="min-w-0 flex-1">
            <h2 class="font-bold">Status penilaian akhir</h2>
            <p class="mt-0.5 text-sm text-abu">Berkas nilai akhir dari pembimbing dan rubrik penilaian kampus.</p>
        </div>
    </div>

    @if ($item->file_nilai_akhir)
        <div class="mt-4 rounded-xl border border-green-200 bg-green-50 p-4">
            <x-status jenis="disetujui">Nilai akhir tersedia</x-status>
            <p class="mt-2 text-sm text-green-900">Pembimbing sudah mengunggah hasil penilaian akhir magangmu.</p>
            <x-tombol class="mt-3" :href="route('nilai-akhir.unduh', [$item, 'hasil'])">
                <i class="bi bi-download"></i> Unduh nilai akhir
            </x-tombol>
        </div>
    @else
        <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 p-4">
            <x-status jenis="menunggu">Belum tersedia</x-status>
            <p class="mt-2 text-sm text-amber-900">Nilai akhir akan muncul di sini setelah diunggah oleh pembimbing.</p>
        </div>

        <div class="mt-4">
            <h3 class="font-semibold">Rubrik dari kampus</h3>
            <p class="mt-1 text-sm text-abu">Jika memiliki rubrik kampus, unggah di sini. Jika tidak, pembimbing memakai template kantor.</p>

            @if ($item->file_rubrik)
                <x-tombol gaya="garis" kecil class="mt-3" :href="route('nilai-akhir.unduh', [$item, 'rubrik'])">
                    <i class="bi bi-file-earmark-arrow-down"></i> Lihat rubrik terkirim
                </x-tombol>
            @endif

            <form method="POST" action="{{ route('mahasiswa.pengajuan.rubrik', $item) }}" enctype="multipart/form-data" class="mt-3">
                @csrf
                <x-berkas label="Pilih rubrik (PDF atau Word)" bantuan="Maksimal 2 MB." name="file_rubrik" accept=".pdf,.doc,.docx" required />
                <x-tombol kecil>{{ $item->file_rubrik ? 'Ganti rubrik' : 'Kirim rubrik' }}</x-tombol>
            </form>
        </div>
    @endif
</section>
