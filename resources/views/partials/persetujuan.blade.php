<p>Sebelum absen, baca dan setujui penggunaan lokasi.</p>

<ul class="daftar">
    <li>Data yang disimpan: koordinat, jarak ke kantor, akurasi GPS, alamat IP, dan jam absen.</li>
    <li>Lokasi hanya diambil saat tombol absen ditekan. Kamu tidak dilacak terus-menerus.</li>
    <li>Data dipakai untuk memeriksa kehadiran magang.</li>
    <li>Admin BPS Kota Kediri dapat melihat data ini dan membuka titik lokasimu di Google Maps.</li>
    <li>Persetujuan bisa ditarik kapan saja. Data yang sudah tersimpan tidak ikut terhapus.</li>
</ul>

<form method="POST" action="{{ route('mahasiswa.persetujuan.simpan') }}">
    @csrf
    <label class="centang">
        <input type="checkbox" name="setuju" value="1" required>
        Saya setuju
    </label>
    <button type="submit" class="tombol penuh">Lanjutkan</button>
</form>

<p class="kecil">Tanpa persetujuan, absen lewat website tidak bisa dipakai. Hubungi admin jika keberatan.</p>