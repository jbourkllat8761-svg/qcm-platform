@extends('layouts.app')

@section('title', 'Créer un QCM')

@section('nav-links')
    <li class="nav-item"><a class="nav-link" href="/professeur/dashboard">Dashboard</a></li>
    <li class="nav-item"><a class="nav-link active" href="/professeur/qcm/create">Ajouter un QCM</a></li>
@endsection

@section('content')
<h3 class="mb-4">Créer un QCM</h3>

<form id="qcmCreateForm" method="POST" action="/professeur/qcm">
    @csrf

    {{-- A. Informations générales --}}
    <div class="card card-qcm mb-4">
        <div class="card-body">
            <div class="section-title">A. Informations générales</div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Titre</label>
                    <input type="text" name="titre" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Matière</label>
                    <input type="text" name="matiere" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Type</label>
                    <select name="type" id="typeSelect" class="form-select" required>
                        <option value="Exercice">Pratique (Exercice)</option>
                        <option value="Examen">Examen</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" rows="2" class="form-control"></textarea>
                </div>
            </div>
        </div>
    </div>

    {{-- B + C. Durée, période, tentatives --}}
    <div class="card card-qcm mb-4">
        <div class="card-body">
            <div class="section-title">B. Durée et accessibilité &nbsp;|&nbsp; C. Tentatives</div>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">
                        Durée (minutes) <small id="dureeHint" class="text-muted">(facultative)</small>
                    </label>
                    <input type="number" min="1" name="duree" id="dureeInput" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Date d'ouverture <small id="dateHint" class="text-muted"></small></label>
                    <input type="datetime-local" name="date_debut" id="dateDebut" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Date de fermeture</label>
                    <input type="datetime-local" name="date_fin" id="dateFin" class="form-control">
                </div>
                <div class="col-12">
                    <label class="form-label">Nombre de tentatives</label>
                    <input type="text" id="tentativesInfo" class="form-control" readonly>
                    <input type="hidden" name="tentatives" id="tentativesHidden">
                </div>
            </div>
        </div>
    </div>

    {{-- D. Questions --}}
    <div class="card card-qcm mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="section-title mb-0">D. Questions</div>
                <div class="total-box">Note totale : <span id="totalNote">0</span></div>
            </div>

            <div id="questionsContainer"></div>

            <button type="button" id="addQuestionBtn" class="btn btn-outline-primary">
                + Ajouter une question
            </button>
        </div>
    </div>

    {{-- E. Étudiants --}}
    <div class="card card-qcm mb-4">
        <div class="card-body">
            <div class="section-title">E. Étudiants autorisés</div>

            <div class="row g-2 mb-2">
                <div class="col-md-8">
                    <input type="text" id="studentSearch" class="form-control"
                           placeholder="Rechercher par nom ou email...">
                </div>
                <div class="col-md-4">
                    <div class="form-check mt-2">
                        <input type="checkbox" id="selectAll" class="form-check-input">
                        <label for="selectAll" class="form-check-label">Tout sélectionner</label>
                    </div>
                </div>
            </div>

            <div class="students-box">
                @foreach($etudiants as $e)
                <div class="form-check student-row"
                     data-search="{{ strtolower($e['nom'].' '.$e['email']) }}">
                    <input type="checkbox" class="form-check-input student-check"
                           name="etudiants[]" value="{{ $e['id'] }}" id="etu{{ $e['id'] }}">
                    <label class="form-check-label" for="etu{{ $e['id'] }}">
                        {{ $e['nom'] }} <small class="text-muted">({{ $e['email'] }})</small>
                    </label>
                </div>
                @endforeach
            </div>
            <small class="text-muted"><span id="selectedCount">0</span> étudiant(s) sélectionné(s)</small>
        </div>
    </div>

    <div class="d-flex gap-2 mb-5">
        <button type="submit" class="btn btn-primary">Enregistrer le QCM</button>
        <a href="/professeur/dashboard" class="btn btn-outline-secondary">Annuler</a>
    </div>
</form>
@endsection

@push('scripts')
<script>
    const container   = document.getElementById('questionsContainer');
    const typeSelect  = document.getElementById('typeSelect');
    const dureeInput  = document.getElementById('dureeInput');
    const dateDebut   = document.getElementById('dateDebut');
    const dateFin     = document.getElementById('dateFin');
    let qCounter = 0; // index unique pour chaque question

    // ===== Type : Exercice / Examen =====
    function applyType() {
        const isExam = typeSelect.value === 'Examen';
        dureeInput.required = isExam;
        dateDebut.required  = isExam;
        dateFin.required    = isExam;
        document.getElementById('dureeHint').textContent = isExam ? '(obligatoire)' : '(facultative)';
        document.getElementById('dateHint').textContent  = isExam ? '(obligatoire)' : '(facultative)';
        document.getElementById('tentativesInfo').value  = isExam ? 'Une seule tentative' : 'Illimitées';
        document.getElementById('tentativesHidden').value = isExam ? '1' : 'illimite';
    }
    typeSelect.addEventListener('change', applyType);

    // ===== Questions dynamiques =====
    function optionHTML(qi, oi) {
        return `
        <div class="input-group mb-2 option-row">
            <div class="input-group-text">
                <input type="radio" class="form-check-input mt-0"
                       name="questions[${qi}][correct]" value="${oi}"
                       title="Bonne réponse" required>
            </div>
            <input type="text" class="form-control"
                   name="questions[${qi}][options][${oi}]"
                   placeholder="Proposition de réponse" required>
            <button type="button" class="btn btn-outline-danger btn-remove-option">✕</button>
        </div>`;
    }

    function addQuestion() {
        const qi = qCounter++;
        const div = document.createElement('div');
        div.className = 'question-card';
        div.dataset.qi = qi;
        div.dataset.oCounter = 0;
        div.innerHTML = `
            <div class="q-header">
                <strong class="q-label"></strong>
                <button type="button" class="btn btn-sm btn-outline-danger btn-remove-question">Supprimer</button>
            </div>
            <div class="mb-3">
                <input type="text" class="form-control"
                       name="questions[${qi}][texte]" placeholder="Intitulé de la question" required>
            </div>
            <div class="options-box"></div>
            <div class="d-flex justify-content-between align-items-center mt-2">
                <button type="button" class="btn btn-sm btn-outline-primary btn-add-option">+ Proposition</button>
                <div class="d-flex align-items-center gap-2">
                    <label class="mb-0">Note :</label>
                    <input type="number" min="0" step="0.25" value="1"
                           class="form-control form-control-sm q-note" style="width:90px"
                           name="questions[${qi}][note]" required>
                </div>
            </div>
            <small class="text-muted">Cochez le rond de la bonne réponse.</small>
        `;
        container.appendChild(div);
        // 2 propositions par défaut
        addOption(div);
        addOption(div);
        refreshQuestions();
    }

    function addOption(qDiv) {
        const qi = qDiv.dataset.qi;
        const oi = parseInt(qDiv.dataset.oCounter);
        qDiv.dataset.oCounter = oi + 1;
        qDiv.querySelector('.options-box').insertAdjacentHTML('beforeend', optionHTML(qi, oi));
    }

    function refreshQuestions() {
        container.querySelectorAll('.question-card').forEach((q, i) => {
            q.querySelector('.q-label').textContent = 'Question ' + (i + 1);
        });
        computeTotal();
    }

    function computeTotal() {
        let total = 0;
        document.querySelectorAll('.q-note').forEach(n => total += parseFloat(n.value) || 0);
        document.getElementById('totalNote').textContent = total;
    }

    // Délégation d'événements (boutons créés dynamiquement)
    container.addEventListener('click', e => {
        const qDiv = e.target.closest('.question-card');
        if (!qDiv) return;

        if (e.target.classList.contains('btn-add-option')) {
            addOption(qDiv);
        }
        if (e.target.classList.contains('btn-remove-option')) {
            if (qDiv.querySelectorAll('.option-row').length <= 2) {
                alert('Une question doit avoir au moins 2 propositions.');
                return;
            }
            e.target.closest('.option-row').remove();
        }
        if (e.target.classList.contains('btn-remove-question')) {
            if (container.querySelectorAll('.question-card').length <= 1) {
                alert('Le QCM doit contenir au moins une question.');
                return;
            }
            qDiv.remove();
            refreshQuestions();
        }
    });
    container.addEventListener('input', e => {
        if (e.target.classList.contains('q-note')) computeTotal();
    });
    document.getElementById('addQuestionBtn').addEventListener('click', addQuestion);

    // ===== Étudiants : recherche + tout sélectionner + compteur =====
    const checks = document.querySelectorAll('.student-check');
    const countEl = document.getElementById('selectedCount');

    function updateCount() {
        countEl.textContent = [...checks].filter(c => c.checked).length;
    }
    checks.forEach(c => c.addEventListener('change', updateCount));

    document.getElementById('selectAll').addEventListener('change', e => {
        // ne coche que les étudiants visibles (selon la recherche)
        document.querySelectorAll('.student-row').forEach(row => {
            if (row.style.display !== 'none') {
                row.querySelector('.student-check').checked = e.target.checked;
            }
        });
        updateCount();
    });

    document.getElementById('studentSearch').addEventListener('input', e => {
        const term = e.target.value.toLowerCase();
        document.querySelectorAll('.student-row').forEach(row => {
            row.style.display = row.dataset.search.includes(term) ? '' : 'none';
        });
    });

    // ===== Validation avant envoi =====
    document.getElementById('qcmCreateForm').addEventListener('submit', e => {
        if (dateDebut.value && dateFin.value && dateFin.value <= dateDebut.value) {
            e.preventDefault();
            alert('La date de fermeture doit être après la date d\'ouverture.');
        }
    });

    // ===== Initialisation =====
    applyType();
    addQuestion();
</script>
@endpush