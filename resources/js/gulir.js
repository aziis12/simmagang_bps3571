import Lenis from "lenis";
import "lenis/dist/lenis.css";

const tenang = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

if (document.getElementById("konten") && !tenang) {
    document.documentElement.style.scrollBehavior = "auto";

    new Lenis({
        autoRaf: true,
        anchors: true,
        prevent: (elemen) => elemen.id === "panel",
    });
}
