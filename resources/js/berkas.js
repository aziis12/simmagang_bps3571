const kotak = document.querySelector("[data-unggah]");

if (kotak) {
    const token = document.querySelector('meta[name="csrf-token"]').content;
    const tombolKirim = kotak
        .closest("form")
        .querySelector('button[type="submit"]');
    let proses = 0;

    function tulis(blok, teks, keadaan) {
        const status = blok.querySelector("[data-status]");

        status.textContent = teks;
        status.classList.toggle("text-green-700", keadaan === "ada");
        status.classList.toggle("text-red-700", keadaan === "gagal");
        status.classList.toggle(
            "text-abu",
            keadaan === "kosong" || keadaan === "proses",
        );

        if (keadaan !== "gagal") {
            blok.querySelector("[data-hapus]").hidden = keadaan !== "ada";
        }
    }

    kotak.querySelectorAll("input[data-jenis]").forEach((input) => {
        const blok = input.closest("[data-berkas]");

        input.addEventListener("change", async () => {
            const file = input.files[0];
            if (!file) return;

            if (file.size > 2 * 1024 * 1024) {
                tulis(blok, "Gagal: ukuran lebih dari 2 MB.", "gagal");
                input.value = "";
                return;
            }

            const data = new FormData();
            data.append("jenis", input.dataset.jenis);
            data.append("file", file);

            proses++;
            tombolKirim.disabled = true;
            tulis(blok, "Mengunggah...", "proses");

            try {
                const respon = await fetch(kotak.dataset.unggah, {
                    method: "POST",
                    headers: {
                        Accept: "application/json",
                        "X-CSRF-TOKEN": token,
                    },
                    body: data,
                });
                const hasil = await respon.json().catch(() => ({}));

                if (!respon.ok) {
                    throw new Error(
                        hasil.errors?.file?.[0] ||
                            hasil.message ||
                            "coba lagi.",
                    );
                }

                tulis(blok, "✓ " + hasil.nama, "ada");
            } catch (error) {
                tulis(blok, "Gagal: " + error.message, "gagal");
            }

            input.value = "";
            proses--;
            tombolKirim.disabled = proses > 0;
        });
    });

    kotak.addEventListener("click", async (event) => {
        const tombol = event.target.closest("[data-hapus]");
        if (!tombol) return;

        const blok = tombol.closest("[data-berkas]");

        tombol.disabled = true;

        try {
            const respon = await fetch(
                kotak.dataset.unggah + "/" + blok.dataset.berkas,
                {
                    method: "DELETE",
                    headers: {
                        Accept: "application/json",
                        "X-CSRF-TOKEN": token,
                    },
                },
            );

            if (!respon.ok) throw new Error("coba lagi.");

            tulis(blok, "Belum ada berkas.", "kosong");
        } catch (error) {
            tulis(blok, "Gagal menghapus: " + error.message, "gagal");
        }

        tombol.disabled = false;
    });
}
