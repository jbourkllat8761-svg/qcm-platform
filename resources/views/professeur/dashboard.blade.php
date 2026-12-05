@extends('layouts.app')

@section('title', 'Dashboard Professeur')

@section('nav-links')
    <li class="nav-item"><a class="nav-link" href="/professeur/dashboard">Dashboard</a></li>
    <li class="nav-item"><a class="nav-link" href="/professeur/qcm/create">Ajouter un QCM</a></li>
    <li class="nav-item"><a class="nav-link" href="#">Mes QCM</a></li>
    <li class="nav-item"><a class="nav-link" href="/professeur/resultats">Résultats</a></li>
@endsection

@section('content')
<h3 class="mb-4">Bienvenue, Professeur 👋</h3>

{{-- Statistiques --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-number">{{ $stats['qcm'] }}</div>
            <div class="stat-label">QCM créés</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-number">{{ $stats['examens'] }}</div>
            <div class="stat-label">Examens</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-number">{{ $stats['exercices'] }}</div>
            <div class="stat-label">Exercices</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-number">{{ $stats['participations'] }}</div>
            <div class="stat-label">Participations</div>
        </div>
    </div>
</div>

{{-- Actions rapides --}}
<div class="d-flex flex-wrap gap-2 mb-4">
     <a href="/professeur/qcm/create" class="btn btn-primary">+ Ajouter un QCM</a>
    <a href="#" class="btn btn-outline-primary">Mes QCM</a>
    <a href="#" class="btn btn-outline-primary">Gérer les questions</a>
    <a href="/professeur/resultats" class="btn btn-outline-primary">Résultats des étudiants</a>
</div>

{{-- Tableau Mes QCM --}}
<div class="card card-qcm">
    <div class="card-body">
        <h5 class="mb-3">Mes QCM</h5>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Titre</th>
                        <th>Matière</th>
                        <th>Type</th>
                        <th>Créé le</th>
                        <th>Participants</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($qcms as $q)
                    <tr>
                        <td>{{ $q['titre'] }}</td>
                        <td>{{ $q['matiere'] }}</td>
                        <td>
                            <span class="badge {{ $q['type'] === 'Examen' ? 'bg-danger' : 'bg-success' }}">
                                {{ $q['type'] }}
                            </span>
                        </td>
                        <td>{{ $q['date'] }}</td>
                        <td>{{ $q['participants'] }}</td>
                        <td>
                            <a href="#" class="btn btn-sm btn-outline-primary">Modifier</a>
                            <a href="/professeur/resultats" class="btn btn-sm btn-outline-secondary">Résultats</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">Aucun QCM pour le moment.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection