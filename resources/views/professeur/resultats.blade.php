@extends('layouts.neon')

@section('title', 'Résultats')
@section('role', 'Professeur')
@section('role-label', 'Enseignant')
@section('home', '/professeur/dashboard')

@section('nav')
    @include('partials.nav-prof-neon')
@endsection

@section('content')
@php
    $termines = collect($resultats)->where('statut', 'Terminé');
    $moyenne  = $termines->count() ? round($termines->avg('note'), 2) : 0;
    $max      = $termines->count() ? $termines->max('note') : 0;
    $reussis  = $termines->filter(fn($r) => $r['note'] >= $qcm['note_totale'] / 2)->count();
    $taux     = $termines->count() ? round($reussis / $termines->count() * 100) : 0;
@endphp

{{-- Bannière --}}
<div class="n-hero">
    <div class="n-hero-left">
        <div class="n-hero-ico"><i class="bi bi-bar-chart-fill"></i></div>
        <div>
            <h1>Résultats des étudiants</h1>
            <p>Consultez les performances et les statistiques de vos étudiants.</p>
        </div>
    </div>
    <img class="n-hero-img" src="{{ asset('images/checklist.png') }}" alt="">
</div>

{{-- Statistiques --}}
<div class="row g-3">
    <div class="col-6 col-lg-3">
        <div class="n-stat">
            <div class="ico"><i class="bi bi-people-fill"></i></div>
            <div><div class="num">{{ count($resultats) }}</div><div class="lbl">Étudiants</div></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="n-stat">
            <div class="ico"><i class="bi bi-graph-up-arrow"></i></div>
            <div><div class="num">{{ $moyenne }}<small>/{{ $qcm['note_totale'] }}</small></div><div class="lbl">Moyenne</div></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="n-stat">
            <div class="ico gold"><i class="bi bi-trophy-fill"></i></div>
            <div><div class="num">{{ $max }}<small>/{{ $qcm['note_totale'] }}</small></div><div class="lbl">Meilleur score</div></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="n-stat">
            <div class="ico gold"><i class="bi bi-star-fill"></i></div>
            <div><div class="num">{{ $taux }}<small>%</small></div><div class="lbl">Taux de réussite</div></div>
        </div>
    </div>
</div>

{{-- Liste --}}
<div class="n-panel">
    <div class="n-panel-head">
        <h5>Liste des résultats</h5>
    </div>

    <div class="row g-2 mb-3">
        <div class="col-lg-5">
            <div class="n-iw">
                <i class="bi bi-search"></i>
                <input type="text" id="searchInput" class="n-input" placeholder="Rechercher par nom ou email...">
            </div>
        </div>
        <div class="col-lg-4">
            <select class="n-input" onchange="location.href='/professeur/resultats?qcm_id=' + this.value">
                @foreach($mesQcm as $m)
                    <option value="{{ $m['id'] }}" {{ $m['id'] == $qcm['id'] ? 'selected' : '' }}>{{ $m['titre'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-lg-3">
            <select id="statutFilter" class="n-input">
                <option value="">Tous les résultats</option>
                <option value="Réussi">Réussi</option>
                <option value="Échoué">Échoué</option>
                <option value="En cours">En cours</option>
            </select>
        </div>
    </div>

    <div class="n-table-wrap">
        <table class="n-table" id="resultsTable">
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
                @php
                    if ($r['statut'] !== 'Terminé') {
                        $label = 'En cours';
                    } else {
                        $label = $r['note'] >= $qcm['note_totale'] / 2 ? 'Réussi' : 'Échoué';
                    }
                @endphp
                <tr data-search="{{ strtolower($r['nom'].' '.$r['email']) }}" data-statut="{{ $label }}">
                    <td>
                        <div class="n-name">
                            <span class="n-av">{{ mb_strtoupper(mb_substr($r['nom'], 0, 1)) }}</span>
                            {{ $r['nom'] }}
                        </div>
                    </td>
                    <td>{{ $r['email'] }}</td>
                    <td class="n-score">
                        @if($r['note'] !== null)
                            <b>{{ $r['note'] }}</b> <small>/ {{ $qcm['note_totale'] }}</small>
                        @else
                            -
                        @endif
                    </td>
                    <td class="n-score">
                        @if($r['statut'] === 'Terminé')
                            <b>{{ $r['bonnes'] }}</b> <small>/ {{ $r['total'] }}</small>
                        @else
                            -
                        @endif
                    </td>
                    <td>
                        @if($label === 'Réussi')
                            <span class="n-badge b-ok"><i class="bi bi-check-circle-fill"></i> Réussi</span>
                        @elseif($label === 'Échoué')
                            <span class="n-badge b-fail"><i class="bi bi-x-circle-fill"></i> Échoué</span>
                        @else
                            <span class="n-badge b-wait"><i class="bi bi-hourglass-split"></i> En cours</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="n-empty">Aucun résultat pour le moment.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div id="noMatch" class="n-empty d-none">Aucun étudiant ne correspond à la recherche.</div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const rows    = document.querySelectorAll('#resultsTable tbody tr[data-search]');
    const search  = document.getElementById('searchInput');
    const statut  = document.getElementById('statutFilter');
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