{{-- Pause / réduction des animations (WCAG 2.2.2). Texte mis à jour par resources/js/motion.js --}}
<button type="button" data-motion-toggle aria-pressed="false"
        data-label-on="{{ __('Réduire les animations') }}" data-label-off="{{ __('Activer les animations') }}"
        class="inline-flex items-center gap-2 rounded-md border border-white/30 px-3 py-1.5 text-xs font-medium text-white/90 hover:bg-white/10">
    <span aria-hidden="true">◐</span><span data-motion-label>{{ __('Réduire les animations') }}</span>
</button>
