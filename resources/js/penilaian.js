import { tampilkanToast } from "./toast";

const sel = "[data-nilai-cell]";
const token = document.querySelector('meta[name="csrf-token"]')?.content;
const wadahTabel = document.querySelector(".rekap-penilaian");

if (wadahTabel) {
    let geser = null;
    let cegahKlik = false;

    wadahTabel.addEventListener("mousedown", (event) => {
        const target = event.target instanceof Element ? event.target : null;
        if (event.button !== 0 || target?.closest("a, button")) return;

        geser = {
            x: event.pageX,
            scrollLeft: wadahTabel.scrollLeft,
            target,
            berjalan: false,
        };
    });

    document.addEventListener("mousemove", (event) => {
        if (!geser) return;

        const jarak = event.pageX - geser.x;
        if (!geser.berjalan && Math.abs(jarak) < 5) return;

        if (!geser.berjalan) {
            geser.berjalan = true;
            wadahTabel.classList.add("sedang-geser");

            if (
                geser.target?.closest(sel) &&
                document.activeElement instanceof HTMLElement &&
                document.activeElement.matches(sel)
            ) {
                document.activeElement.blur();
            }
        }

        wadahTabel.scrollLeft = geser.scrollLeft - jarak;
        event.preventDefault();
    });

    const akhiriGeser = () => {
        if (!geser) return;

        const sempatGeser = geser.berjalan;
        geser = null;
        wadahTabel.classList.remove("sedang-geser");

        if (sempatGeser) {
            cegahKlik = true;
            setTimeout(() => {
                cegahKlik = false;
            }, 0);
        }
    };

    document.addEventListener("mouseup", akhiriGeser);
    window.addEventListener("blur", akhiriGeser);
    wadahTabel.addEventListener(
        "click",
        (event) => {
            if (!cegahKlik) return;
            event.preventDefault();
            event.stopPropagation();
            cegahKlik = false;
        },
        true,
    );
}

function pulihkan(kolom) {
    kolom.textContent = kolom.dataset.nilai || "";
    kolom.dataset.editing = "false";
}

function perbarui(kolom, nilai) {
    const tersimpan = nilai == null ? "" : String(nilai);
    kolom.dataset.nilai = tersimpan;
    kolom.dataset.status = tersimpan ? "dinilai" : "belum";
    kolom.dataset.statusText = tersimpan ? "Sudah dinilai" : "Belum diisi";
    kolom.dataset.placeholder = tersimpan ? "—" : "Belum diisi";
    kolom.textContent = tersimpan;
    kolom.setAttribute(
        "aria-label",
        `Nilai ${kolom.dataset.mahasiswa} ${kolom.dataset.bulanNama}: ${kolom.dataset.statusText}`,
    );
    kolom.classList.toggle("bg-green-100", Boolean(tersimpan));
    kolom.classList.toggle("bg-amber-100", !tersimpan);
    kolom.classList.add("ring-2", "ring-green-500");
    kolom.dataset.editing = kolom === document.activeElement ? "true" : "false";
    setTimeout(() => kolom.classList.remove("ring-2", "ring-green-500"), 1200);
}

async function simpan(kolom) {
    if (kolom.dataset.pending === "true") return;

    const semula = kolom.dataset.nilai || "";
    const teks = kolom.textContent.trim();

    if (teks === semula) {
        pulihkan(kolom);
        return;
    }

    if (teks && !/^\d{1,3}$/.test(teks)) {
        pulihkan(kolom);
        tampilkanToast("Nilai tidak valid", "Masukkan angka bulat dari 0 sampai 100.");
        return;
    }

    const nilai = teks ? Number(teks) : null;

    if (nilai !== null && (nilai < 0 || nilai > 100)) {
        pulihkan(kolom);
        tampilkanToast("Nilai tidak valid", "Masukkan angka dari 0 sampai 100.");
        return;
    }

    if (nilai === null && semula === "") {
        pulihkan(kolom);
        return;
    }

    if (!token) {
        pulihkan(kolom);
        tampilkanToast("Tidak dapat menyimpan nilai", "Token keamanan halaman tidak tersedia. Muat ulang halaman.");
        return;
    }

    kolom.dataset.pending = "true";
    kolom.setAttribute("aria-busy", "true");

    try {
        const menghapus = nilai === null;
        const isi = menghapus
            ? { bulan: kolom.dataset.bulan }
            : {
                  bulan: kolom.dataset.bulan,
                  [kolom.dataset.field]: nilai,
              };
        const respon = await fetch(
            menghapus ? kolom.dataset.hapusUrl : kolom.dataset.url,
            {
                method: menghapus ? "DELETE" : "PUT",
                headers: {
                    Accept: "application/json",
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": token,
                    "X-Requested-With": "XMLHttpRequest",
                },
                body: JSON.stringify(isi),
            },
        );
        const hasil = await respon.json();

        if (!respon.ok) {
            const pesan = Object.values(hasil.errors || {}).flat()[0] || hasil.message;
            throw new Error(pesan || `Gagal menyimpan nilai (${respon.status}).`);
        }

        perbarui(kolom, hasil.nilai);
    } catch (error) {
        pulihkan(kolom);
        tampilkanToast(
            "Nilai belum tersimpan",
            error instanceof Error ? error.message : "Periksa koneksi lalu coba lagi.",
        );
    } finally {
        kolom.dataset.pending = "false";
        kolom.removeAttribute("aria-busy");
    }
}

document.addEventListener("focusin", (event) => {
    const kolom = event.target.closest(sel);
    if (!kolom || kolom.dataset.pending === "true") return;

    kolom.dataset.editing = "true";

    if (kolom.dataset.nilai) {
        window.getSelection()?.selectAllChildren(kolom);
    } else {
        kolom.textContent = "";
    }
});

document.addEventListener("focusout", (event) => {
    const kolom = event.target.closest(sel);
    if (kolom && kolom.dataset.pending !== "true") pulihkan(kolom);
});

document.addEventListener("keydown", (event) => {
    const kolom = event.target.closest(sel);
    if (!kolom || kolom.dataset.pending === "true" || event.isComposing) return;

    if (event.key === "Enter") {
        event.preventDefault();
        simpan(kolom);
    } else if (event.key === "Escape") {
        event.preventDefault();
        pulihkan(kolom);
        kolom.blur();
    }
});
