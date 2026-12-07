<li class="nav-item">
    <a class="nav-link {{ request()->is('professeur/dashboard') ? 'active' : '' }}" href="/professeur/dashboard">
        <i class="bi bi-house-door-fill"></i> Dashboard
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->is('professeur/qcm/create') ? 'active' : '' }}" href="/professeur/qcm/create">
        <i class="bi bi-plus-lg"></i> Ajouter un QCM
    </a>
</li>
<li class="nav-item">
    <a class="nav-link" href="#"><i class="bi bi-list-ul"></i> Mes QCM</a>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->is('professeur/resultats') ? 'active' : '' }}" href="/professeur/resultats">
        <i class="bi bi-bar-chart-fill"></i> Résultats
    </a>
</li>