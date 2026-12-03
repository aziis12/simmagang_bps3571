<p class="text-abu">Sebelum absen, baca dan setujui penggunaan lokasi.</p>

<ul class="mt-2 ml-5 list-disc text-sm">
    <li>Data yang disimpan: koordinat, jarak ke kantor, akurasi GPS, alamat IP, dan jam absen.</li>
    <li>Lokasi hanya diambil saat tombol absen ditekan. Kamu tidak dilacak terus-menerus.</li>
    <li>Data dipakai untuk memeriksa kehadiran magang.</li>
    <li>Admin BPS Kota Kediri dapat melihat data ini dan membuka titik lokasimu di Google Maps.</li>
    <li>Persetujuan bisa ditarik kapan saja. Data yang sudah tersimpan tidak ikut terhapus.</li>
</ul>

<form method="POST" action="{{ route('mahasiswa.persetujuan.simpan') }}" class="mt-4">
    @csrf
    <label class="mb-3.5 flex items-center gap-2 text-sm">
        <input type="checkbox" name="setuju" value="1" class="m-0 w-auto" required>
        Saya setuju
    </label>
    <x-tombol class="w-full">Lanjutkan</x-tombol>
</form>

<p class="mt-3 text-sm text-abu">Tanpa persetujuan, absen lewat website tidak bisa dipakai. Hubungi admin jika keberatan.</p>