@extends('layouts.neon')

@section('title', 'Mes QCM')
@section('role', 'Professeur')
@section('role-label', 'Enseignant')
@section('home', '/professeur/dashboard')

@section('nav')
    @include('partials.nav-prof-neon')
@endsection

@section('content')
<div class="n-page-head">
    <div>
        <h1>Mes QCM</h1>
        <p>Gérez tous vos exercices et examens.</p>
    </div>
    <a href="/professeur/qcm/create" class="n-btn"><i class="bi bi-plus-lg"></i> Ajouter un QCM</a>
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
            <div class="n-tabs justify-content-lg-end" id="typeTabs">
                <button type="button" class="n-tab active" data-type="">Tous</button>
                <button type="button" class="n-tab" data-type="Examen">Examens</button>
                <button type="button" class="n-tab" data-type="Exercice">Exercices</button>
            </div>
        </div>
    </div>

    <div class="n-table-wrap">
        <table class="n-table" id="qcmTable">
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Matière</th>
                    <th>Type</th>
                    <th>Créé le</th>
                    <th>Participants</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($qcms as $q)
                <tr data-search="{{ strtolower($q['titre'].' '.$q['matiere']) }}" data-type="{{ $q['type'] }}">
                    <td>{{ $q['titre'] }}</td>
                    <td>{{ $q['matiere'] }}</td>
                    <td>
                        @if($q['type'] === 'Examen')
                            <span class="n-pill p-exam">Examen</span>
                        @else
                            <span class="n-pill p-qcm">Exercice</span>
                        @endif
                    </td>
                    <td>{{ $q['date'] }}</td>
                    <td>{{ $q['participants'] }}</td>
                    <td class="text-end">
                        <a href="/professeur/resultats" class="n-act" title="Résultats"><i class="bi bi-eye-fill"></i></a>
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
                <tr><td colspan="6" class="n-empty">Aucun QCM pour le moment.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div id="noMatch" class="n-empty d-none">Aucun QCM ne correspond.</div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const rows = document.querySelectorAll('#qcmTable tbody tr[data-search]');
    const search = document.getElementById('searchInput');
    const noMatch = document.getElementById('noMatch');
    let type = '';

    function filter() {
        const term = search.value.toLowerCase();
        let visible = 0;
        rows.forEach(r => {
            const ok = r.dataset.search.includes(term) && (!type || r.dataset.type === type);
            r.style.display = ok ? '' : 'none';
            if (ok) visible++;
        });
        noMatch.classList.toggle('d-none', visible > 0 || rows.length === 0);
    }
    search.addEventListener('input', filter);
    document.querySelectorAll('#typeTabs .n-tab').forEach(t => t.addEventListener('click', () => {
        document.querySelectorAll('#typeTabs .n-tab').forEach(x => x.classList.remove('active'));
        t.classList.add('active');
        type = t.dataset.type;
        filter();
    }));
</script>
@endpush