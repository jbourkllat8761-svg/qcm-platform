@extends('layouts.neon')

@section('title', 'Mon résultat')
@section('role', 'Étudiant')
@section('role-label', 'Étudiante')
@section('home', '/etudiant/dashboard')

@section('nav')
    @include('partials.nav-etu-neon')
@endsection

@section('content')
@php
    $reussi = $resultat['note'] >= $resultat['note_totale'] / 2;
@endphp

<a href="/etudiant/dashboard" class="n-back"><i class="bi bi-arrow-left"></i> Retour à mes QCM</a>

<div class="row justify-content-center">
    <div class="col-xl-8">

        {{-- Carte note --}}
        <div class="n-panel mt-0 text-center py-4">
            <span class="n-pill {{ $resultat['type'] === 'Examen' ? 'p-exam' : 'p-qcm' }}">{{ $resultat['type'] }}</span>
            <h4 class="mt-2 mb-3">{{ $resultat['titre'] }}</h4>

            <div class="n-trophy {{ $reussi ? '' : 'fail' }}">
                <i class="bi {{ $reussi ? 'bi-trophy-fill' : 'bi-emoji-neutral-fill' }}"></i>
            </div>

            <h3 class="mb-1">{{ $reussi ? 'Félicitations !' : 'Continuez vos efforts !' }}</h3>
            <p style="color:var(--muted)">Vous avez obtenu :</p>

            <div class="n-bigscore mb-2">
                {{ $resultat['note'] }} <small>/ {{ $resultat['note_totale'] }}</small>
            </div>
            <p class="mb-4">
                <b>{{ $resultat['bonnes'] }}</b> bonnes réponses sur {{ $resultat['total'] }}
            </p>

            <div class="d-flex justify-content-center flex-wrap gap-2">
                <a href="/etudiant/dashboard" class="n-btn n-btn-outline">Retour à mes QCM</a>
                @if($resultat['type'] === 'Exercice')
                    <a href="/etudiant/qcm/{{ $resultat['id'] ?? 2 }}" class="n-btn"><i class="bi bi-arrow-repeat"></i> Refaire l'exercice</a>
                @endif
            </div>
        </div>

        {{-- Corrections (exercice uniquement) --}}
        @if($resultat['afficher_corrections'])
            <h5 class="mt-4 mb-3">Correction détaillée</h5>

            @foreach($resultat['corrections'] as $i => $c)
            <div class="n-panel mt-0 mb-3">
                <p class="mb-1" style="color:var(--muted)">Question {{ $i + 1 }}</p>
                <h6 class="mb-3">{{ $c['texte'] }}</h6>

                @foreach($c['options'] as $k => $opt)
                    @if($k === $c['correcte'])
                        <div class="n-ans ok">
                            <i class="bi bi-check-circle-fill" style="color:#4ade80"></i> {{ $opt }}
                            @if($k === $c['choix']) <small>(votre réponse)</small> @endif
                        </div>
                    @elseif($k === $c['choix'])
                        <div class="n-ans bad">
                            <i class="bi bi-x-circle-fill" style="color:#f87171"></i> {{ $opt }} <small>(votre réponse)</small>
                        </div>
                    @else
                        <div class="n-ans">{{ $opt }}</div>
                    @endif
                @endforeach
            </div>
            @endforeach
        @else
            <div class="n-panel mt-3 text-center" style="color:var(--muted)">
                <i class="bi bi-info-circle"></i> Les bonnes réponses ne sont pas affichées pour les examens.
            </div>
        @endif

    </div>
</div>
@endsection