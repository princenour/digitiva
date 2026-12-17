/** Effet 3D « tilt » + bordure lumineuse qui suit le pointeur. Souris uniquement (pas de tactile). */
export function initTilt() {
    if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches) return;

    document.querySelectorAll('[data-tilt]').forEach((el) => {
        let frame = null;
        const max = 7; // degrés

        const move = (e) => {
            // Pendant l'apparition (GSAP gère le transform), on n'incline pas.
            if (document.documentElement.classList.contains('js-anim') && el.hasAttribute('data-reveal') && !el.classList.contains('is-revealed')) return;
            if (frame) return;
            frame = requestAnimationFrame(() => {
                frame = null;
                const r = el.getBoundingClientRect();
                const px = (e.clientX - r.left) / r.width;
                const py = (e.clientY - r.top) / r.height;
                el.style.setProperty('--mx', `${px * 100}%`);
                el.style.setProperty('--my', `${py * 100}%`);
                el.style.transform = `perspective(900px) rotateX(${(0.5 - py) * max}deg) rotateY(${(px - 0.5) * max}deg) translateY(-2px)`;
            });
        };
        const leave = () => {
            if (frame) { cancelAnimationFrame(frame); frame = null; }
            el.style.transform = '';
        };

        el.addEventListener('pointermove', move);
        el.addEventListener('pointerleave', leave);
        el.addEventListener('blur', leave, true);
    });
}
