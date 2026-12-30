<x-kartu judul="Template penilaian kantor">
    <p class="mb-3 text-sm text-abu">Dipakai pembimbing kalau mahasiswa tidak punya rubrik dari kampus.</p>

    <form method="POST" action="{{ route('admin.template-nilai') }}" enctype="multipart/form-data">
        @csrf
        <x-berkas label="File template" bantuan="PDF atau Word, paling besar 2 MB." name="template" accept=".pdf,.doc,.docx" required />
        <x-tombol kecil>Simpan template</x-tombol>
        @if (\App\Models\Situs::ambil('template_nilai'))
            <x-tombol gaya="garis" kecil :href="route('nilai-akhir.template')">Lihat template</x-tombol>
        @endif
    </form>
</x-kartu>