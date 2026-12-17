import Alpine from 'alpinejs';
import { initMotionToggle, motionEnabled } from './motion';

window.Alpine = Alpine;
Alpine.start();

const boot = () => {
    initMotionToggle();

    // Animations : site public uniquement, jamais dans l'administration.
    if (!document.querySelector('[data-site-header]') || !motionEnabled()) return;

    import('./animations').then((m) => m.initAnimations());

    const hero = document.querySelector('[data-hero-3d]');
    const saveData = navigator.connection && navigator.connection.saveData;
    if (hero && !saveData) import('./hero3d').then((m) => m.initHero3D(hero));
};

document.readyState === 'loading' ? document.addEventListener('DOMContentLoaded', boot) : boot();
