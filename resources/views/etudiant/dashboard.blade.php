@extends('layouts.neon')

@section('title', 'Dashboard Étudiant')
@section('role', 'Étudiant')
@section('role-label', 'Étudiante')
@section('home', '/etudiant/dashboard')

@section('nav')
    @include('partials.nav-etu-neon')
@endsection

@section('content')
@php
    $stats  = $stats ?? [];
    $dispo  = collect($qcms)->where('statut', 'disponible')->count();
    $icones = [
        'Java'    => 'bi-code-slash',
        'Laravel' => 'bi-braces',
        'Réseaux' => 'bi-diagram-3-fill',
    ];
@endphp

{{-- Bannière --}}
<div class="n-hero">
    <div class="n-hero-left">
        <div class="n-hero-ico"><i class="bi bi-mortarboard-fill"></i></div>
        <div>
            <h1>Bonjour, Étudiant </h1>
            <p>Révisez, testez vos connaissances et progressez.</p>
        </div>
    </div>
    <img class="n-hero-img" src="{{ asset('images/hero-cap.jpg') }}" alt="">
</div>

{{-- Statistiques --}}
<div class="row g-3">
    <div class="col-6 col-lg-3">
        <div class="n-stat">
            <div class="ico"><i class="bi bi-journal-text"></i></div>
            <div><div class="num">{{ $dispo }}</div><div class="lbl">QCM disponibles</div></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="n-stat">
            <div class="ico"><i class="bi bi-graph-up-arrow"></i></div>
            <div>
                <div class="num">{{ $stats['moyenne'] ?? '-' }}<small>/20</small></div>
                <div class="lbl">Moyenne</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="n-stat">
            <div class="ico gold"><i class="bi bi-trophy-fill"></i></div>
            <div>
                <div class="num">{{ $stats['meilleur'] ?? '-' }}<small>/20</small></div>
                <div class="lbl">Meilleur score</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="n-stat">
            <div class="ico gold"><i class="bi bi-star-fill"></i></div>
            <div>
                <div class="num">{{ $stats['taux'] ?? '-' }}<small>%</small></div>
                <div class="lbl">Taux de réussite</div>
            </div>
        </div>
    </div>
</div>

{{-- Mes QCM --}}
<div class="n-panel">
    <div class="n-panel-head">
        <h5>Mes QCM</h5>
        <a href="/etudiant/qcm">Voir tous <i class="bi bi-arrow-right"></i></a>
    </div>

    <div class="n-list">
        @forelse($qcms as $q)
        @php
            $icone = $q['statut'] === 'ferme'
                ? 'bi-lock-fill'
                : ($icones[$q['matiere']] ?? 'bi-journal-text');
        @endphp
        <div class="n-row">
            <div class="ico"><i class="bi {{ $icone }}"></i></div>

            <div class="info">
                <b>{{ $q['titre'] }}</b>
                <small>{{ $q['matiere'] }} &bull; {{ $q['duree'] }}</small>
            </div>

            @if($q['type'] === 'Examen')
                <span class="n-pill p-exam d-none d-md-inline-block">Examen</span>
            @else
                <span class="n-pill p-qcm d-none d-md-inline-block">Exercice</span>
            @endif

            @if($q['statut'] === 'disponible')
                <a href="/etudiant/qcm/{{ $q['id'] }}" class="n-btn n-btn-sm">
                    Commencer <i class="bi bi-arrow-right"></i>
                </a>
            @elseif($q['statut'] === 'termine')
                <a href="/etudiant/qcm/{{ $q['id'] }}/resultat" class="n-btn n-btn-outline n-btn-sm">
                    <i class="bi bi-eye-fill"></i> Résultat
                </a>
            @else
                <button class="n-btn n-btn-outline n-btn-sm" disabled>
                    <i class="bi bi-lock-fill"></i> Indisponible
                </button>
            @endif
        </div>
        @empty
        <p class="text-center mb-0" style="color:var(--muted)">Aucun QCM disponible pour le moment.</p>
        @endforelse
    </div>
</div>
@endsection