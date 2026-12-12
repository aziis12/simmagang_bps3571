import { animate } from "motion";

const tenang = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

if (!tenang) {
    document
        .querySelectorAll(
            "main strong.text-2xl, main strong.text-3xl, main strong.text-4xl",
        )
        .forEach((el) => {
            const cocok = el.textContent.trim().match(/^(\d+)(%?)$/);

            if (!cocok || cocok[1] === "0") return;

            const [, angka, persen] = cocok;

            animate(0, Number(angka), {
                duration: 1,
                ease: "easeOut",
                onUpdate: (nilai) => {
                    el.textContent = Math.round(nilai) + persen;
                },
            });
        });
}
