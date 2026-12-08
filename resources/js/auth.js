const akar = document.getElementById("auth");

if (akar) {
    const kurva = "cubic-bezier(0.65, 0, 0.35, 1)";
    const lama = 800;
    let sibuk = false;

    const lengkung = {
        kanan: "40% 0 0 40% / 50% 0 0 50%",
        kiri: "0 40% 40% 0 / 0 50% 50% 0",
    };

    const cermin = { kanan: 1, kiri: -1 };

    const layarBesar = () => window.matchMedia("(min-width: 1024px)").matches;

    function cadangan(url, simpanRiwayat) {
        if (simpanRiwayat) {
            window.location.assign(url);
        } else {
            window.location.reload();
        }
    }

    async function pindah(url, simpanRiwayat) {
        if (sibuk) return;
        sibuk = true;

        try {
            const respon = await fetch(url, {
                headers: { Accept: "text/html" },
            });

            const halaman = new DOMParser().parseFromString(
                await respon.text(),
                "text/html",
            );
            const baru = halaman.getElementById("auth");

            if (!respon.ok || respon.redirected || !baru) {
                return cadangan(url, simpanRiwayat);
            }

            const form = document.getElementById("auth-form");
            const isi = document.getElementById("auth-isi");
            const panel = document.getElementById("auth-panel");
            const gambar = panel.querySelector(".auth-gambar");

            const sisiLama = akar.dataset.sisi;
            const sisiBaru = baru.dataset.sisi;
            const formAwal = form.getBoundingClientRect();
            const panelAwal = panel.getBoundingClientRect();

            isi.innerHTML = baru.querySelector("#auth-isi").innerHTML;
            akar.dataset.sisi = sisiBaru;
            document.title = halaman.title;

            if (simpanRiwayat) {
                history.pushState(null, "", url);
            }

            const opsi = { duration: lama, easing: kurva };

            if (layarBesar()) {
                const formAkhir = form.getBoundingClientRect();
                const panelAkhir = panel.getBoundingClientRect();

                panel.animate(
                    [
                        {
                            transform: `translateX(${panelAwal.left - panelAkhir.left}px)`,
                            borderRadius: lengkung[sisiLama],
                        },
                        {
                            transform: "translateX(0)",
                            borderRadius: lengkung[sisiBaru],
                        },
                    ],
                    opsi,
                );

                if (gambar && sisiLama !== sisiBaru) {
                    gambar.animate(
                        [
                            {
                                transform: `scaleX(${cermin[sisiLama]})`,
                                opacity: 1,
                            },
                            {
                                transform: `scaleX(${cermin[sisiLama]})`,
                                opacity: 0.15,
                                offset: 0.45,
                            },
                            {
                                transform: `scaleX(${cermin[sisiBaru]})`,
                                opacity: 0.15,
                                offset: 0.55,
                            },
                            {
                                transform: `scaleX(${cermin[sisiBaru]})`,
                                opacity: 1,
                            },
                        ],
                        opsi,
                    );
                }

                form.animate(
                    [
                        {
                            transform: `translateX(${formAwal.left - formAkhir.left}px)`,
                        },
                        { transform: "translateX(0)" },
                    ],
                    opsi,
                );

                isi.animate(
                    [
                        { opacity: 0 },
                        { opacity: 0, offset: 0.35 },
                        { opacity: 1 },
                    ],
                    opsi,
                );
            } else {
                isi.animate(
                    [
                        { opacity: 0, transform: "translateY(12px)" },
                        { opacity: 1, transform: "translateY(0)" },
                    ],
                    { duration: 350, easing: "ease-out" },
                );
            }

            isi.querySelector("input:not([disabled])")?.focus({
                preventScroll: true,
            });
        } catch {
            return cadangan(url, simpanRiwayat);
        } finally {
            setTimeout(() => {
                sibuk = false;
            }, lama);
        }
    }

    akar.addEventListener("click", (event) => {
        const tautan = event.target.closest("a[data-auth-link]");

        if (
            !tautan ||
            event.button !== 0 ||
            event.metaKey ||
            event.ctrlKey ||
            event.shiftKey ||
            event.altKey
        ) {
            return;
        }

        event.preventDefault();
        pindah(tautan.href, true);
    });

    window.addEventListener("popstate", () => {
        pindah(window.location.href, false);
    });
}
