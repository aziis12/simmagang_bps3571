import { gsap } from "gsap";
import { ScrollTrigger } from "gsap/ScrollTrigger";
import { animate, hover, press } from "motion";

const tenang = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

if (document.getElementById("konten")) {
    if (tenang) {
        document.querySelectorAll(".kata").forEach((k) => k.classList.add("nyala"));
    } else {
        gsap.registerPlugin(ScrollTrigger);

        // GSAP: isi hero muncul saat halaman dibuka
        gsap.from("#konten h1", {
            clipPath: "inset(0 100% 0 0)",
            duration: 1,
            ease: "power3.out",
            clearProps: "clipPath",
        });

        gsap.from("#konten h1 ~ *", {
            opacity: 0,
            y: 24,
            duration: 0.7,
            delay: 0.3,
            stagger: 0.15,
            clearProps: "opacity,transform",
        });

        // GSAP: bagian lain muncul saat di-scroll
        const isi = gsap.utils.toArray("[data-muncul]");

        gsap.set(isi, { opacity: 0, y: 40, transition: "none" });

        ScrollTrigger.batch(isi, {
            start: "top 90%",
            once: true,
            onEnter: (kelompok) =>
                gsap.to(kelompok, {
                    opacity: 1,
                    y: 0,
                    duration: 0.7,
                    stagger: 0.12,
                    clearProps: "opacity,transform,transition",
                }),
        });

        // GSAP: tulisan tagline menyala mengikuti scroll
        gsap.set(".kata", { transition: "none" });
        gsap.to(".kata", {
            opacity: 1,
            stagger: 0.1,
            scrollTrigger: {
                trigger: ".kata",
                start: "top 80%",
                end: "top 40%",
                scrub: true,
            },
        });

        // Motion: kartu terangkat saat disentuh kursor
        hover("#layanan article, #cara li", (kartu) => {
            animate(kartu, { y: -6 }, { type: "spring", stiffness: 300 });

            return () => animate(kartu, { y: 0 });
        });

        // Motion: tombol membal saat ditekan
        press("#konten a.btn", (tombol) => {
            animate(tombol, { scale: 0.94 });

            return () => animate(tombol, { scale: 1 }, { type: "spring", stiffness: 500 });
        });
    }
}