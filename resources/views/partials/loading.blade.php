<script>
document.addEventListener('submit', function (e) {
    const form = e.target;
    if (form.hasAttribute('data-no-loading')) return;

    // On attend que les autres handlers (ex: validation) aient fini
    setTimeout(() => {
        if (e.defaultPrevented) return; // l'envoi a été annulé : on ne bloque rien

        const btn = form.querySelector('button[type="submit"]');
        if (btn && !btn.disabled) {
            btn.dataset.originalHtml = btn.innerHTML;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Veuillez patienter...';
            btn.disabled = true;
        }
    }, 0);
});

// Si l'utilisateur revient en arrière (bouton Précédent du navigateur)
window.addEventListener('pageshow', function (e) {
    if (e.persisted) {
        document.querySelectorAll('button[type="submit"][data-original-html]').forEach(btn => {
            btn.innerHTML = btn.dataset.originalHtml;
            btn.disabled = false;
        });
    }
});
</script>