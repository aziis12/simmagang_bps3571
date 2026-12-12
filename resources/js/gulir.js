import Lenis from "lenis";
import "lenis/dist/lenis.css";

if (document.getElementById("alur")) {
    document.documentElement.style.scrollBehavior = "auto";

    new Lenis({
        autoRaf: true,
        anchors: true,
    });
}
