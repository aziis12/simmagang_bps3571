const form = document.getElementById("form-absen");

if (form) {
    const tombol = document.getElementById("tombol-absen");
    const info = document.getElementById("info-lokasi");
    const alasan = document.getElementById("pilih-alasan");
    const pesanAlasan = document.getElementById("pesan-alasan");

    function hitungJarak(latitude, longitude) {
        const rad = (derajat) => (derajat * Math.PI) / 180;
        const lat1 = rad(form.dataset.latitude);
        const lat2 = rad(latitude);
        const selisihLng = rad(longitude - form.dataset.longitude);
        const a =
            Math.sin((lat2 - lat1) / 2) ** 2 +
            Math.cos(lat1) * Math.cos(lat2) * Math.sin(selisihLng / 2) ** 2;

        return Math.round(6371000 * 2 * Math.asin(Math.sqrt(a)));
    }

    function mintaAlasan(pesan) {
        info.textContent = pesan;
        alasan.hidden = false;
        tombol.disabled = false;
    }

    function terlambatMasuk() {
        if (form.dataset.waktu !== "masuk") {
            return false;
        }

        const sekarang = new Date();
        const jamSekarang =
            String(sekarang.getHours()).padStart(2, "0") +
            ":" +
            String(sekarang.getMinutes()).padStart(2, "0");

        return jamSekarang > form.dataset.batasMasuk;
    }

    function berhasil(posisi) {
        const { latitude, longitude, accuracy } = posisi.coords;
        form.latitude.value = latitude;
        form.longitude.value = longitude;
        form.akurasi.value = accuracy;

        const jarak = hitungJarak(latitude, longitude);

        if (jarak > Number(form.dataset.batas)) {
            pesanAlasan.textContent =
                "Kamu di luar jangkauan. Wajib tulis alasannya.";
            mintaAlasan(
                "Kamu di luar jangkauan, sekitar " +
                    jarak +
                    " meter dari kantor.",
            );
            return;
        }

        if (terlambatMasuk()) {
            pesanAlasan.textContent =
                "Kamu terlambat meskipun berada di dalam jangkauan. Wajib tulis alasan keterlambatan.";
            mintaAlasan(
                "Kamu terlambat, tetapi lokasi sudah berada di dalam jangkauan.",
            );
            return;
        }

        info.textContent = "Mengirim presensi...";
        alasan.hidden = true;
        form.submit();
    }

    function gagal() {
        form.latitude.value = "";
        form.longitude.value = "";
        form.akurasi.value = "";
        mintaAlasan(
            "Lokasi tidak tersedia. Aktifkan GPS dan izin lokasi, lalu tekan tombol lagi.",
        );
    }

    tombol.addEventListener("click", () => {
        tombol.disabled = true;
        alasan.hidden = true;
        info.textContent = "Mengambil lokasi...";

        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(berhasil, gagal, {
                enableHighAccuracy: true,
                timeout: 15000,
                maximumAge: 0,
            });
        } else {
            gagal();
        }
    });
}
