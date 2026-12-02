self.addEventListener("push", (event) => {
    const data = event.data ? event.data.json() : {};

    event.waitUntil(
        self.registration.showNotification(data.judul || "SIMMAGANG", {
            body: data.isi || "",
            data: { link: data.link || "/" },
        }),
    );
});

self.addEventListener("notificationclick", (event) => {
    event.notification.close();

    event.waitUntil(clients.openWindow(event.notification.data.link));
});
