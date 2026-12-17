import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { initTilt } from './tilt';

gsap.registerPlugin(ScrollTrigger);

const root = document.documentElement;
const $$ = (s, c = document) => [...c.querySelectorAll(s)];

/** Intro du logo : lettres qui s'assemblent (accueil, une fois par session). */
function logoIntro() {
    if (!document.getElementById('hero')) return;
    try { if (sessionStorage.getItem('digitiva:intro')) return; sessionStorage.setItem('digitiva:intro', '1'); } catch (e) { return; }

    const el = document.querySelector('[data-logo-text]');
    if (!el) return;
    const text = el.textContent.trim();
    el.innerHTML = [...text].map((c) => `<span aria-hidden="true" style="display:inline-block">${c}</span>`).join('');
    gsap.from(el.children, { y: -16, opacity: 0, rotateX: -90, transformOrigin: '50% 100%', stagger: 0.06, duration: 0.7, ease: 'back.out(2)', delay: 0.1 });
}

/** Texte principal du hero : apparition progressive. */
function heroIntro() {
    const lines = $$('[data-hero-line]');
    if (!lines.length) return;
    gsap.fromTo(lines, { opacity: 0, y: 36 }, { opacity: 1, y: 0, duration: 1, stagger: 0.12, ease: 'power3.out', delay: 0.2, clearProps: 'transform' });
}

/** Apparition progressive au défilement. */
function reveals() {
    ScrollTrigger.batch('[data-reveal]', {
        start: 'top 90%',
        once: true,
        onEnter: (batch) => gsap.to(batch, {
            opacity: 1, y: 0, duration: 0.7, stagger: 0.09, ease: 'power2.out', overwrite: true,
            onComplete: () => batch.forEach((el) => { el.classList.add('is-revealed'); gsap.set(el, { clearProps: 'transform,opacity' }); }),
        }),
    });
}

/** Profondeur : le fond 3D défile plus lentement que le contenu. */
function parallax() {
    const bg = document.querySelector('[data-hero-3d]');
    if (!bg) return;
    gsap.to(bg, { yPercent: 18, ease: 'none', scrollTrigger: { trigger: '#hero', start: 'top top', end: 'bottom top', scrub: true } });
}

/** Barre de navigation adaptative : se replie en descendant, revient en remontant. */
function adaptiveHeader() {
    const header = document.querySelector('[data-site-header]');
    if (!header) return;
    let last = window.scrollY;
    let ticking = false;

    const update = () => {
        const y = window.scrollY;
        header.classList.toggle('is-scrolled', y > 24);
        const mobileNav = header.querySelector('#mobile-nav');
        const menuOpen = !!mobileNav && mobileNav.offsetParent !== null;
        const focusInside = header.contains(document.activeElement);
        header.classList.toggle('header-hidden', y > 240 && y > last + 4 && !menuOpen && !focusInside);
        if (y < last - 4) header.classList.remove('header-hidden');
        last = y;
        ticking = false;
    };
    window.addEventListener('scroll', () => { if (!ticking) { ticking = true; requestAnimationFrame(update); } }, { passive: true });
    header.addEventListener('focusin', () => header.classList.remove('header-hidden'));
    update();
}

/** Indicateur de progression de lecture. */
function progressBar() {
    const bar = document.getElementById('scroll-progress');
    if (!bar) return;
    gsap.to(bar, { scaleX: 1, ease: 'none', scrollTrigger: { start: 0, end: 'max', scrub: 0.3 } });
}

