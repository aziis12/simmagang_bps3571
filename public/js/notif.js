const panel = document.querySelector("[data-notif]");

if (panel) {
    function segarkan() {
        fetch(panel.dataset.notif, { headers: { Accept: "application/json" } })
            .then((respon) => (respon.ok ? respon.json() : null))
            .then((data) => {
                if (!data) return;

                document.querySelectorAll("[data-badge]").forEach((el) => {
                    const jumlah = data[el.dataset.badge] || 0;
                    el.textContent = jumlah;
                    el.hidden = jumlah === 0;
                });
            })
            .catch(() => {});
    }

    setInterval(segarkan, 20000);

    document.addEventListener("visibilitychange", () => {
        if (!document.hidden) segarkan();
    });
}
