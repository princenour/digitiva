import Alpine from 'alpinejs';
import { initMotionToggle, motionEnabled } from './motion';
import { initAdmin } from './admin';

window.Alpine = Alpine;
Alpine.start();

const boot = () => {
    initMotionToggle();
    if (document.querySelector('[data-admin]')) initAdmin();

    // Animations : site public uniquement, jamais dans l'administration.
    if (!document.querySelector('[data-site-header]') || !motionEnabled()) return;

    import('./animations').then((m) => m.initAnimations());

    const hero = document.querySelector('[data-hero-3d]');
    const saveData = navigator.connection && navigator.connection.saveData;
    if (hero && !saveData) import('./hero3d').then((m) => m.initHero3D(hero));
};

document.readyState === 'loading' ? document.addEventListener('DOMContentLoaded', boot) : boot();
