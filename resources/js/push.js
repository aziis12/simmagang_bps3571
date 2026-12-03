const panel = document.querySelector("[data-push-kunci]");

if (
    panel &&
    panel.dataset.pushKunci &&
    "serviceWorker" in navigator &&
    "PushManager" in window &&
    "Notification" in window
) {
    const banner = document.getElementById("banner-push");
    const tombol = document.getElementById("tombol-push");
    const token = document.querySelector('meta[name="csrf-token"]').content;

    function ubahKunci(teks) {
        const isi = "=".repeat((4 - (teks.length % 4)) % 4);
        const base64 = (teks + isi).replace(/-/g, "+").replace(/_/g, "/");
        const mentah = atob(base64);

        return Uint8Array.from(mentah, (huruf) => huruf.charCodeAt(0));
    }

    function simpanKeServer(langganan) {
        const data = langganan.toJSON();
        data.contentEncoding = (PushManager.supportedContentEncodings || [
            "aes128gcm",
        ])[0];

        return fetch(panel.dataset.pushSimpan, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                Accept: "application/json",
                "X-CSRF-TOKEN": token,
            },
            body: JSON.stringify(data),
        });
    }

    async function mulai() {
        const pendaftaran = await navigator.serviceWorker.register("/sw.js");
        await navigator.serviceWorker.ready;

        const langganan = await pendaftaran.pushManager.getSubscription();

        if (langganan) {
            simpanKeServer(langganan);
            return;
        }

        if (Notification.permission !== "denied") {
            banner.hidden = false;
        }
    }

    tombol.addEventListener("click", async () => {
        try {
            const izin = await Notification.requestPermission();

            if (izin !== "granted") {
                banner.hidden = true;
                return;
            }

            const pendaftaran = await navigator.serviceWorker.ready;
            const langganan = await pendaftaran.pushManager.subscribe({
                userVisibleOnly: true,
                applicationServerKey: ubahKunci(panel.dataset.pushKunci),
            });

            await simpanKeServer(langganan);
            banner.hidden = true;
            alert("Notifikasi aktif di perangkat ini.");
        } catch (error) {
            alert("Gagal mengaktifkan notifikasi: " + error.message);
        }
    });

    mulai().catch(() => {});
}
