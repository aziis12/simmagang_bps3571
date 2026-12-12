const utama = document.querySelector("main");

if (utama) {
    let tunda;

    function pasang() {
        const kerangka = document.createElement("div");
        kerangka.id = "kerangka";
        kerangka.innerHTML = `
            <div class="mb-5 grid gap-4 md:grid-cols-3">
                <div class="skeleton h-24"></div>
                <div class="skeleton h-24"></div>
                <div class="skeleton h-24"></div>
            </div>
            <div class="skeleton mb-5 h-40"></div>
            <div class="skeleton h-64"></div>`;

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