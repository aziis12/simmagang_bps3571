const utama = document.querySelector("main");

/* ---------- Bahan dasar ---------- */
const blok = (kelas) => `<div class="skeleton ${kelas}"></div>`;
const garis = (lebar = "w-full", tinggi = "h-3") =>
    blok(`${tinggi} ${lebar} rounded-full`);
const bulat = (ukuran) => blok(`${ukuran} flex-none rounded-full`);
const ulang = (jumlah, buat) =>
    Array.from({ length: jumlah }, (_, urutan) => buat(urutan)).join("");

const kartu = (isi, judul = false) =>
    `<div class="mb-3 rounded-2xl border border-garis bg-white p-4 md:mb-4 md:p-5">${
        judul ? `<div class="mb-4">${garis("w-32", "h-4")}</div>` : ""
    }${isi}</div>`;

const isian = () =>
    `<div class="mb-4">${garis("w-24")}<div class="mt-2">${blok("h-12 w-full rounded-xl")}</div></div>`;
const areaTeks = (tinggi = "h-28") =>
    `<div class="mb-4">${garis("w-24")}<div class="mt-2">${blok(`${tinggi} w-full rounded-xl`)}</div></div>`;
const tombol = (lebar = "w-32") => blok(`h-11 ${lebar} rounded-xl`);
const tombolKecil = (lebar = "w-28") => blok(`h-9 ${lebar} rounded-xl`);
const chip = (lebar = "w-16") => blok(`h-6 ${lebar} rounded-full`);
const ubin = (tinggi = "h-14") => blok(`${tinggi} rounded-xl`);
const saring = (jumlah = 4) =>
    `<div class="mb-3 flex flex-wrap gap-2">${ulang(jumlah, () => blok("h-9 w-24 rounded-full"))}</div>`;

const barisOrang = () =>
    `<div class="flex items-center gap-3 border-t border-garis py-3 first:border-0 first:pt-0 last:pb-0">
        ${bulat("size-11")}
        <div class="flex-1 space-y-2">${garis("w-2/3", "h-4")}${garis("w-1/2")}${garis("w-1/3")}</div>
        ${chip()}
    </div>`;

const barisRiwayat = () =>
    `<div class="flex items-center gap-3 border-t border-garis py-2.5 first:border-0">
        ${blok("h-10 w-10 flex-none rounded-lg")}
        <div class="flex-1">${garis("w-1/2", "h-4")}</div>
        ${chip()}
    </div>`;

/* ---------- Mahasiswa ---------- */
const dashboardMahasiswa = () =>
    blok("mb-3 h-32 w-full rounded-2xl md:h-36") +
    kartu(
        `<div class="flex items-end justify-between">
            <div class="space-y-2">${garis("w-24")}${blok("h-8 w-16 rounded-lg")}</div>
            ${garis("w-28")}
        </div>
        <div class="mt-3">${blok("h-2.5 w-full rounded-full")}</div>
        <div class="mt-2">${garis("w-1/2", "h-2.5")}</div>`,
    ) +
    kartu(
        `<div class="grid grid-cols-4 gap-2">${ulang(4, () => ubin())}</div>`,
        true,
    ) +
    kartu(
        `<div class="flex justify-between gap-2">${garis("w-1/2", "h-4")}${chip()}</div>
        <div class="mt-3 space-y-2">${garis("w-1/3")}${garis("w-1/4")}</div>
        <div class="mt-4 flex gap-2">${tombolKecil("w-32")}${tombolKecil()}</div>`,
        true,
    );

const pengajuanMahasiswa = () =>
    `<div class="mb-3">${tombol("w-40")}</div>` +
    ulang(2, () =>
        kartu(
            `<div class="flex items-start justify-between gap-2">${garis("w-2/3", "h-4")}${chip()}</div>
            <div class="mt-3 space-y-2">${garis("w-1/3")}${garis("w-1/4")}</div>
            <div class="mt-4 flex gap-2">${tombolKecil("w-20")}${tombolKecil("w-16")}</div>`,
        ),
    );

const formPengajuan = () =>
    kartu(
        `<div class="grid gap-x-4 md:grid-cols-2">${ulang(8, isian)}</div>`,
        true,
    ) +
    kartu(
        `<div class="grid gap-x-4 md:grid-cols-2">${ulang(2, isian)}</div>${isian()}`,
        true,
    ) +
    kartu(ulang(3, isian), true) +
    kartu(areaTeks("h-24"), true) +
    `<div class="flex gap-2">${tombol("w-40")}${tombol("w-24")}</div>`;

const presensiMahasiswa = () =>
    kartu(
        `<div class="mb-3 grid grid-cols-2 gap-2.5">${ulang(2, () => ubin("h-20"))}</div>
        ${blok("h-11 w-full rounded-xl")}
        <div class="mt-2">${garis("w-1/3", "h-2.5")}</div>
        <div class="mt-3">${blok("h-11 w-full rounded-xl")}</div>`,
        true,
    ) +
    kartu(
        `<div class="grid grid-cols-4 gap-2">${ulang(4, () => ubin())}</div>`,
        true,
    ) +
    kartu(ulang(5, barisRiwayat), true);

