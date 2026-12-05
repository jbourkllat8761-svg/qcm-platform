@extends('layouts.app')

@section('title', 'Résultats')

@section('nav-links')
    <li class="nav-item"><a class="nav-link" href="/professeur/dashboard">Dashboard</a></li>
    <li class="nav-item"><a class="nav-link" href="/professeur/qcm/create">Ajouter un QCM</a></li>
    <li class="nav-item"><a class="nav-link" href="#">Mes QCM</a></li>
    <li class="nav-item"><a class="nav-link active" href="/professeur/resultats">Résultats</a></li>
@endsection

@section('content')
@php
    $termines = collect($resultats)->where('statut', 'Terminé');
    $moyenne  = $termines->count() ? round($termines->avg('note'), 2) : 0;
    $max      = $termines->count() ? $termines->max('note') : 0;
    $reussis  = $termines->filter(fn($r) => $r['note'] >= $qcm['note_totale'] / 2)->count();
    $taux     = $termines->count() ? round($reussis / $termines->count() * 100) : 0;
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <h3 class="mb-0">Résultats des étudiants</h3>

    <select class="form-select" style="max-width: 260px;"
            onchange="location.href='/professeur/resultats?qcm=' + this.value">
        @foreach($mesQcm as $m)
            <option value="{{ $m['id'] }}" {{ $m['id'] == $qcm['id'] ? 'selected' : '' }}>
                {{ $m['titre'] }}
            </option>
        @endforeach
    </select>
</div>

{{-- Statistiques --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-number">{{ count($resultats) }}</div>
            <div class="stat-label">Participants</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-number">{{ $moyenne }}/{{ $qcm['note_totale'] }}</div>
            <div class="stat-label">Moyenne</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-number">{{ $max }}/{{ $qcm['note_totale'] }}</div>
            <div class="stat-label">Meilleure note</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-number">{{ $taux }}%</div>
            <div class="stat-label">Taux de réussite</div>
        </div>
    </div>
</div>

{{-- Tableau --}}
<div class="card card-qcm">
    <div class="card-body">
        <div class="row g-2 mb-3">
            <div class="col-md-8">
                <input type="text" id="searchInput" class="form-control"
                       placeholder="Rechercher par nom ou email...">
            </div>
            <div class="col-md-4">
                <select id="statutFilter" class="form-select">
                    <option value="">Tous les statuts</option>
                    <option value="Terminé">Terminé</option>
                    <option value="Non terminé">Non terminé</option>
                </select>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table align-middle" id="resultsTable">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Note</th>
                        <th>Bonnes réponses</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($resultats as $r)
                    <tr data-search="{{ strtolower($r['nom'].' '.$r['email']) }}"
                        data-statut="{{ $r['statut'] }}">
                        <td>{{ $r['nom'] }}</td>
                        <td>{{ $r['email'] }}</td>
                        <td>
                            @if($r['note'] !== null)
                                <strong>{{ $r['note'] }}</strong> / {{ $qcm['note_totale'] }}
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if($r['statut'] === 'Terminé')
                                {{ $r['bonnes'] }} / {{ $r['total'] }}
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $r['statut'] === 'Terminé' ? 'bg-success' : 'bg-warning text-dark' }}">
                                {{ $r['statut'] }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">Aucun résultat pour le moment.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <p id="noMatch" class="text-center text-muted d-none mb-0">Aucun étudiant ne correspond à la recherche.</p>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const rows = document.querySelectorAll('#resultsTable tbody tr[data-search]');
    const search = document.getElementById('searchInput');
    const statut = document.getElementById('statutFilter');
    const noMatch = document.getElementById('noMatch');

    function filter() {
        const term = search.value.toLowerCase();
        const st = statut.value;
        let visible = 0;
        rows.forEach(r => {
            const ok = r.dataset.search.includes(term) && (!st || r.dataset.statut === st);
            r.style.display = ok ? '' : 'none';
            if (ok) visible++;
        });
        noMatch.classList.toggle('d-none', visible > 0 || rows.length === 0);
    }
    search.addEventListener('input', filter);
    statut.addEventListener('change', filter);
</script>
@endpush