/** Indicateur glissant sous le lien de navigation survolé / actif. */
function navIndicator() {
    const nav = document.querySelector('[data-nav]');
    const bar = nav?.querySelector('[data-nav-indicator]');
    if (!bar) return;
    const links = $$('[data-nav-link]', nav);
    const active = () => links.find((l) => l.getAttribute('aria-current') === 'page');

    const to = (link, instant = false) => {
        if (!link) { gsap.to(bar, { opacity: 0, duration: 0.2 }); return; }
        const n = nav.getBoundingClientRect(); const r = link.getBoundingClientRect();
        gsap.to(bar, { x: r.left - n.left + 12, width: r.width - 24, opacity: 1, duration: instant ? 0 : 0.35, ease: 'power3.out' });
    };
    links.forEach((l) => { l.addEventListener('pointerenter', () => to(l)); l.addEventListener('focus', () => to(l)); });
    nav.addEventListener('pointerleave', () => to(active()));
    nav.addEventListener('focusout', () => to(active()));
    window.addEventListener('resize', () => to(active(), true));
    to(active(), true);
}

/** Icônes « dessinées » quand elles entrent à l'écran. */
function drawIcons() {
    $$('[data-draw]').forEach((svg) => {
        const parts = $$('path,circle,rect,line,polyline', svg).filter((p) => typeof p.getTotalLength === 'function');
        parts.forEach((p) => { const len = Math.ceil(p.getTotalLength()) + 1; p.style.strokeDasharray = len; p.style.strokeDashoffset = len; });
        ScrollTrigger.create({
            trigger: svg, start: 'top 92%', once: true,
            onEnter: () => gsap.to(parts, { strokeDashoffset: 0, duration: 1.1, stagger: 0.12, ease: 'power2.inOut' }),
        });
    });
}

/** Boutons qui suivent légèrement le pointeur. */
function magnetic() {
    if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches) return;
    $$('[data-magnetic]').forEach((el) => {
        el.addEventListener('pointermove', (e) => {
            const r = el.getBoundingClientRect();
            gsap.to(el, {
                x: (e.clientX - (r.left + r.width / 2)) * 0.28,
                y: (e.clientY - (r.top + r.height / 2)) * 0.28,
                duration: 0.35, ease: 'power3.out', overwrite: true,
            });
        });
        el.addEventListener('pointerleave', () => {
            gsap.to(el, { x: 0, y: 0, duration: 0.7, ease: 'elastic.out(1, 0.45)' });
        });
    });
}

/** Compteurs qui s'animent à l'entrée dans le viewport. */
function counters() {
    $$('[data-count]').forEach((el) => {
        const end = Number(el.dataset.count);
        const suffix = el.dataset.suffix || '';
        if (!Number.isFinite(end)) return;
        const obj = { n: 0 };
        ScrollTrigger.create({
            trigger: el, start: 'top 90%', once: true,
            onEnter: () => gsap.to(obj, {
                n: end, duration: 1.5, ease: 'power2.out',
                onUpdate: () => { el.textContent = `${Math.round(obj.n)}${suffix}`; },
            }),
        });
    });
}

/** Transition douce entre les pages (fondu sortant). */
function pageTransitions() {
    const veil = document.getElementById('page-transition');
    if (!veil) return;

    window.addEventListener('pageshow', (e) => { if (e.persisted) veil.style.opacity = '0'; }); // retour arrière (bfcache)

    document.addEventListener('click', (e) => {
        const a = e.target.closest('a[href]');
        if (!a || e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
        if (a.target && a.target !== '_self') return;
        if (a.hasAttribute('download') || a.origin !== location.origin) return;
        if (a.pathname === location.pathname && a.search === location.search) return; // ancre sur la même page
        if (a.pathname.startsWith('/admin')) return;

        e.preventDefault();
        veil.style.opacity = '1';
        setTimeout(() => { window.location.href = a.href; }, 220);
    });
}

export function initAnimations() {
    window.__animReady = true; // désarme le filet de sécurité du <head>
    root.classList.add('js-anim');

    logoIntro();
    heroIntro();
    reveals();
    parallax();
    adaptiveHeader();
    progressBar();
    navIndicator();
    drawIcons();
    pageTransitions();
    magnetic();
    counters();
    initTilt();

    window.addEventListener('load', () => ScrollTrigger.refresh());
}
