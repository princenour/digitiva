// Préférence d'animation : réglage du visiteur (localStorage) > préférence système (prefers-reduced-motion).
const KEY = 'digitiva:motion';

export function motionEnabled() {
    let stored = null;
    try { stored = localStorage.getItem(KEY); } catch (e) { /* stockage indisponible */ }
    if (stored === 'off') return false;
    if (stored === 'on') return true;
    return !window.matchMedia('(prefers-reduced-motion: reduce)').matches;
}

export function setMotion(enabled) {
    try { localStorage.setItem(KEY, enabled ? 'on' : 'off'); } catch (e) { /* ignoré */ }
}

/** Boutons « Réduire / Activer les animations » (footer et hero). */
export function initMotionToggle() {
    const on = motionEnabled();
    document.documentElement.dataset.motion = on ? 'on' : 'off';

    document.querySelectorAll('[data-motion-toggle]').forEach((btn) => {
        const label = btn.querySelector('[data-motion-label]');
        btn.setAttribute('aria-pressed', String(!on)); // pressé = animations réduites
        if (label) label.textContent = on ? btn.dataset.labelOn : btn.dataset.labelOff;
        btn.addEventListener('click', () => {
            setMotion(!motionEnabled());
            window.location.reload(); // démontage propre : scène 3D, timelines, écouteurs
        });
    });
}
