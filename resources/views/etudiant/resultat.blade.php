@extends('layouts.app')

@section('title', 'Mon résultat')

@section('nav-links')
    <li class="nav-item"><a class="nav-link" href="/etudiant/dashboard">Mes QCM</a></li>
@endsection

@section('content')
@php
    $reussi = $resultat['note'] >= $resultat['note_totale'] / 2;
@endphp

<div class="row justify-content-center">
    <div class="col-lg-8">

        {{-- Carte note --}}
        <div class="card card-qcm mb-4">
            <div class="card-body text-center p-4">
                <span class="badge {{ $resultat['type'] === 'Examen' ? 'bg-danger' : 'bg-success' }} mb-2">
                    {{ $resultat['type'] }}
                </span>
                <h4 class="mb-4">{{ $resultat['titre'] }}</h4>

                <div class="score-circle {{ $reussi ? 'pass' : 'fail' }}">
                    <div class="score-value">{{ $resultat['note'] }}</div>
                    <div class="score-total">/ {{ $resultat['note_totale'] }}</div>
                </div>

                <p class="mb-1">
                    <strong>{{ $resultat['bonnes'] }}</strong> bonnes réponses sur {{ $resultat['total'] }}
                </p>
                <p class="{{ $reussi ? 'text-success' : 'text-danger' }} fw-semibold">
                    {{ $reussi ? 'Félicitations, résultat satisfaisant !' : 'Résultat insuffisant, continuez vos efforts.' }}
                </p>

                <div class="d-flex justify-content-center gap-2 mt-3">
                    <a href="/etudiant/dashboard" class="btn btn-outline-primary">Retour à mes QCM</a>
                    @if($resultat['type'] === 'Exercice')
                        <a href="/etudiant/qcm/2" class="btn btn-primary">Refaire l'exercice</a>
                    @endif
                </div>
            </div>
        </div>

        {{-- Corrections (exercice uniquement) --}}
        @if($resultat['afficher_corrections'])
            <h5 class="mb-3">Correction détaillée</h5>

            @foreach($resultat['corrections'] as $i => $c)
            <div class="card card-qcm mb-3">
                <div class="card-body">
                    <p class="text-muted mb-1">Question {{ $i + 1 }}</p>
                    <h6 class="mb-3">{{ $c['texte'] }}</h6>

                    @foreach($c['options'] as $k => $opt)
                        @if($k === $c['correcte'])
                            <div class="answer-correct">
                                ✔ {{ $opt }}
                                @if($k === $c['choix']) <small>(votre réponse)</small> @endif
                            </div>
                        @elseif($k === $c['choix'])
                            <div class="answer-wrong">✘ {{ $opt }} <small>(votre réponse)</small></div>
                        @else
                            <div class="answer-neutral">{{ $opt }}</div>
                        @endif
                    @endforeach
                </div>
            </div>
            @endforeach
        @else
            <div class="alert alert-info">
                Les bonnes réponses ne sont pas affichées pour les examens.
            </div>
        @endif

    </div>
</div>
@endsection