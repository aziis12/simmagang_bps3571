import L from "leaflet";
import "leaflet/dist/leaflet.css";
import "../css/peta.css";

export { L };

export function bukaDialog(isi, lebar = "32rem") {
    const kotak = document.createElement("dialog");
    kotak.className = "peta-dialog";
    kotak.style.setProperty("--lebar", lebar);
    kotak.innerHTML = isi;

    document.body.appendChild(kotak);
    kotak.showModal();

    return kotak;
}

export function buatPeta(wadah) {
    const peta = L.map(wadah, { zoomControl: false, zoomSnap: 0.25 });

    L.control.zoom({ position: "topright" }).addTo(peta);
    peta.attributionControl.setPrefix(false);

    L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", {
        maxZoom: 19,
        attribution: "&copy; OpenStreetMap",
    }).addTo(peta);

    return peta;
}

export function gambarRadius(peta, pusat, radius) {
    // Gelombang halus yang menyebar dari kantor
    L.circle(pusat, {
        radius,
        className: "peta-gelombang",
        interactive: false,
    }).addTo(peta);

    // Batas area presensi
    L.circle(pusat, {
        radius,
        className: "peta-radius",
        interactive: false,
    }).addTo(peta);
}

export function gambarAkurasi(peta, posisi, meter) {
    L.circle(posisi, {
        radius: meter,
        className: "peta-akurasi",
        interactive: false,
    }).addTo(peta);
}

export function penandaKantor(peta, pusat) {
    return L.marker(pusat, {
        icon: L.divIcon({
            className: "peta-ikon",
            html: '<div class="peta-pin"><i class="bi bi-building-fill"></i></div>',
            iconSize: [36, 44],
            iconAnchor: [18, 44],
            tooltipAnchor: [0, -44],
        }),
    })
        .bindTooltip("Kantor BPS", { direction: "top", className: "peta-label" })
        .addTo(peta);
}

export function penandaPosisi(peta, posisi, label, warna = "biru") {
    return L.marker(posisi, {
        icon: L.divIcon({
            className: "peta-ikon",
            html: `<div class="peta-titik peta-titik--${warna}"><span></span></div>`,
            iconSize: [22, 22],
            iconAnchor: [11, 11],
            tooltipAnchor: [0, 14],
        }),
        zIndexOffset: 1000,
    })
        .bindTooltip(label, {
            permanent: true,
            direction: "bottom",
            className: "peta-label",
        })
        .addTo(peta);
}

export function gambarGaris(peta, kantor, posisi) {
    L.polyline([kantor, posisi], {
        className: "peta-garis",
        interactive: false,
    }).addTo(peta);
}

export function arahkan(peta, kantor, posisi, radius) {
    const area = L.latLng(kantor)
        .toBounds(radius * 2)
        .extend(posisi);
    const opsi = { padding: [40, 40], maxZoom: 18 };
    const tenang = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

    peta.invalidateSize();

    if (tenang) return peta.fitBounds(area, opsi);

    // Mulai dari agak jauh, lalu mendekat dengan halus
    peta.setView(area.getCenter(), peta.getBoundsZoom(area) - 1.5, {
        animate: false,
    });
    peta.flyToBounds(area, { ...opsi, duration: 1.1 });
}