const logbookMahasiswa = () =>
    kartu(`${areaTeks()}${blok("h-11 w-full rounded-xl")}`, true) +
    kartu(
        ulang(
            3,
            () =>
                `<div class="border-t border-garis py-3 first:border-0 first:pt-0">
                    <div class="flex justify-between gap-2">${garis("w-1/3", "h-4")}${chip()}</div>
                    <div class="mt-2 space-y-2">${garis("w-full")}${garis("w-2/3")}</div>
                </div>`,
        ),
        true,
    );

const profilMahasiswa = () =>
    kartu(
        `<div class="flex items-start gap-4">
            ${blok("aspect-[3/4] w-24 flex-none rounded-xl")}
            <div class="flex-1 space-y-2">${garis("w-full")}${garis("w-2/3")}</div>
        </div>
        <div class="mt-4">${isian()}${blok("h-11 w-full rounded-xl")}</div>`,
        true,
    ) +
    kartu(
        `<div class="grid gap-x-4 md:grid-cols-2">${ulang(8, isian)}</div>${tombol()}`,
        true,
    ) +
    kartu(
        `${isian()}<div class="grid gap-x-4 md:grid-cols-2">${ulang(2, isian)}</div>${tombol("w-40")}`,
        true,
    );

/* ---------- Admin ---------- */
const dashboardAdmin = () =>
    `<div class="mb-3 grid grid-cols-3 gap-2.5">${ulang(3, () => ubin("h-16"))}</div>` +
    kartu(
        `<div class="flex flex-wrap gap-2">${ulang(6, () => chip("w-28"))}</div>
        <div class="mt-3">${garis("w-24")}</div>`,
        true,
    ) +
    kartu(
        ulang(
            3,
            () =>
                `<div class="flex items-center gap-3 border-t border-garis py-3 first:border-0 first:pt-0 last:pb-0">
                    ${bulat("size-9")}${`<div class="flex-1">${garis("w-1/2", "h-4")}</div>`}${chip("w-10")}
                </div>`,
        ),
        true,
    ) +
    kartu(
        ulang(
            3,
            () =>
                `<div class="flex items-center gap-3 border-t border-garis py-2.5 first:border-0 first:pt-0 last:pb-0">
                    ${bulat("size-10")}<div class="flex-1 space-y-2">${garis("w-1/2", "h-4")}${garis("w-1/3")}</div>
                </div>`,
        ),
        true,
    );

const daftarOrang = () => saring() + kartu(ulang(5, barisOrang));

const detailPengajuan = () =>
    kartu(
        `<div class="flex items-start gap-4">
            ${blok("aspect-[3/4] w-20 flex-none rounded-xl")}
            <div class="flex-1 space-y-2">${chip()}${garis("w-2/3", "h-5")}${garis("w-1/2")}</div>
        </div>
        <div class="mt-4 space-y-3">${ulang(8, () => `<div class="flex gap-3">${garis("w-20")}${garis("w-1/2")}</div>`)}</div>
        <div class="mt-4 flex gap-2">${tombolKecil("w-20")}${tombolKecil("w-16")}</div>`,
    ) +
    kartu(
        `${isian()}${isian()}${areaTeks("h-16")}<div class="flex gap-2">${tombol("w-28")}${tombol("w-28")}</div>`,
        true,
    );

const rekapPeserta = () =>
    kartu(
        `<div class="flex items-start justify-between gap-3">
            <div class="space-y-2">${chip()}${garis("w-48")}${garis("w-32")}${garis("w-40")}</div>
            ${tombolKecil("w-24")}
        </div>
        <div class="mt-3 flex gap-2.5">${blok("h-11 flex-1 rounded-xl")}${tombol("w-28")}</div>`,
    ) +
    kartu(
        `<div class="flex flex-wrap gap-2">${ulang(4, () => chip("w-28"))}</div>`,
        true,
    ) +
    kartu(
        ulang(
            4,
            () =>
                `<div class="border-t border-garis py-3 first:border-0 first:pt-0">
                    <div class="flex justify-between gap-2">${garis("w-1/3", "h-4")}${chip()}</div>
                    <div class="mt-2 grid grid-cols-2 gap-3">${garis("w-2/3")}${garis("w-2/3")}</div>
                </div>`,
        ),
        true,
    );

const presensiAdmin = () =>
    kartu(
        `<div class="flex items-center gap-2.5">${blok("h-11 flex-1 rounded-xl")}${tombol("w-28")}</div>`,
    ) +
    `<div class="mb-3 grid grid-cols-2 gap-2.5 md:grid-cols-4">${ulang(4, () => ubin("h-16 rounded-2xl"))}</div>` +
    kartu(
        `<div class="mb-3 hidden gap-4 md:flex">${ulang(5, () => garis("w-24", "h-4"))}</div>
        ${ulang(
            5,
            () =>
                `<div class="flex items-center gap-4 border-t border-garis py-3">
                    <div class="flex-1 space-y-2">${garis("w-1/2", "h-4")}${garis("w-1/3")}</div>
                    ${chip()}${garis("w-16")}${garis("w-16")}${tombolKecil("w-24")}
                </div>`,
        )}`,
        true,
    );

