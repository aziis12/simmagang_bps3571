import { ting } from "./toast";

const chat = document.querySelector("[data-chat]");

if (chat) {
    const cari = (nama) => chat.querySelector(`[data-chat-${nama}]`);
    const tombol = cari("tombol");
    const angka = cari("angka");
    const kotak = cari("kotak");
    const isi = cari("isi");
    const form = cari("form");
    const input = form.querySelector("input");

    const alamat = chat.dataset.chat; // chat milik satu mahasiswa
    let belum = null;
    let terakhir = "";

    const ambil = (url) =>
        fetch(url, { headers: { Accept: "application/json" } }).then((r) =>
            r.ok ? r.json() : null,
        );

    const buat = (tag, kelas, teks = "") => {
        const el = document.createElement(tag);
        el.className = kelas;
        el.textContent = teks;
        return el;
    };

    function tampilPesan(daftar) {
        const tanda = String(daftar.length);
        if (tanda === terakhir) return;
        terakhir = tanda;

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
                "max-w-[80%] rounded-2xl px-3 py-2 text-sm wrap-anywhere " +
                    (p.saya
                        ? "bg-biru text-white"
                        : "border border-garis bg-white"),
            );
            balon.append(
                buat("div", "", p.isi),
                buat("div", "text-right text-[11px] opacity-70", p.jam),
            );
            baris.append(balon);
            isi.append(baris);
        });

        isi.scrollTop = isi.scrollHeight;
    }

    async function segarkan() {
        // Chat terbuka: ambil pesan (sekaligus ditandai sudah dibaca).
        if (!kotak.hidden) {
            const daftar = await ambil(alamat);
            if (daftar) tampilPesan(daftar);
            belum = 0;
            angka.hidden = true;
            return;
        }

        // Chat tertutup: cukup hitung pesan yang belum dibaca.
        const data = await ambil(`${alamat}/belum`);
        if (!data) return;

        if (belum !== null && data.belum > belum) ting();
        belum = data.belum;

        angka.textContent = data.belum > 99 ? "99+" : data.belum;
        angka.hidden = data.belum === 0;
    }

    tombol.addEventListener("click", () => {
        kotak.hidden = false;
        tombol.hidden = true;
        segarkan();
    });

    cari("tutup").addEventListener("click", () => {
        kotak.hidden = true;
        tombol.hidden = false;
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
        segarkan();
    });

    segarkan();
    setInterval(segarkan, 5000);
}
