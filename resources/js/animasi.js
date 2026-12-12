import { gsap } from "gsap";
import { ScrollTrigger } from "gsap/ScrollTrigger";
import { SplitText } from "gsap/SplitText";

const tenang = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

if (document.getElementById("alur") && !tenang) {
    gsap.registerPlugin(ScrollTrigger, SplitText);

    const judul = document.querySelector("section:first-of-type h1");

    gsap.set(judul, { opacity: 0 });

    document.fonts.ready.then(() => {
        const teks = SplitText.create(judul, {
            type: "words,chars",
            mask: "words",
        });

        gsap.set(judul, { opacity: 1 });
        gsap.from(teks.chars, {
            yPercent: 100,
            duration: 0.6,
            ease: "back.out(1.7)",
            stagger: 0.03,
        });
    });

    gsap.from(
        "section:first-of-type > div > div > span, " +
            "section:first-of-type h1 ~ *, " +
            "section:first-of-type > div > div + div",
        {
            opacity: 0,
            y: 30,
            duration: 0.8,
            delay: 0.5,
            stagger: 0.15,
            clearProps: "all",
        },
    );

    const isi = gsap.utils.toArray(
        "#alur .mb-9, #alur .grid > div, " +
            "#persyaratan .mb-9, #persyaratan .grid > div, " +
            "#bidang .mb-9, #bidang .grid > div, " +
            "#tentang > div > div, " +
            "section > .rounded-3xl, " +
            "#kontak .mb-9, #kontak .grid > div",
    );

    gsap.set(isi, { opacity: 0, y: 40, transition: "none" });

    ScrollTrigger.batch(isi, {
        start: "top 90%",
        once: true,
        onEnter: (kelompok) =>
            gsap.to(kelompok, {
                opacity: 1,
                y: 0,
                duration: 0.7,
                stagger: { amount: 0.4 },
                clearProps: "all",
            }),
    });
}
