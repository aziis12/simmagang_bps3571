let suara;

function siapkanSuara() {
    const Konteks = window.AudioContext || window.webkitAudioContext;

    if (Konteks && !suara) suara = new Konteks();

    return suara;
}

export function ting() {
    const konteks = siapkanSuara();

    if (!konteks) return;

    konteks.resume().then(() => {
        [880, 1320].forEach((nada, urutan) => {
            const mulai = konteks.currentTime + urutan * 0.18;
            const osilator = konteks.createOscillator();
            const volume = konteks.createGain();

            osilator.frequency.value = nada;
            volume.gain.setValueAtTime(0.2, mulai);
            volume.gain.exponentialRampToValueAtTime(0.001, mulai + 0.3);
            osilator.connect(volume).connect(konteks.destination);
            osilator.start(mulai);
            osilator.stop(mulai + 0.3);
        });
    });
}

export function tampilkanToast(judul, isi = "", link = null) {
    let wadah = document.getElementById("wadah-toast");

    if (!wadah) {
        wadah = document.createElement("div");
        wadah.id = "wadah-toast";
        wadah.className =
            "pointer-events-none fixed top-4 right-4 left-4 z-50 flex flex-col items-end gap-2";
        document.body.appendChild(wadah);
    }

    const toast = document.createElement(link ? "a" : "div");
    toast.className =
        "pointer-events-auto block w-full max-w-sm rounded-2xl border-2 border-biru bg-white px-4 py-3 text-sm text-teks shadow-xl";

    if (link) toast.href = link;

    const kepala = document.createElement("strong");
    kepala.className = "block";
    kepala.textContent = judul;
    toast.appendChild(kepala);

    if (isi) {
        const badan = document.createElement("span");
        badan.className = "text-abu";
        badan.textContent = isi;
        toast.appendChild(badan);
    }

    wadah.appendChild(toast);
    setTimeout(() => toast.remove(), 6000);
}

document.addEventListener("pointerdown", () => siapkanSuara()?.resume());

const sukses = document.querySelector("[data-sukses]");

if (sukses) {
    tampilkanToast(sukses.dataset.sukses);
    ting();
}
