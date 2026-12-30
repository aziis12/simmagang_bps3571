import {
    bukaDialog,
    buatPeta,
    gambarRadius,
    gambarGaris,
    penandaKantor,
    penandaPosisi,
    arahkan,
} from "./peta-gaya";

document.addEventListener("click", (event) => {
    const tombol = event.target.closest("[data-peta]");

    if (!tombol) return;

    const data = tombol.dataset;
    const kantor = [Number(data.kantorLat), Number(data.kantorLng)];
    const posisi = [Number(data.lat), Number(data.lng)];
    const radius = Number(data.radius);

    const kotak = bukaDialog(
        `
        <div class="peta-kepala">
            <div>
                <strong data-judul></strong>
                <small>Lingkaran biru adalah area presensi kantor</small>
            </div>
            <button type="button" data-tutup aria-label="Tutup" class="peta-tutup"><i class="bi bi-x-lg"></i></button>
        </div>
        <div data-isi class="peta-wadah"></div>
        <div class="peta-bawah">
            <a data-google target="_blank" rel="noopener" class="peta-tombol peta-tombol--utama">
                <i class="bi bi-box-arrow-up-right"></i> Buka di Google Maps
            </a>
        </div>`,
        "40rem",
    );

    kotak.querySelector("[data-judul]").textContent = data.judul;
    kotak.querySelector("[data-google]").href =
        `https://www.google.com/maps?q=${data.lat},${data.lng}`;

    const peta = buatPeta(kotak.querySelector("[data-isi]"));

    arahkan(peta, kantor, posisi, radius);

    gambarRadius(peta, kantor, radius);
    gambarGaris(peta, kantor, posisi);
    penandaKantor(peta, kantor);
    penandaPosisi(peta, posisi, "Posisi presensi");

    kotak
        .querySelector("[data-tutup]")
        .addEventListener("click", () => kotak.close());

    kotak.addEventListener("close", () => {
        peta.remove();
        kotak.remove();
    });
});
