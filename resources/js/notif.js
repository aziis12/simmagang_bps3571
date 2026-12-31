import { tampilkanToast, ting } from "./toast";

const panel = document.querySelector("[data-notif]");

document.querySelectorAll("[data-tutup-pengingat]").forEach((tombol) => {
    tombol.addEventListener("click", () => {
        tombol.closest("[data-pengingat]").hidden = true;
    });
});

if (panel) {
    const kunci = "notif-terakhir-" + panel.dataset.pengguna;
    let terakhir = 0;
    let pesanDitutup = false;

    document
        .querySelector("[data-tutup-pesan]")
        ?.addEventListener("click", () => {
            pesanDitutup = true;
            document.querySelector("[data-pesan-masuk]").hidden = true;
        });

    try {
        terakhir = Number(localStorage.getItem(kunci)) || 0;
    } catch {}

    function segarkan() {
        fetch(panel.dataset.notif, { headers: { Accept: "application/json" } })
            .then((respon) => (respon.ok ? respon.json() : null))
            .then((data) => {
                if (!data) return;

                document.querySelectorAll("[data-badge]").forEach((el) => {
                    const jumlah = data[el.dataset.badge] || 0;
                    el.textContent = jumlah;
                    el.hidden = jumlah === 0;
                });

                const kotakPesan = document.querySelector("[data-pesan-masuk]");

                if (kotakPesan) {
                    kotakPesan.hidden = pesanDitutup || !data.pesan;

                    if (data.pesan) {
                        kotakPesan.querySelector("[data-link-pesan]").href =
                            data.pesan.link;
                        kotakPesan.querySelector(
                            "[data-pesan-teks]",
                        ).textContent = data.pesan.teks;
                    }
                }

                const baru = data.terbaru;

                if (baru && baru.id > terakhir) {
                    terakhir = baru.id;

                    try {
                        localStorage.setItem(kunci, terakhir);
                    } catch {}

                    tampilkanToast(baru.judul, baru.isi, baru.link);
                    ting();
                }
            })
            .catch(() => {});
    }

    segarkan();
    setInterval(segarkan, 10000);

    document.addEventListener("chat-berubah", segarkan);

    document.addEventListener("visibilitychange", () => {
        if (!document.hidden) segarkan();
    });
}
