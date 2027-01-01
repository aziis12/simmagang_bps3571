// Semua dropdown memakai daftar pilihan yang sama. Select aslinya tetap dipakai form.
const hp = () => window.matchMedia("(max-width: 767px)").matches;

const panel = document.createElement("dialog");
panel.className =
    "fixed m-0 flex-col overflow-hidden rounded-2xl border border-garis bg-white p-2 text-teks shadow-xl outline-none open:flex backdrop:bg-transparent max-md:inset-x-0 max-md:top-auto max-md:bottom-0 max-md:w-full max-md:max-w-full max-md:rounded-b-none max-md:pb-[calc(0.5rem+env(safe-area-inset-bottom))] max-md:backdrop:bg-slate-900/30";
panel.innerHTML = `
    <input type="search" placeholder="Cari..." aria-label="Cari pilihan" autocomplete="off"
        class="mb-2 min-h-10 w-full flex-none rounded-xl bg-latar px-3 text-base outline-none">
    <div data-lenis-prevent class="max-h-64 overflow-y-auto overscroll-contain max-md:max-h-[45dvh]"></div>`;
document.body.append(panel);

const cari = panel.querySelector("input");
const daftar = panel.querySelector("div");
let aktif = null;

function buka(select) {
    if (select.disabled || panel.open) return;

    aktif = select;
    daftar.innerHTML = "";

    [...select.options].forEach((opsi) => {
        if (opsi.disabled || opsi.hidden) return;

        const dipilih = opsi.index === select.selectedIndex;
        const tombol = document.createElement("button");

        tombol.type = "button";
        tombol.className =
            "flex min-h-11 w-full cursor-pointer items-center justify-between gap-3 rounded-xl px-3 py-2 text-left text-sm outline-none hover:bg-latar focus-visible:bg-latar";
        if (dipilih)
            tombol.className += " bg-biru-muda font-semibold text-biru-tua";

        tombol.textContent = opsi.text.trim();
        if (dipilih)
            tombol.insertAdjacentHTML(
                "beforeend",
                '<i class="bi bi-check-lg"></i>',
            );

        tombol.addEventListener("click", () => {
            select.value = opsi.value;
            select.dispatchEvent(new Event("input", { bubbles: true }));
            select.dispatchEvent(new Event("change", { bubbles: true }));
            panel.close();
        });

        daftar.append(tombol);
    });

    cari.value = "";
    cari.hidden = daftar.children.length <= 8;
    panel.style.cssText = "";
    panel.showModal();

    if (!hp()) {
        const kotak = select.getBoundingClientRect();
        const lebar = Math.min(
            Math.max(kotak.width, 240),
            360,
            window.innerWidth - 16,
        );

        panel.style.width = lebar + "px";
        panel.style.left =
            Math.max(8, Math.min(kotak.left, window.innerWidth - lebar - 8)) +
            "px";

        // Kalau tidak muat di bawah, daftar dibuka ke atas.
        const muatBawah =
            kotak.bottom + panel.offsetHeight + 14 <= window.innerHeight;
        const atas = muatBawah
            ? kotak.bottom + 6
            : kotak.top - panel.offsetHeight - 6;

        panel.style.top = Math.max(8, atas) + "px";
    }

    const tujuan =
        daftar.querySelector(".bg-biru-muda") ?? daftar.firstElementChild;
    tujuan?.focus();
}

cari.addEventListener("input", () => {
    const kata = cari.value.trim().toLowerCase();

    [...daftar.children].forEach((tombol) => {
        tombol.style.display = tombol.textContent.toLowerCase().includes(kata)
            ? ""
            : "none";
    });
});

panel.addEventListener("keydown", (e) => {
    if (e.key !== "ArrowDown" && e.key !== "ArrowUp") return;

    e.preventDefault();

    const tampil = [...daftar.children].filter(
        (t) => t.style.display !== "none",
    );
    const urutan =
        tampil.indexOf(document.activeElement) +
        (e.key === "ArrowDown" ? 1 : -1);

    tampil[Math.max(0, Math.min(urutan, tampil.length - 1))]?.focus();
});

// Klik di luar daftar menutupnya.
panel.addEventListener(
    "click",
    (e) =>
        e.target === panel &&
        (e.offsetX < 0 ||
            e.offsetY < 0 ||
            e.offsetX > panel.offsetWidth ||
            e.offsetY > panel.offsetHeight) &&
        panel.close(),
);
panel.addEventListener("close", () => aktif?.focus({ preventScroll: true }));

// Di laptop daftar ikut ditutup kalau halaman digulir atau ukurannya berubah.
window.addEventListener(
    "wheel",
    (e) => panel.open && !daftar.contains(e.target) && panel.close(),
    { passive: true },
);
window.addEventListener("resize", () => !hp() && panel.open && panel.close());

const pilihan = (e) => e.target.closest?.("select:not([multiple])");

document.addEventListener("mousedown", (e) => pilihan(e) && e.preventDefault());

document.addEventListener("click", (e) => {
    const select = pilihan(e);

    if (!select) return;

    e.preventDefault();
    buka(select);
});

document.addEventListener("keydown", (e) => {
    const select = pilihan(e);

    if (!select || !["Enter", " ", "ArrowDown", "ArrowUp"].includes(e.key))
        return;

    e.preventDefault();
    buka(select);
});

// Di HP, cegah pemilih bawaan muncul. Geser layar tetap berjalan biasa.
let awal = 0;

document.addEventListener("touchstart", (e) => (awal = e.touches[0].clientY), {
    passive: true,
});

document.addEventListener(
    "touchend",
    (e) => {
        const select = pilihan(e);

        if (!select || Math.abs(e.changedTouches[0].clientY - awal) > 10)
            return;

        e.preventDefault();
        buka(select);
    },
    { passive: false },
);
