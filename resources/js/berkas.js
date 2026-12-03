const kotak = document.querySelector("[data-unggah]");

if (kotak) {
    const token = document.querySelector('meta[name="csrf-token"]').content;
    const tombol = kotak.closest("form").querySelector('button[type="submit"]');
    let proses = 0;

    kotak.querySelectorAll("input[data-jenis]").forEach((input) => {
        input.addEventListener("change", async () => {
            const file = input.files[0];
            if (!file) return;

            const status = kotak.querySelector(
                `[data-status="${input.dataset.jenis}"]`,
            );

            if (file.size > 2 * 1024 * 1024) {
                status.textContent = "Gagal: ukuran lebih dari 2 MB.";
                input.value = "";
                return;
            }

            const data = new FormData();
            data.append("jenis", input.dataset.jenis);
            data.append("file", file);

            proses++;
            tombol.disabled = true;
            status.textContent = "Mengunggah...";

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

                if (!respon.ok) throw new Error(hasil.message || "coba lagi.");

                status.textContent = "✓ Tersimpan: " + file.name;
            } catch (error) {
                status.textContent = "Gagal: " + error.message;
            }

            input.value = "";
            proses--;
            tombol.disabled = proses > 0;
        });
    });
}
