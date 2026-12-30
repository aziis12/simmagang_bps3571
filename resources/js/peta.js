import L from "leaflet";
import "leaflet/dist/leaflet.css";

document.addEventListener("click", (event) => {
    const tombol = event.target.closest("[data-peta]");

    if (!tombol) return;

    const data = tombol.dataset;
    const kantor = [Number(data.kantorLat), Number(data.kantorLng)];
    const posisi = [Number(data.lat), Number(data.lng)];

    const kotak = document.createElement("dialog");
    kotak.className =
        "m-auto w-[min(92vw,40rem)] overflow-hidden rounded-2xl p-0 backdrop:bg-slate-900/50";
    kotak.innerHTML = `
        <div class="flex items-center justify-between gap-3 px-4 py-3">
            <strong data-judul></strong>
            <button type="button" data-tutup aria-label="Tutup" class="cursor-pointer text-xl"><i class="bi bi-x-lg"></i></button>
        </div>
        <div data-isi class="h-80 w-full"></div>
        <div class="flex flex-wrap gap-4 px-4 py-3 text-xs">
            <span><i class="bi bi-circle-fill text-biru"></i> Kantor</span>
            <span><i class="bi bi-circle-fill text-red-600"></i> Posisi presensi</span>
            <a data-google target="_blank" class="ml-auto font-semibold text-biru">Buka Google Maps</a>
        </div>`;

    kotak.querySelector("[data-judul]").textContent = data.judul;
    kotak.querySelector("[data-google]").href =
        `https://www.google.com/maps?q=${data.lat},${data.lng}`;

    document.body.appendChild(kotak);
    kotak.showModal();

    const peta = L.map(kotak.querySelector("[data-isi]")).setView(kantor, 17);

    L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", {
        maxZoom: 19,
        attribution: "&copy; OpenStreetMap",
    }).addTo(peta);

    L.circle(kantor, {
        radius: Number(data.radius),
        color: "#0a6c9f",
        fillOpacity: 0.12,
    }).addTo(peta);

    L.circleMarker(kantor, {
        radius: 7,
        color: "#0a6c9f",
        fillOpacity: 1,
    }).addTo(peta);
    L.circleMarker(posisi, {
        radius: 8,
        color: "#dc2626",
        fillOpacity: 1,
    }).addTo(peta);

    peta.fitBounds([kantor, posisi], { padding: [50, 50], maxZoom: 17 });

    kotak
        .querySelector("[data-tutup]")
        .addEventListener("click", () => kotak.close());

    kotak.addEventListener("close", () => {
        peta.remove();
        kotak.remove();
    });
});
