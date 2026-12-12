@extends('layouts.neon')

@section('title', 'Mes résultats')
@section('role', 'Étudiant')
@section('role-label', 'Étudiante')
@section('home', '/etudiant/dashboard')

@section('nav')
    @include('partials.nav-etu-neon')
@endsection

@section('content')
@php
    $c       = collect($resultats);
    $moyenne = $c->count() ? round($c->avg('note'), 2) : 0;
    $max     = $c->count() ? $c->max('note') : 0;
    $reussis = $c->filter(fn($r) => $r['note'] >= $r['note_totale'] / 2)->count();
    $taux    = $c->count() ? round($reussis / $c->count() * 100) : 0;
@endphp

<div class="n-page-head">
    <div>
        <h1>Mes résultats</h1>
        <p>Consultez vos performances et votre progression.</p>
    </div>
</div>

<div class="row g-3">
    <div class="col-6 col-lg-3">
        <div class="n-stat">
            <div class="ico"><i class="bi bi-journal-check"></i></div>
            <div><div class="num">{{ $c->count() }}</div><div class="lbl">QCM passés</div></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="n-stat">
            <div class="ico"><i class="bi bi-graph-up-arrow"></i></div>
            <div><div class="num">{{ $moyenne }}<small>/20</small></div><div class="lbl">Moyenne</div></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="n-stat">
            <div class="ico gold"><i class="bi bi-trophy-fill"></i></div>
            <div><div class="num">{{ $max }}<small>/20</small></div><div class="lbl">Meilleur score</div></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="n-stat">
            <div class="ico gold"><i class="bi bi-star-fill"></i></div>
            <div><div class="num">{{ $taux }}<small>%</small></div><div class="lbl">Taux de réussite</div></div>
        </div>
    </div>
</div>

<div class="n-panel">
    <div class="n-panel-head"><h5>Liste de vos résultats</h5></div>

    <div class="n-table-wrap">
        <table class="n-table">
            <thead>
                <tr>
                    <th>QCM</th>
                    <th>Matière</th>
                    <th>Type</th>
                    <th>Score</th>
                    <th>Date</th>
                    <th>Statut</th>
                    <th class="text-end">Détail</th>
                </tr>
            </thead>
            <tbody>
                @forelse($resultats as $r)
                @php $ok = $r['note'] >= $r['note_totale'] / 2; @endphp
                <tr>
                    <td>{{ $r['titre'] }}</td>
                    <td>{{ $r['matiere'] }}</td>
                    <td>
                        <span class="n-pill {{ $r['type'] === 'Examen' ? 'p-exam' : 'p-qcm' }}">{{ $r['type'] }}</span>
                    </td>
                    <td class="n-score"><b>{{ $r['note'] }}</b> <small>/ {{ $r['note_totale'] }}</small></td>
                    <td>{{ $r['date'] }}</td>
                    <td>
                        @if($ok)
                            <span class="n-badge b-ok"><i class="bi bi-check-circle-fill"></i> Réussi</span>
                        @else
                            <span class="n-badge b-fail"><i class="bi bi-x-circle-fill"></i> Échoué</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <a href="/etudiant/qcm/{{ $r['qcm_id'] }}/resultat" class="n-act" title="Voir le détail">
                            <i class="bi bi-eye-fill"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="n-empty">Aucun résultat pour le moment.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection