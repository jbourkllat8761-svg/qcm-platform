@extends('layouts.student')

@section('title', 'Résultats')
@section('role', 'Professeur')
@section('home', '/professeur/dashboard')

@section('nav')
    @include('partials.nav-prof-dark')
@endsection

@section('content')
@php
    $termines = collect($resultats)->where('statut', 'Terminé');
    $moyenne  = $termines->count() ? round($termines->avg('note'), 2) : 0;
    $max      = $termines->count() ? $termines->max('note') : 0;
    $reussis  = $termines->filter(fn($r) => $r['note'] >= $qcm['note_totale'] / 2)->count();
    $taux     = $termines->count() ? round($reussis / $termines->count() * 100) : 0;
@endphp

{{-- En-tête --}}
<div class="r-hero">
    <div class="r-hero-left">
        <div class="r-hero-ico"><i class="bi bi-bar-chart-fill"></i></div>
        <div>
            <h1>Résultats des <span>étudiants</span></h1>
            <p>Consultez les performances et les statistiques de vos étudiants.</p>
            <div class="bar"></div>
        </div>
    </div>

    {{-- Illustration : presse-papier + trophée --}}
    <svg viewBox="0 0 300 190" xmlns="http://www.w3.org/2000/svg">
        <ellipse cx="150" cy="160" rx="135" ry="22" fill="none" stroke="#c026ff" stroke-width="2" opacity=".6"/>
        <rect x="60" y="22" width="100" height="130" rx="12" fill="#2e1065" stroke="#a78bfa" stroke-width="3" transform="rotate(-8 110 87)"/>
        <rect x="90" y="12" width="40" height="16" rx="6" fill="#8b5cf6" transform="rotate(-8 110 87)"/>
        <g transform="rotate(-8 110 87)" stroke="#c4b5fd" stroke-width="4" stroke-linecap="round">
            <line x1="100" y1="55" x2="145" y2="55"/>
            <line x1="100" y1="78" x2="145" y2="78"/>
            <line x1="100" y1="101" x2="145" y2="101"/>
            <line x1="100" y1="124" x2="135" y2="124"/>
        </g>
        <g transform="rotate(-8 110 87)" fill="none" stroke="#c026ff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
            <path d="M75 53l5 5 8-9"/><path d="M75 76l5 5 8-9"/><path d="M75 99l5 5 8-9"/><path d="M75 122l5 5 8-9"/>
        </g>
        {{-- Trophée --}}
        <path d="M190 60 h56 v26 a28 28 0 0 1 -56 0z" fill="#fbbf24"/>
        <path d="M190 68 h-14 a14 14 0 0 0 14 24" fill="none" stroke="#f59e0b" stroke-width="5"/>
        <path d="M246 68 h14 a14 14 0 0 1 -14 24" fill="none" stroke="#f59e0b" stroke-width="5"/>
        <rect x="210" y="112" width="16" height="22" fill="#f59e0b"/>
        <rect x="196" y="134" width="44" height="12" rx="4" fill="#2e1065" stroke="#a78bfa" stroke-width="2"/>
    </svg>
</div>

{{-- Statistiques --}}
<div class="row g-3">
    <div class="col-6 col-lg-3">
        <div class="r-stat c-purple">
            <div class="ico"><i class="bi bi-people-fill"></i></div>
            <div><div class="num">{{ count($resultats) }}</div><div class="lbl">Étudiants</div></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="r-stat c-blue">
            <div class="ico"><i class="bi bi-check-lg"></i></div>
            <div><div class="num">{{ $moyenne }}<small>/{{ $qcm['note_totale'] }}</small></div><div class="lbl">Moyenne</div></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="r-stat c-green">
            <div class="ico"><i class="bi bi-percent"></i></div>
            <div><div class="num">{{ $max }}<small>/{{ $qcm['note_totale'] }}</small></div><div class="lbl">Meilleur score</div></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="r-stat c-pink">
            <div class="ico"><i class="bi bi-graph-up-arrow"></i></div>
            <div><div class="num">{{ $taux }}%</div><div class="lbl">Taux de réussite</div></div>
        </div>
    </div>
</div>

{{-- Panneau : filtres + tableau --}}
<div class="r-panel">
    <div class="row g-2">
        <div class="col-lg-5">
            <div class="r-search">
                <i class="bi bi-search"></i>
                <input type="text" id="searchInput" class="f-input" placeholder="Rechercher par nom ou email...">
            </div>
        </div>
        <div class="col-lg-4 r-filter">
            <select class="f-input" onchange="location.href='/professeur/resultats?qcm=' + this.value">
                @foreach($mesQcm as $m)
                    <option value="{{ $m['id'] }}" {{ $m['id'] == $qcm['id'] ? 'selected' : '' }}>
                        {{ $m['titre'] }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-lg-3 r-filter">
            <select id="statutFilter" class="f-input">
                <option value="">Tous les résultats</option>
                <option value="Réussi">Réussi</option>
                <option value="Échoué">Échoué</option>
                <option value="En cours">En cours</option>
            </select>
        </div>
    </div>

    <div class="r-table-wrap">
        <table class="r-table" id="resultsTable">
            <thead>
                <tr>
                    <th><i class="bi bi-people-fill"></i>Nom</th>
                    <th><i class="bi bi-envelope-fill"></i>Email</th>
                    <th><i class="bi bi-calendar3"></i>Note</th>
                    <th><i class="bi bi-award-fill"></i>Bonnes réponses</th>
                    <th><i class="bi bi-star-fill"></i>Statut</th>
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
                        <div class="r-name">
                            <span class="r-avatar">{{ mb_strtoupper(mb_substr($r['nom'], 0, 1)) }}</span>
                            {{ $r['nom'] }}
                        </div>
                    </td>
                    <td>{{ $r['email'] }}</td>
                    <td class="r-note">
                        @if($r['note'] !== null)
                            <b>{{ $r['note'] }}</b> <small>/ {{ $qcm['note_totale'] }}</small>
                        @else
                            -
                        @endif
                    </td>
                    <td class="r-good">
                        @if($r['statut'] === 'Terminé')
                            <b>{{ $r['bonnes'] }}</b> <small>/ {{ $r['total'] }}</small>
                        @else
                            -
                        @endif
                    </td>
                    <td>
                        @if($label === 'Réussi')
                            <span class="r-badge r-ok"><i class="bi bi-check-circle-fill"></i> Réussi</span>
                        @elseif($label === 'Échoué')
                            <span class="r-badge r-fail"><i class="bi bi-x-circle-fill"></i> Échoué</span>
                        @else
                            <span class="r-badge r-wait"><i class="bi bi-hourglass-split"></i> En cours</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="r-empty">Aucun résultat pour le moment.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div id="noMatch" class="r-empty d-none">Aucun étudiant ne correspond à la recherche.</div>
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