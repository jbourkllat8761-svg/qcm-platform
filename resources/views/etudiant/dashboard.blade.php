@extends('layouts.student')

@section('title', 'Dashboard Étudiant')

@section('content')

{{-- En-tête --}}
<div class="s-hero">
    <div class="s-hero-left">
        <div class="s-hero-ico"><i class="bi bi-journal-text"></i></div>
        <div>
            <h1>Mes QCM <span>disponibles</span></h1>
            <p>Consultez vos QCM et passez vos exercices et examens en ligne.</p>
        </div>
    </div>

    {{-- Livre ouvert --}}
    <svg viewBox="0 0 300 200" xmlns="http://www.w3.org/2000/svg">
        <ellipse cx="150" cy="150" rx="135" ry="26" fill="none" stroke="#c026ff" stroke-width="2" opacity=".6"/>
        <path d="M150 140 L40 120 L55 40 L150 62 Z" fill="#a78bfa"/>
        <path d="M150 140 L260 120 L245 40 L150 62 Z" fill="#8b5cf6"/>
        <path d="M150 62 L150 140" stroke="#4c1d95" stroke-width="3"/>
        <g stroke="#ede9fe" stroke-width="3" opacity=".7" stroke-linecap="round">
            <line x1="68" y1="58" x2="136" y2="73"/>
            <line x1="66" y1="74" x2="136" y2="89"/>
            <line x1="64" y1="90" x2="136" y2="105"/>
            <line x1="164" y1="73" x2="232" y2="58"/>
            <line x1="164" y1="89" x2="234" y2="74"/>
            <line x1="164" y1="105" x2="236" y2="90"/>
        </g>
    </svg>
</div>

{{-- Cartes --}}
@php
    $icones = [
        'Java'    => 'bi-code-slash',
        'Laravel' => 'bi-braces',
        'Réseaux' => 'bi-laptop',
    ];
@endphp

<div class="row g-4">
    @forelse($qcms as $q)
    @php
        $icone = $q['statut'] === 'ferme'
            ? 'bi-shield-lock-fill'
            : ($icones[$q['matiere']] ?? 'bi-journal-text');
    @endphp
    <div class="col-12 col-md-6 col-xl-4">
        <div class="s-card">

            {{-- Badges --}}
            <div class="s-badges">
                @if($q['type'] === 'Examen')
                    <span class="s-badge b-exam"><span class="dot"></span> Examen</span>
                @else
                    <span class="s-badge b-qcm"><span class="dot"></span> Exercice</span>
                @endif

                @if($q['statut'] === 'disponible')
                    <span class="s-badge b-dispo"><i class="bi bi-clock"></i> Disponible</span>
                @elseif($q['statut'] === 'termine')
                    <span class="s-badge b-end"><i class="bi bi-check-circle"></i> Terminé</span>
                @else
                    <span class="s-badge b-end">Fermé</span>
                @endif
            </div>

            {{-- Corps --}}
            <div class="s-body">
                <div class="s-ico"><i class="bi {{ $icone }}"></i></div>
                <div>
                    <h5 class="s-title">{{ $q['titre'] }}</h5>
                    <div class="s-meta">
                        <i class="bi bi-calendar3"></i>
                        {{ $q['matiere'] }} &middot; Durée : {{ $q['duree'] }}
                    </div>
                </div>
            </div>

            {{-- Bouton --}}
            @if($q['statut'] === 'disponible')
                <a href="/etudiant/qcm/{{ $q['id'] }}" class="s-btn s-btn-primary">
                    <i class="bi bi-play-fill"></i> Commencer
                </a>
            @elseif($q['statut'] === 'termine')
                <a href="/etudiant/qcm/{{ $q['id'] }}/resultat" class="s-btn s-btn-outline">
                    <i class="bi bi-eye-fill"></i> Voir les résultats
                </a>
            @else
                <button class="s-btn s-btn-outline" disabled>
                    <i class="bi bi-lock-fill"></i> Indisponible
                </button>
            @endif
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="s-card text-center py-5">Aucun QCM disponible pour le moment.</div>
    </div>
    @endforelse
</div>
@endsection