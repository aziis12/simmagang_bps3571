import {
    bukaDialog,
    buatPeta,
    gambarRadius,
    gambarAkurasi,
    gambarGaris,
    penandaKantor,
    penandaPosisi,
    arahkan,
} from "./peta-gaya";

const info = document.getElementById("info-lokasi");
const formAlasan = document.getElementById("form-alasan");

document.querySelectorAll("button[data-alasan]").forEach((tombol) => {
    tombol.addEventListener("click", () => {
        formAlasan.hidden = false;

        if (formAlasan.jenis) formAlasan.jenis.value = tombol.dataset.alasan;

        formAlasan.keterangan.focus();
    });
});

document.querySelectorAll("form.form-lokasi").forEach((form) => {
    form.addEventListener("submit", (event) => {
        event.preventDefault();

        const tombol = form.querySelector('button[type="submit"]');
        tombol.disabled = true;
        info.textContent = "Mengambil lokasi...";

        const gagal = () => {
            tombol.disabled = false;
            info.textContent =
                "Lokasi tidak terbaca. Aktifkan GPS dan izin lokasi.";
        };

        if (!navigator.geolocation) return gagal();

        navigator.geolocation.getCurrentPosition(
            (posisi) => {
                info.textContent = "";
                bukaPeta(form, tombol, posisi.coords);
            },
            gagal,
            { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 },
        );
    });
});

function bukaPeta(form, tombol, coords) {
    const data = form.dataset;
    const kantor = [Number(data.kantorLat), Number(data.kantorLng)];
    const posisi = [coords.latitude, coords.longitude];
    const batas = Number(data.batas);
    const akurasi = Math.round(coords.accuracy);

    const kotak = bukaDialog(`
        <div class="peta-kepala">
            <div>
                <strong>Lokasi kamu</strong>
                <small>Pastikan titiknya sudah sesuai sebelum mengirim</small>
            </div>
            <button type="button" data-batal aria-label="Tutup" class="peta-tutup"><i class="bi bi-x-lg"></i></button>
        </div>
        <div data-isi class="peta-wadah"></div>
        <div class="peta-bawah">
            <div class="peta-info">
                <div><small>Jarak dari kantor</small><b data-jarak></b></div>
                <div><small>Akurasi GPS</small><b>&plusmn;${akurasi} m</b></div>
            </div>
            <p data-status class="peta-status"></p>
            <div class="peta-aksi">
                <button type="button" data-batal class="peta-tombol">Batal</button>
                <button type="button" data-kirim class="peta-tombol peta-tombol--utama"><i class="bi bi-send-fill"></i> Kirim presensi</button>
            </div>
        </div>`);

    const peta = buatPeta(kotak.querySelector("[data-isi]"));

    const jarak = Math.round(peta.distance(kantor, posisi));
    const dalamArea = jarak <= batas;
    const boleh = dalamArea || data.wfa === "1";

    // Peta harus punya posisi awal sebelum lapisan digambar
    arahkan(peta, kantor, posisi, batas);

    gambarRadius(peta, kantor, batas);
    gambarAkurasi(peta, posisi, coords.accuracy);
    gambarGaris(peta, kantor, posisi);
    penandaKantor(peta, kantor);
    penandaPosisi(peta, posisi, "Kamu", boleh ? "hijau" : "merah");

    kotak.querySelector("[data-jarak]").textContent = `${jarak} m`;

    const status = kotak.querySelector("[data-status]");
    status.classList.add(boleh ? "peta-status--boleh" : "peta-status--tolak");
    status.innerHTML = dalamArea
        ? '<i class="bi bi-check-circle-fill"></i> Kamu di dalam area presensi.'
        : boleh
          ? '<i class="bi bi-house-check-fill"></i> WFA, presensi bisa dikirim.'
          : '<i class="bi bi-exclamation-circle-fill"></i> Di luar jangkauan, presensi tidak bisa dikirim.';

    const kirim = kotak.querySelector("[data-kirim]");
    kirim.disabled = !boleh;

    kirim.addEventListener("click", () => {
        kirim.disabled = true;
        form.latitude.value = coords.latitude;
        form.longitude.value = coords.longitude;
        form.akurasi.value = coords.accuracy;
        form.submit();
    });

    kotak
        .querySelectorAll("[data-batal]")
        .forEach((batal) =>
            batal.addEventListener("click", () => kotak.close()),
        );

    kotak.addEventListener("close", () => {
        tombol.disabled = false;
        peta.remove();
        kotak.remove();
    });
}