const bidang = () =>
    kartu(
        `<div class="flex gap-2.5">${blok("h-11 flex-1 rounded-xl")}${tombol("w-24")}</div>`,
        true,
    ) +
    kartu(
        ulang(
            4,
            () =>
                `<div class="mb-2.5 rounded-xl border border-garis p-3">
                    ${blok("h-11 w-full rounded-xl")}
                    <div class="mt-2.5 flex items-center gap-3">${garis("w-16", "h-4")}${garis("w-20")}
                        <div class="ml-auto flex gap-2">${tombolKecil("w-16")}${tombolKecil("w-16")}</div>
                    </div>
                </div>`,
        ),
        true,
    );

const tampilan = () =>
    garis("mb-3 w-2/3") +
    ulang(3, () =>
        kartu(
            `<div class="mb-3">${garis("w-40", "h-4")}</div>${isian()}${areaTeks("h-20")}${tombol("w-36")}
                <div class="mt-4 border-t border-garis pt-4">${garis("w-32", "h-4")}
                    <div class="mt-3">${blok("h-32 w-full max-w-xs rounded-xl")}</div>
                </div>`,
        ),
    );

const pengaturan = () =>
    kartu(
        `<div class="grid gap-x-4 md:grid-cols-2">${ulang(6, isian)}</div>${tombol("w-28")}`,
    );

/* ---------- Umum ---------- */
const notifikasi = () =>
    ulang(
        6,
        () =>
            `<div class="mb-2 flex gap-3 rounded-2xl border border-garis bg-white p-3.5">
                ${bulat("mt-1.5 size-2")}
                <div class="flex-1 space-y-2">${garis("w-1/2", "h-4")}${garis("w-full")}${garis("w-1/4", "h-2.5")}</div>
            </div>`,
    );

const password = () =>
    kartu(`${isian()}${isian()}${isian()}${tombol("w-28")}`, true);

const umum = () =>
    blok("mb-3 h-28 w-full rounded-2xl") +
    kartu(
        `<div class="space-y-3">${garis("w-1/2", "h-4")}${garis()}${garis("w-2/3")}</div>`,
    );

/* ---------- Pilih template sesuai alamat tujuan ---------- */
const daftarRute = [
    [/^\/mahasiswa\/?$/, dashboardMahasiswa],
    [/^\/mahasiswa\/pengajuan\/buat/, formPengajuan],
    [/^\/mahasiswa\/pengajuan/, pengajuanMahasiswa],
    [/^\/mahasiswa\/presensi/, presensiMahasiswa],
    [/^\/mahasiswa\/logbook/, logbookMahasiswa],
    [/^\/mahasiswa\/profil/, profilMahasiswa],
    [/^\/admin\/?$/, dashboardAdmin],
    [/^\/admin\/pengajuan\/\d+/, detailPengajuan],
    [/^\/admin\/pengajuan/, daftarOrang],
    [/^\/admin\/presensi\/peserta/, rekapPeserta],
    [/^\/admin\/presensi/, presensiAdmin],
    [/^\/admin\/logbook\/peserta/, rekapPeserta],
    [/^\/admin\/logbook/, daftarOrang],
    [/^\/admin\/bidang/, bidang],
    [/^\/admin\/tampilan/, tampilan],
    [/^\/admin\/pengaturan/, pengaturan],
    [/^\/notifikasi/, notifikasi],
    [/^\/password/, password],
];

function pilihTemplate(alamat) {
    const cocok = daftarRute.find(([pola]) => pola.test(alamat));

    return cocok ? cocok[1] : umum;
}

if (utama) {
    let tunda;

    function pasang(alamat) {
        const kerangka = document.createElement("div");
        kerangka.id = "kerangka";
        kerangka.className = "px-4 pt-4 pb-28 md:px-8 md:pt-6 md:pb-10";
        kerangka.setAttribute("aria-hidden", "true");
        kerangka.innerHTML = pilihTemplate(alamat)();

        utama.classList.add("memuat");
        utama.appendChild(kerangka);
    }

    function lepas() {
        clearTimeout(tunda);
        utama.classList.remove("memuat");
        document.getElementById("kerangka")?.remove();
    }

    document.querySelectorAll("nav a").forEach((tautan) => {
        tautan.addEventListener("click", (event) => {
            if (event.ctrlKey || event.metaKey || event.shiftKey) return;

            const tujuan = new URL(tautan.href, window.location.href);

            if (tujuan.origin !== window.location.origin) return;

            lepas();
            tunda = setTimeout(() => pasang(tujuan.pathname), 150);
        });
    });

    window.addEventListener("pageshow", lepas);
}

/* Efek memuat pada gambar, kecuali yang diberi data-tanpa-skeleton */
document
    .querySelectorAll("img:not([data-tanpa-skeleton])")
    .forEach((gambar) => {
        if (gambar.complete) return;

        const selesai = () => gambar.classList.remove("gambar-memuat");

        gambar.classList.add("gambar-memuat");
        gambar.addEventListener("load", selesai);
        gambar.addEventListener("error", selesai);
    });
