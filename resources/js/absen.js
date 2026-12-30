import L from "leaflet";
import "leaflet/dist/leaflet.css";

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

    const kotak = document.createElement("dialog");
    kotak.className =
        "m-auto w-[min(92vw,32rem)] overflow-hidden rounded-2xl p-0 backdrop:bg-slate-900/50";
    kotak.innerHTML = `
        <div class="px-4 py-3">
            <strong>Lokasi kamu</strong>
            <p data-jarak class="text-sm"></p>
        </div>
        <div data-isi class="h-72 w-full"></div>
        <div class="flex justify-end gap-2 px-4 py-3">
            <button type="button" data-batal class="cursor-pointer rounded-lg border border-garis px-4 py-2 text-sm font-semibold">Batal</button>
            <button type="button" data-kirim class="cursor-pointer rounded-lg bg-biru px-4 py-2 text-sm font-semibold text-white disabled:opacity-40">Kirim presensi</button>
        </div>`;

    document.body.appendChild(kotak);
    kotak.showModal();

    const peta = L.map(kotak.querySelector("[data-isi]"));

    peta.fitBounds(L.latLngBounds([kantor, posisi]), {
        padding: [50, 50],
        maxZoom: 17,
    });

    L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", {
        maxZoom: 19,
        attribution: "&copy; OpenStreetMap",
    }).addTo(peta);

    L.circle(kantor, {
        radius: batas,
        color: "#0a6c9f",
        fillOpacity: 0.12,
    }).addTo(peta);
    L.circleMarker(posisi, {
        radius: 8,
        color: "#dc2626",
        fillOpacity: 1,
    }).addTo(peta);

    const jarak = Math.round(peta.distance(kantor, posisi));
    const boleh = jarak <= batas || data.wfa === "1";
    const teks = kotak.querySelector("[data-jarak]");
    const kirim = kotak.querySelector("[data-kirim]");

    teks.textContent =
        `${jarak} m dari kantor, akurasi sekitar ${Math.round(coords.accuracy)} m.` +
        (boleh ? "" : " Di luar jangkauan, presensi tidak bisa dikirim.");
    teks.classList.add(boleh ? "text-abu" : "text-red-700");
    kirim.disabled = !boleh;

    kirim.addEventListener("click", () => {
        kirim.disabled = true;
        form.latitude.value = coords.latitude;
        form.longitude.value = coords.longitude;
        form.akurasi.value = coords.accuracy;
        form.submit();
    });

    kotak
        .querySelector("[data-batal]")
        .addEventListener("click", () => kotak.close());

    kotak.addEventListener("close", () => {
        tombol.disabled = false;
        peta.remove();
        kotak.remove();
    });
}
