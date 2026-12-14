<script>
    const tombol = document.getElementById('tombol-menu');
    const panel = document.getElementById('panel');

    function aturMenu(buka) {
        tombol.classList.toggle('buka', buka);
        panel.classList.toggle('buka', buka);
        tombol.setAttribute('aria-expanded', buka);
        tombol.setAttribute('aria-label', buka ? 'Tutup menu' : 'Buka menu');
        document.body.style.overflow = buka ? 'hidden' : '';
    }

    tombol.addEventListener('click', () => aturMenu(!panel.classList.contains('buka')));
    panel.querySelectorAll('a').forEach((a) => a.addEventListener('click', () => aturMenu(false)));
    document.addEventListener('keydown', (e) => e.key === 'Escape' && aturMenu(false));

    const penanda = new IntersectionObserver((daftar) => {
        daftar.forEach((d) => {
            document.querySelector(`.menu-atas[href="#${d.target.id}"]`)?.classList.toggle('aktif', d.isIntersecting);
        });
    }, { rootMargin: '-40% 0px -55% 0px' });
    document.querySelectorAll('section[id]').forEach((s) => penanda.observe(s));
</script>