<a href="/professeur/dashboard" class="s-link {{ request()->is('professeur/dashboard') ? 'active' : '' }}">
    <i class="bi bi-house-door-fill"></i> Dashboard
</a>
<a href="#" class="s-link"><i class="bi bi-list-ul"></i> Mes QCM</a>
<a href="/professeur/qcm/create" class="s-link {{ request()->is('professeur/qcm/create') ? 'active' : '' }}">
    <i class="bi bi-plus-circle-fill"></i> Ajouter un QCM
</a>
<a href="/professeur/resultats" class="s-link {{ request()->is('professeur/resultats') ? 'active' : '' }}">
    <i class="bi bi-bar-chart-fill"></i> Résultats
</a>