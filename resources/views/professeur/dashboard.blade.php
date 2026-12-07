@extends('layouts.app')

@section('title', 'Dashboard Professeur')

@section('nav-links')
    @include('partials.nav-prof')
@endsection

@section('content')

{{-- Bannière --}}
<div class="hero-banner mb-4">
    <div>
        <h2>👋 Bienvenue, <span>Professeur</span></h2>
        <p>Gérez vos QCM facilement et suivez les résultats de vos étudiants.</p>
    </div>
    <svg viewBox="0 0 300 220" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <linearGradient id="bk" x1="0" y1="0" x2="1" y2="0">
                <stop offset="0" stop-color="#5b21b6"/>
                <stop offset="1" stop-color="#7c3aed"/>
            </linearGradient>
        </defs>
        <rect x="38" y="160" width="224" height="30" rx="6" fill="url(#bk)"/>
        <rect x="48" y="170" width="204" height="10" rx="3" fill="#ddd6fe" opacity=".85"/>
        <rect x="55" y="132" width="190" height="28" rx="6" fill="#6d28d9"/>
        <rect x="64" y="141" width="172" height="9" rx="3" fill="#ddd6fe" opacity=".8"/>
        <rect x="72" y="106" width="158" height="26" rx="6" fill="url(#bk)"/>
        <rect x="80" y="114" width="142" height="8" rx="3" fill="#ddd6fe" opacity=".75"/>
        <path d="M105 70 v28 q45 22 90 0 v-28 z" fill="#2e1065"/>
        <polygon points="150,18 262,58 150,92 38,58" fill="#1e1b4b" stroke="#8b5cf6" stroke-width="2"/>
        <circle cx="150" cy="56" r="5" fill="#4c1d95"/>
        <path d="M150 56 Q232 62 240 78" fill="none" stroke="#ec2f6e" stroke-width="3"/>
        <rect x="236" y="78" width="8" height="26" rx="3" fill="#ec2f6e"/>
    </svg>
</div>

{{-- Statistiques --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="stat2 t-purple">
            <div class="ico"><i class="bi bi-journal-text"></i></div>
            <div><div class="num">{{ $stats['qcm'] }}</div><div class="lbl">QCM créés</div></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat2 t-blue">
            <div class="ico"><i class="bi bi-people-fill"></i></div>
            <div><div class="num">{{ $stats['etudiants'] }}</div><div class="lbl">Étudiants</div></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat2 t-green">
            <div class="ico"><i class="bi bi-check-lg"></i></div>
            <div><div class="num">{{ $stats['participants'] }}</div><div class="lbl">Participants</div></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat2 t-pink">
            <div class="ico"><i class="bi bi-bar-chart-fill"></i></div>
            <div><div class="num">{{ $stats['resultats'] }}</div><div class="lbl">Résultats totaux</div></div>
        </div>
    </div>
</div>

{{-- Actions rapides --}}
<div class="d-flex flex-wrap gap-2 mb-4">
    <a href="/professeur/qcm/create" class="quick-btn main"><i class="bi bi-star-fill"></i> Ajouter un QCM</a>
    <a href="#" class="quick-btn"><i class="bi bi-list-ul"></i> Mes QCM</a>
    <a href="#" class="quick-btn"><i class="bi bi-people-fill"></i> Gérer les inscriptions</a>
    <a href="/professeur/resultats" class="quick-btn"><i class="bi bi-bar-chart-fill"></i> Résultats des étudiants</a>
</div>

{{-- Tableau Mes QCM --}}
<div class="card card-qcm">
    <div class="card-body p-4">
        <div class="panel-title mb-3">
            <span class="ico"><i class="bi bi-clipboard2-check-fill"></i></span>
            <h4 class="mb-0">Mes QCM</h4>
        </div>

        <div class="table-responsive">
            <table class="table table-qcm align-middle mb-0">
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
                            @if($q['type'] === 'Examen')
                                <span class="pill pill-exam">Examen</span>
                            @else
                                <span class="pill pill-qcm">QCM</span>
                            @endif
                        </td>
                        <td>{{ $q['date'] }}</td>
                        <td>{{ $q['participants'] }}</td>
                       <td class="text-nowrap">
                        <a href="/professeur/resultats" class="btn-act btn-voir"><i class="bi bi-eye-fill"></i> Voir</a>
                        <a href="/professeur/qcm/{{ $q['id'] }}/edit" class="btn-act btn-edit"><i class="bi bi-pencil-fill"></i> Modifier</a>
                        <form method="POST" action="/professeur/qcm/{{ $q['id'] }}" class="d-inline"
                            onsubmit="return confirm('Supprimer ce QCM ?')">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="btn-act btn-del"><i class="bi bi-trash-fill"></i> Supprimer</button>
                        </form>
                       </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Aucun QCM pour le moment.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection