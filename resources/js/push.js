const panel = document.querySelector("[data-push-kunci]");
const tombol = document.getElementById("tombol-push");
const status = document.getElementById("status-push");

function tulis(teks) {
    if (status) status.textContent = teks;
}

function selesai() {
    tulis("Sudah aktif di perangkat ini.");
    if (tombol) tombol.hidden = true;
}

const didukung =
    panel &&
    panel.dataset.pushKunci &&
    "serviceWorker" in navigator &&
    "PushManager" in window &&
    "Notification" in window;

if (didukung) {
    const token = document.querySelector('meta[name="csrf-token"]').content;

    function ubahKunci(teks) {
        const isi = "=".repeat((4 - (teks.length % 4)) % 4);
        const base64 = (teks + isi).replace(/-/g, "+").replace(/_/g, "/");

        return Uint8Array.from(atob(base64), (huruf) => huruf.charCodeAt(0));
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
        const pendaftaran = await navigator.serviceWorker.register(
            panel.dataset.pushSw,
        );
        const langganan = await pendaftaran.pushManager.getSubscription();

        if (langganan) {
            await simpanKeServer(langganan);
            selesai();
        } else if (Notification.permission === "denied") {
            tulis(
                "Notifikasi diblokir. Buka pengaturan situs di browser, lalu pilih Izinkan.",
            );
        }
    }

    tombol?.addEventListener("click", async () => {
        try {
            if ((await Notification.requestPermission()) !== "granted") {
                tulis(
                    "Belum aktif. Pilih Izinkan kalau mau menerima notifikasi.",
                );
                return;
            }

            const pendaftaran = await navigator.serviceWorker.ready;
            const langganan = await pendaftaran.pushManager.subscribe({
                userVisibleOnly: true,
                applicationServerKey: ubahKunci(panel.dataset.pushKunci),
            });

            await simpanKeServer(langganan);
            selesai();
        } catch (error) {
            tulis("Gagal mengaktifkan: " + error.message);
        }
    });

    mulai().catch(() => {});
} else if (tombol) {
    tombol.hidden = true;
    tulis(
        "Perangkat ini belum mendukung. Notifikasi di dalam web tetap jalan.",
    );
}
