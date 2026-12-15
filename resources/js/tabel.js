// Memberi label pada setiap sel tabel supaya di HP tampil sebagai kartu, bukan tabel yang harus digeser.
document.querySelectorAll(".tabel table").forEach((tabel) => {
    const judul = [...tabel.querySelectorAll("thead th")].map((th) =>
        th.textContent.trim(),
    );

    tabel.querySelectorAll("tbody tr").forEach((baris) => {
        [...baris.children].forEach((sel, urutan) => {
            if (sel.hasAttribute("colspan") || sel.dataset.label !== undefined) return;

            sel.dataset.label = judul[urutan] ?? "";

            if (!sel.textContent.trim() && !sel.children.length) {
                sel.classList.add("kosong");
            }
        });
    });
});