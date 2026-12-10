<a href="/professeur/dashboard" class="n-link {{ request()->is('professeur/dashboard') ? 'active' : '' }}">
    <i class="bi bi-house-door-fill"></i> Dashboard
</a>
<a href="/professeur/qcm" class="n-link {{ request()->is('professeur/qcm') ? 'active' : '' }}">
    <i class="bi bi-grid-fill"></i> Mes QCM
</a>
<a href="/professeur/qcm/create" class="n-link {{ request()->is('professeur/qcm/create') || request()->is('professeur/qcm/*/edit') ? 'active' : '' }}">
    <i class="bi bi-plus-circle-fill"></i> Ajouter un QCM
</a>
<a href="/professeur/resultats" class="n-link {{ request()->is('professeur/resultats') ? 'active' : '' }}">
    <i class="bi bi-bar-chart-fill"></i> Résultats
</a>
<a href="#" class="n-link"><i class="bi bi-gear-fill"></i> Paramètres</a>