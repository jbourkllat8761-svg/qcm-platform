<a href="/etudiant/dashboard" class="n-link {{ request()->is('etudiant/dashboard') ? 'active' : '' }}">
    <i class="bi bi-house-door-fill"></i> Dashboard
</a>
<a href="/etudiant/qcm" class="n-link {{ request()->is('etudiant/qcm') ? 'active' : '' }}">
    <i class="bi bi-grid-fill"></i> Mes QCM
</a>
<a href="/etudiant/resultats" class="n-link {{ request()->is('etudiant/resultats') ? 'active' : '' }}">
    <i class="bi bi-bar-chart-fill"></i> Résultats
</a>