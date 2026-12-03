const form = document.getElementById("form-absen");

if (form) {
    const tombol = document.getElementById("tombol-absen");
    const info = document.getElementById("info-lokasi");
    const alasan = document.getElementById("pilih-alasan");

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

    function berhasil(posisi) {
        const { latitude, longitude, accuracy } = posisi.coords;
        form.latitude.value = latitude;
        form.longitude.value = longitude;
        form.akurasi.value = accuracy;

        const jarak = hitungJarak(latitude, longitude);

        if (jarak > Number(form.dataset.batas)) {
            mintaAlasan(
                "Kamu di luar jangkauan, sekitar " +
                    jarak +
                    " meter dari kantor.",
            );
        } else {
            info.textContent = "Mengirim presensi...";
            form.submit();
        }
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
