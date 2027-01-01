@props(['teks' => 'Cari nama atau kampus'])

<div class="mb-3">
    <input type="search" id="kotak-cari" placeholder="{{ $teks }}" aria-label="{{ $teks }}" autocomplete="off"
        class="min-h-11 w-full rounded-xl border border-garis bg-white px-3.5 py-2 text-base focus:border-biru focus:outline-3 focus:outline-biru-muda md:max-w-sm">
    <p id="cari-kosong" class="mt-2 text-sm text-abu" hidden>Nama tidak ditemukan.</p>
</div>

<script>
    document.getElementById('kotak-cari').addEventListener('input', (e) => {
        const kata = e.target.value.trim().toLowerCase();
        const daftar = [...document.querySelectorAll('[data-cari]')];

        daftar.forEach((el) => el.hidden = !el.dataset.cari.toLowerCase().includes(kata));

        document.getElementById('cari-kosong').hidden = !daftar.length || daftar.some((el) => !el.hidden);
    });
</script>