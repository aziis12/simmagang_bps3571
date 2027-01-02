<x-kartu judul="Penilaian akhir">
    <p class="mb-2 text-sm text-abu">
        @if ($bacaSaja ?? false)
            Arsip peserta selesai magang · hanya dapat dilihat.
        @else
            {{ $pengajuan->file_rubrik ? 'Isi rubrik dari kampus, lalu unggah hasilnya.' : 'Mahasiswa tidak mengunggah rubrik. Pakai template kantor.' }}
        @endif
    </p>

    @if ($pengajuan->file_rubrik)
        <x-tombol gaya="garis" kecil class="mb-3" :href="route('nilai-akhir.unduh', [$pengajuan, 'rubrik'])"><i class="bi bi-download"></i> Rubrik kampus</x-tombol>
    @elseif (\App\Models\Situs::ambil('template_nilai'))
        <x-tombol gaya="garis" kecil class="mb-3" :href="route('nilai-akhir.template')"><i class="bi bi-download"></i> Template kantor</x-tombol>
    @endif

    @unless ($bacaSaja ?? false)
        <form method="POST" action="{{ route('pembimbing.hasil', $pengajuan) }}" enctype="multipart/form-data">
            @csrf
            <x-berkas label="File yang sudah diisi" bantuan="PDF atau Word, paling besar 2 MB." name="file_nilai_akhir" accept=".pdf,.doc,.docx" required />
            <x-tombol class="w-full">{{ $pengajuan->file_nilai_akhir ? 'Ganti file' : 'Kirim ke mahasiswa' }}</x-tombol>
        </form>
    @endunless

    @if ($pengajuan->file_nilai_akhir)
        <x-tombol gaya="garis" kecil class="mt-2 w-full" :href="route('nilai-akhir.unduh', [$pengajuan, 'hasil'])">Lihat file terkirim</x-tombol>
    @endif
</x-kartu>