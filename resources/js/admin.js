/** Comportements du back-office : confirmation des suppressions, anti double-envoi. */
export function initAdmin() {
    document.addEventListener('submit', (e) => {
        const form = e.target;
        if (!(form instanceof HTMLFormElement)) return;

        if (form.dataset.confirm) {
            e.preventDefault();
            window.dispatchEvent(new CustomEvent('confirm-request', { detail: { message: form.dataset.confirm, form } }));
            return;
        }
        if (e.defaultPrevented || form.method.toLowerCase() === 'get') return;

        // Empêche les doubles envois et montre qu'une action est en cours.
        const btn = e.submitter || form.querySelector('button:not([type="button"])');
        if (!btn) return;
        setTimeout(() => { btn.disabled = true; btn.classList.add('is-loading'); btn.setAttribute('aria-busy', 'true'); }, 0);
    });

    // Retour arrière (cache de navigation) : on réactive les boutons.
    window.addEventListener('pageshow', (e) => {
        if (!e.persisted) return;
        document.querySelectorAll('.is-loading').forEach((b) => { b.disabled = false; b.classList.remove('is-loading'); b.removeAttribute('aria-busy'); });
    });
}
