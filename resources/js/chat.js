import { ting } from "./toast";

const chat = document.querySelector("[data-chat]");

if (chat) {
    const cari = (nama) => chat.querySelector(`[data-chat-${nama}]`);
    const angka = cari("angka");
    const isi = cari("isi");
    const form = cari("form");
    const input = form.querySelector("input");

    const alamat = chat.dataset.chat; // chat milik satu mahasiswa
    let belum = null;
    let terakhir = null;

    const buat = (tag, kelas, teks = "") => {
        const el = document.createElement(tag);
        el.className = kelas;
        el.textContent = teks;
        return el;
    };

    function tampilPesan(daftar) {
        if (daftar.length === terakhir) return;
        terakhir = daftar.length;

        isi.replaceChildren();

        if (!daftar.length) {
            isi.append(
                buat("p", "text-center text-sm text-abu", "Belum ada pesan."),
            );
        }

        daftar.forEach((p) => {
            const baris = buat(
                "div",
                "flex " + (p.saya ? "justify-end" : "justify-start"),
            );
            const balon = buat(
                "div",
                "max-w-[85%] rounded-2xl px-3.5 py-2.5 text-[15px] shadow-sm wrap-anywhere " +
                    (p.saya
                        ? "bg-biru-tua text-white"
                        : "border-2 border-biru/40 bg-white"),
            );
            balon.append(
                buat("div", "", p.isi),
                buat("div", "text-right text-xs opacity-75", p.jam),
            );
            baris.append(balon);
            isi.append(baris);
        });

        isi.scrollTop = isi.scrollHeight;
    }

    async function segarkan() {
        // Pesan dianggap sudah dibaca hanya kalau kolom chat sedang dipakai.
        const baca = !document.hidden && chat.contains(document.activeElement);

        const respon = await fetch(baca ? `${alamat}?baca=1` : alamat, {
            headers: { Accept: "application/json" },
        }).catch(() => null);

        if (!respon?.ok) return;

        const daftar = await respon.json();
        const jumlah = daftar.filter((p) => p.baru).length;

        tampilPesan(daftar);

        angka.textContent = `${jumlah} baru`;
        angka.hidden = jumlah === 0;

        // Ada pesan masuk atau baru dibaca: perbarui tulisan di atas halaman.
        if (belum !== null && jumlah !== belum) {
            if (jumlah > belum) ting();
            document.dispatchEvent(new Event("chat-berubah"));
        }

        if (belum === null && baca) {
            document.dispatchEvent(new Event("chat-berubah"));
        }

        belum = jumlah;
    }

    chat.addEventListener("focusin", segarkan);

    // Tulisan "pesan baru" di atas diklik saat sudah di halaman ini: langsung ke chat.
    document
        .querySelector("[data-pesan-masuk]")
        ?.addEventListener("click", (event) => {
            const tujuan = new URL(event.currentTarget.href);

            if (tujuan.pathname !== window.location.pathname) return;

            event.preventDefault();
            chat.scrollIntoView({ behavior: "smooth", block: "start" });
            chat.focus({ preventScroll: true });
        });

    form.addEventListener("submit", async (event) => {
        event.preventDefault();
        const teks = input.value.trim();
        if (!teks) return;

        const respon = await fetch(alamat, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                Accept: "application/json",
                "X-CSRF-TOKEN": document.querySelector(
                    'meta[name="csrf-token"]',
                ).content,
            },
            body: JSON.stringify({ isi: teks }),
        }).catch(() => null);

        if (!respon?.ok) {
            alert("Pesan gagal dikirim. Coba lagi.");
            return;
        }

        input.value = "";
        input.focus();
        segarkan();
    });

    // Datang dari tulisan "pesan baru" di halaman lain.
    if (window.location.hash === "#chat") chat.focus();

    segarkan();
    setInterval(segarkan, 5000);
}
