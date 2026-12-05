@extends('layouts.app')

@section('title', 'Dashboard Étudiant')

@section('nav-links')
    <li class="nav-item"><a class="nav-link" href="/etudiant/dashboard">Mes QCM</a></li>
@endsection

@section('content')
<h3 class="mb-4">Mes QCM disponibles 📚</h3>

<div class="row g-3">
    @forelse($qcms as $q)
    <div class="col-12 col-md-6 col-lg-4">
        <div class="card qcm-card">
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span class="badge {{ $q['type'] === 'Examen' ? 'bg-danger' : 'bg-success' }}">
                        {{ $q['type'] }}
                    </span>

                    @if($q['statut'] === 'disponible')
                        <span class="badge bg-primary">Disponible</span>
                    @elseif($q['statut'] === 'termine')
                        <span class="badge bg-secondary">Terminé</span>
                    @else
                        <span class="badge bg-dark">Fermé</span>
                    @endif
                </div>

                <h5 class="card-title">{{ $q['titre'] }}</h5>
                <p class="text-muted mb-3">
                    {{ $q['matiere'] }} &middot; Durée : {{ $q['duree'] }}
                </p>

                @if($q['statut'] === 'disponible')
                   <a href="/etudiant/qcm/{{ $q['id'] }}" class="btn btn-primary">Commencer</a>
                @elseif($q['statut'] === 'termine')
                    <a href="/etudiant/qcm/{{ $q['id'] }}/resultat" class="btn btn-outline-secondary">Voir le résultat</a>
                @else
                    <button class="btn btn-outline-dark" disabled>Indisponible</button>
                @endif
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="alert alert-info">Aucun QCM disponible pour le moment.</div>
    </div>
    @endforelse
</div>
@endsection