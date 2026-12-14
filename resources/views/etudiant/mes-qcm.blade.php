@extends('layouts.neon')

@section('title', 'Mes QCM')
@section('role', 'Étudiant')
@section('role-label', 'Étudiante')
@section('home', '/etudiant/dashboard')

@section('nav')
    @include('partials.nav-etu-neon')
@endsection

@section('content')
@php
    $icones = ['Java' => 'bi-code-slash', 'Laravel' => 'bi-braces', 'Réseaux' => 'bi-diagram-3-fill'];
@endphp

<div class="n-page-head">
    <div>
        <h1>Mes QCM</h1>
        <p>Tous vos exercices et examens.</p>
    </div>
</div>

<div class="n-panel mt-0">
    <div class="row g-2 mb-3 align-items-center">
        <div class="col-lg-5">
            <div class="n-iw">
                <i class="bi bi-search"></i>
                <input type="text" id="searchInput" class="n-input" placeholder="Rechercher un QCM...">
            </div>
        </div>
        <div class="col-lg-7">
            <div class="n-tabs justify-content-lg-end" id="statTabs">
                <button type="button" class="n-tab active" data-st="">Tous</button>
                <button type="button" class="n-tab" data-st="disponible">Disponibles</button>
                <button type="button" class="n-tab" data-st="termine">Terminés</button>
                <button type="button" class="n-tab" data-st="ferme">Fermés</button>
            </div>
        </div>
    </div>

    <div id="list">
        @forelse($qcms as $q)
        @php
            $icone = $q['statut'] === 'ferme' ? 'bi-lock-fill' : ($icones[$q['matiere']] ?? 'bi-journal-text');
        @endphp
        <div class="n-row" data-search="{{ strtolower($q['titre'].' '.$q['matiere']) }}" data-st="{{ $q['statut'] }}">
            <div class="ico"><i class="bi {{ $icone }}"></i></div>
            <div class="info">
                <b>{{ $q['titre'] }}</b>
                <small>{{ $q['matiere'] }} &bull; {{ $q['duree'] }}</small>
            </div>

            <span class="n-pill {{ $q['type'] === 'Examen' ? 'p-exam' : 'p-qcm' }} d-none d-md-inline-block">{{ $q['type'] }}</span>

            @if($q['statut'] === 'disponible')
                <a href="/etudiant/qcm/{{ $q['id'] }}" class="n-btn n-btn-sm">Commencer <i class="bi bi-arrow-right"></i></a>
            @elseif($q['statut'] === 'termine')
                <a href="/etudiant/qcm/{{ $q['id'] }}/resultat" class="n-btn n-btn-outline n-btn-sm"><i class="bi bi-eye-fill"></i> Résultat</a>
            @else
                <button class="n-btn n-btn-outline n-btn-sm" disabled><i class="bi bi-lock-fill"></i> Indisponible</button>
            @endif
        </div>
        @empty
        <p class="n-empty mb-0">Aucun QCM pour le moment.</p>
        @endforelse
        <p id="noMatch" class="n-empty mb-0 d-none">Aucun QCM ne correspond.</p>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const rows = document.querySelectorAll('#list .n-row');
    const search = document.getElementById('searchInput');
    const noMatch = document.getElementById('noMatch');
    let st = '';

    function filter() {
        const term = search.value.toLowerCase();
        let visible = 0;
        rows.forEach(r => {
            const ok = r.dataset.search.includes(term) && (!st || r.dataset.st === st);
            r.style.display = ok ? '' : 'none';
            if (ok) visible++;
        });
        noMatch.classList.toggle('d-none', visible > 0 || rows.length === 0);
    }
    search.addEventListener('input', filter);
    document.querySelectorAll('#statTabs .n-tab').forEach(t => t.addEventListener('click', () => {
        document.querySelectorAll('#statTabs .n-tab').forEach(x => x.classList.remove('active'));
        t.classList.add('active');
        st = t.dataset.st;
        filter();
    }));
</script>
@endpush