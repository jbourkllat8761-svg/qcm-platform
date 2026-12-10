@extends('layouts.neon')

@section('title', 'Dashboard Professeur')
@section('role', 'Professeur')
@section('role-label', 'Enseignant')
@section('home', '/professeur/dashboard')

@section('nav')
    @include('partials.nav-prof-neon')
@endsection

@section('content')

{{-- Bannière --}}
<div class="n-hero">
    <div class="n-hero-left">
        <div class="n-hero-ico"><i class="bi bi-journal-check"></i></div>
        <div>
            <h1>Bonjour, Professeur ! 👋</h1>
            <p>Gérez vos QCM facilement et suivez les résultats de vos étudiants.</p>
        </div>
    </div>
    <img class="n-hero-img" src="{{ asset('images/hero-cap.jpg') }}" alt="">
</div>

{{-- Statistiques --}}
<div class="row g-3">
    <div class="col-6 col-lg-3">
        <div class="n-stat">
            <div class="ico"><i class="bi bi-journal-text"></i></div>
            <div><div class="num">{{ $stats['qcm'] }}</div><div class="lbl">QCM créés</div></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="n-stat">
            <div class="ico"><i class="bi bi-people-fill"></i></div>
            <div><div class="num">{{ $stats['etudiants'] }}</div><div class="lbl">Étudiants</div></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="n-stat">
            <div class="ico"><i class="bi bi-person-check-fill"></i></div>
            <div><div class="num">{{ $stats['participants'] }}</div><div class="lbl">Participants</div></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="n-stat">
            <div class="ico gold"><i class="bi bi-star-fill"></i></div>
            <div><div class="num">{{ $stats['resultats'] }}</div><div class="lbl">Résultats</div></div>
        </div>
    </div>
</div>

{{-- Mes QCM récents --}}
<div class="n-panel">
    <div class="n-panel-head">
        <h5>Mes QCM récents</h5>
        <a href="/professeur/qcm">Voir tous <i class="bi bi-arrow-right"></i></a>
    </div>

    <div class="n-table-wrap">
        <table class="n-table">
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Matière</th>
                    <th>Type</th>
                    <th>Créé le</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($qcms as $q)
                <tr>
                    <td>{{ $q['titre'] }}</td>
                    <td>{{ $q['matiere'] }}</td>
                    <td>
                        @if($q['type'] === 'Examen')
                            <span class="n-pill p-exam">Examen</span>
                        @else
                            <span class="n-pill p-qcm">QCM</span>
                        @endif
                    </td>
                    <td>{{ $q['date'] }}</td>
                    <td class="text-end">
                        <a href="/professeur/resultats" class="n-act" title="Voir"><i class="bi bi-eye-fill"></i></a>
                        <a href="/professeur/qcm/{{ $q['id'] }}/edit" class="n-act" title="Modifier"><i class="bi bi-pencil-fill"></i></a>
                        <form method="POST" action="/professeur/qcm/{{ $q['id'] }}" class="d-inline"
                              onsubmit="return confirm('Supprimer ce QCM ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="n-act del" title="Supprimer"><i class="bi bi-trash-fill"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center" style="color:var(--muted)">Aucun QCM pour le moment.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection