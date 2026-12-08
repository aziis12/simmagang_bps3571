const AWAL = "simpan-form:";
const LEWATI = [
    "file",
    "password",
    "hidden",
    "submit",
    "button",
    "checkbox",
    "radio",
];

document.querySelectorAll("form[data-simpan]").forEach((form) => {
    const kunci = AWAL + form.dataset.simpan;
    const adaEror = form.hasAttribute("data-eror");

    const kolom = () =>
        [...form.elements].filter(
            (el) => el.name && !el.disabled && !LEWATI.includes(el.type),
        );

    function baca() {
        try {
            return JSON.parse(sessionStorage.getItem(kunci)) || {};
        } catch {
            return {};
        }
    }

    function simpan() {
        const data = {};

        kolom().forEach((el) => {
            data[el.name] = el.value;
        });

        try {
            sessionStorage.setItem(kunci, JSON.stringify(data));
        } catch {}
    }

    function pulihkan() {
        // Setelah eror validasi, isian dari server (old) yang dipakai.
        if (adaEror) return;

        const data = baca();

        kolom().forEach((el) => {
            if (el.name in data) el.value = data[el.name];
        });
    }

    pulihkan();

    if (adaEror) simpan();

    form.addEventListener("input", simpan);
    form.addEventListener("change", simpan);

    // Dikirim: kosongkan. Kalau server menolak, halaman baru menyimpannya lagi.
    form.addEventListener("submit", (event) => {
        if (event.defaultPrevented) return;

        try {
            sessionStorage.removeItem(kunci);
        } catch {}
    });

    // Sebagian browser memulihkan isian sendiri setelah script jalan.
    window.addEventListener("load", pulihkan);
});
