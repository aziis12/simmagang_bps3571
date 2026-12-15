const utama = document.querySelector("main");

if (utama) {
    let tunda;

    function pasang() {
        const kerangka = document.createElement("div");
        kerangka.id = "kerangka";
        kerangka.className = "px-4 py-4 md:px-8";
        kerangka.innerHTML = `
            <div class="mb-3 grid grid-cols-2 gap-3 md:grid-cols-3">
                <div class="skeleton h-20"></div>
                <div class="skeleton h-20"></div>
                <div class="skeleton col-span-2 h-20 md:col-span-1"></div>
            </div>
            <div class="skeleton mb-3 h-36"></div>
            <div class="skeleton h-56"></div>`;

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

            lepas();
            tunda = setTimeout(pasang, 150);
        });
    });

    window.addEventListener("pageshow", lepas);
}

document.querySelectorAll("img").forEach((gambar) => {
    if (gambar.complete) return;

    const selesai = () => gambar.classList.remove("gambar-memuat");

    gambar.classList.add("gambar-memuat");
    gambar.addEventListener("load", selesai);
    gambar.addEventListener("error", selesai);
});
