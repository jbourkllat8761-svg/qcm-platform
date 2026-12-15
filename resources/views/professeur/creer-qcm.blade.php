@extends('layouts.neon')

@section('title', isset($qcm) ? 'Modifier un QCM' : 'Créer un QCM')
@section('role', 'Professeur')
@section('role-label', 'Enseignant')
@section('home', '/professeur/dashboard')

@section('nav')
    @include('partials.nav-prof-neon')
@endsection

@section('content')

<a href="/professeur/dashboard" class="n-back"><i class="bi bi-arrow-left"></i> Retour</a>

{{-- Bannière --}}
<div class="n-hero">
    <div class="n-hero-left">
        <div class="n-hero-ico"><i class="bi bi-file-earmark-plus-fill"></i></div>
        <div>
            <h1>{{ isset($qcm) ? 'Modifier' : 'Créer' }} un QCM</h1>
            <p>Concevez facilement votre questionnaire</p>
        </div>
    </div>
    <img class="n-hero-img" src="{{ asset('images/checklist.png') }}" alt="">
</div>

<form id="qcmCreateForm" method="POST"
      action="{{ isset($qcm) ? '/professeur/qcm/'.$qcm['id'] : '/professeur/qcm' }}">
    @csrf
    @if(isset($qcm)) @method('PUT') @endif

    {{-- A. Informations générales + Type --}}
    <div class="row g-3">
        <div class="col-lg-7">
            <div class="n-panel mt-0 h-100">
                <div class="n-sec-title"><i class="bi bi-info-circle-fill"></i> Informations générales</div>

                <div class="mb-3">
                    <label class="n-label">Titre <span class="req">*</span></label>
                    <input type="text" name="titre" class="n-input" placeholder="Ex: Mathématiques - Chapitre 1"
                           value="{{ $qcm['titre'] ?? '' }}" required>
                </div>

                <div class="mb-3">
                    <label class="n-label">Matière <span class="req">*</span></label>
                    <select name="matiere" class="n-input" required>
                        <option value="" disabled {{ isset($qcm) ? '' : 'selected' }}>Sélectionner une matière</option>
                        @foreach(['Java', 'Laravel', 'Réseaux', 'Base de données', 'Développement Web', 'Autre'] as $m)
                            <option value="{{ $m }}" {{ ($qcm['matiere'] ?? '') === $m ? 'selected' : '' }}>{{ $m }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="n-label">Description</label>
                    <textarea name="description" id="descInput" rows="3" maxlength="500" class="n-input"
                              placeholder="Décrivez votre QCM...">{{ $qcm['description'] ?? '' }}</textarea>
                    <div class="n-counter"><span id="descCount">0</span>/500</div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="n-panel mt-0 h-100">
                <div class="n-sec-title"><i class="bi bi-tag-fill"></i> Type de QCM</div>

                <label class="n-type">
                    <input type="radio" name="type" value="Exercice"
                           {{ ($qcm['type'] ?? 'Exercice') === 'Exercice' ? 'checked' : '' }}>
                    <span class="dot"><i class="bi bi-check-lg"></i></span>
                    <span><b>Pratique (Exercice)</b><small>Tentatives illimitées, durée facultative</small></span>
                </label>

                <label class="n-type">
                    <input type="radio" name="type" value="Examen"
                           {{ ($qcm['type'] ?? '') === 'Examen' ? 'checked' : '' }}>
                    <span class="dot"><i class="bi bi-check-lg"></i></span>
                    <span><b>Examen</b><small>Une seule tentative, durée obligatoire</small></span>
                </label>
            </div>
        </div>
    </div>

    {{-- B + C. Durée, dates, tentatives --}}
    <div class="n-panel" id="examSettings">
        <div class="n-sec-title"><i class="bi bi-clock-fill"></i> Durée, accessibilité et tentatives</div>

        <div class="row g-3">
            <div class="col-md-6 col-lg-3">
                <label class="n-label">Durée (minutes) <span class="req" id="dureeReq">*</span></label>
                <div class="n-iw">
                    <i class="bi bi-stopwatch"></i>
                    <input type="number" min="1" name="duree" id="dureeInput" class="n-input"
                           value="{{ $qcm['duree'] ?? 60 }}">
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <label class="n-label">Date d'ouverture</label>
                <div class="n-iw">
                    <i class="bi bi-calendar3"></i>
                    <input type="datetime-local" name="date_debut" id="dateDebut" class="n-input"
                           value="{{ $qcm['date_debut'] ?? '' }}">
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <label class="n-label">Date de fermeture</label>
                <div class="n-iw">
                    <i class="bi bi-calendar3"></i>
                    <input type="datetime-local" name="date_fin" id="dateFin" class="n-input"
                           value="{{ $qcm['date_fin'] ?? '' }}">
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <label class="n-label">Nombre de tentatives</label>
                <div class="n-iw">
                    <i class="bi bi-arrow-repeat"></i>
                    <input type="text" id="tentativesInfo" class="n-input" readonly>
                </div>
                <input type="hidden" name="tentatives" id="tentativesHidden">
            </div>
        </div>
    </div>

    {{-- D. Questions --}}
    <div class="n-panel">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div class="n-sec-title mb-0"><i class="bi bi-question-circle-fill"></i> Questions</div>
            <div class="n-total">Note totale : <span id="totalNote">0</span></div>
        </div>

        <div id="questionsContainer"></div>

        <button type="button" id="addQuestionBtn" class="n-mini">
            <i class="bi bi-plus-lg"></i> Ajouter une question
        </button>
    </div>

    {{-- E. Étudiants --}}
    <div class="n-panel" id="studentsSection">
        <div class="n-sec-title"><i class="bi bi-people-fill"></i> Étudiants autorisés</div>

        <div class="row g-2 mb-3">
            <div class="col-md-8">
                <div class="n-iw">
                    <i class="bi bi-search"></i>
                    <input type="text" id="studentSearch" class="n-input" placeholder="Rechercher par nom ou email...">
                </div>
            </div>
            <div class="col-md-4 d-flex align-items-center">
                <div class="form-check">
                    <input type="checkbox" id="selectAll" class="form-check-input">
                    <label for="selectAll" class="form-check-label">Tout sélectionner</label>
                </div>
            </div>
        </div>

        <div class="n-students">
            @foreach($etudiants as $e)
            <div class="form-check student-row" data-search="{{ strtolower($e['nom'].' '.$e['email']) }}">
                <input type="checkbox" class="form-check-input student-check"
                       name="etudiants[]" value="{{ $e['id'] }}" id="etu{{ $e['id'] }}"
                       {{ collect($qcm['etudiants'] ?? [])->contains('id', $e['id']) ? 'checked' : '' }}>
                <label class="form-check-label" for="etu{{ $e['id'] }}">
                    {{ $e['nom'] }} <small>({{ $e['email'] }})</small>
                </label>
            </div>
            @endforeach
        </div>
        <small class="d-block mt-2" style="color:var(--muted)">
            <span id="selectedCount">0</span> étudiant(s) sélectionné(s)
        </small>
    </div>

    {{-- Boutons --}}
    <div class="n-actions">
        <a href="/professeur/dashboard" class="n-btn n-btn-outline">Annuler</a>
        <button type="submit" class="n-btn">
            {{ isset($qcm) ? 'Enregistrer les modifications' : 'Créer mon QCM' }} <i class="bi bi-arrow-right"></i>
        </button>
    </div>
</form>
@endsection

@push('scripts')
<script>
    const container  = document.getElementById('questionsContainer');
    const dureeInput = document.getElementById('dureeInput');
    const dateDebut  = document.getElementById('dateDebut');
    const dateFin    = document.getElementById('dateFin');
    let qCounter = 0;

    // ===== Description : compteur =====
    const desc = document.getElementById('descInput');
    desc.addEventListener('input', () => {
        document.getElementById('descCount').textContent = desc.value.length;
    });

    // ===== Type : Exercice / Examen =====
    function currentType() {
        return document.querySelector('input[name="type"]:checked').value;
    }
    function applyType() {
    const isExam = currentType() === 'Examen';

    document.getElementById('examSettings').style.display =
        isExam ? '' : 'none';

    document.getElementById('studentsSection').style.display =
        isExam ? '' : 'none';

    dureeInput.required = isExam;
    dateDebut.required = isExam;
    dateFin.required = isExam;

    dureeInput.disabled = !isExam;
    dateDebut.disabled = !isExam;
    dateFin.disabled = !isExam;

    document.querySelectorAll('.student-check').forEach(check => {
        check.disabled = !isExam;
    });

    document.getElementById('dureeReq').style.display =
        isExam ? 'inline' : 'none';

    document.getElementById('tentativesInfo').value =
        isExam ? 'Une seule tentative' : 'Illimitées';

    document.getElementById('tentativesHidden').value =
        isExam ? '1' : 'illimite';

    updateCount();
}
    document.querySelectorAll('input[name="type"]').forEach(r => r.addEventListener('change', applyType));

    // ===== Questions dynamiques =====
    function optionHTML(qi, oi) {
        return `
        <div class="opt-row">
            <input type="radio" name="questions[${qi}][correct]" value="${oi}" title="Bonne réponse" required>
            <input type="text" class="n-input" name="questions[${qi}][options][${oi}]"
                   placeholder="Proposition de réponse" required>
            <button type="button" class="n-mini danger btn-remove-option">✕</button>
        </div>`;
    }

    function addQuestion(data = null) {
        const qi = qCounter++;
        const div = document.createElement('div');
        div.className = 'q-card';
        div.dataset.qi = qi;
        div.dataset.oCounter = 0;
        div.innerHTML = `
            <div class="q-head">
                <strong class="q-label"></strong>
                <button type="button" class="n-mini danger btn-remove-question">
                    <i class="bi bi-trash-fill"></i> Supprimer
                </button>
            </div>
            <div class="mb-3">
                <input type="text" class="n-input" name="questions[${qi}][texte]"
                       placeholder="Intitulé de la question" required>
            </div>
            <div class="options-box"></div>
            <div class="d-flex justify-content-between align-items-center mt-2 flex-wrap gap-2">
                <button type="button" class="n-mini btn-add-option">+ Proposition</button>
                <div class="d-flex align-items-center gap-2">
                    <label class="mb-0">Note :</label>
                    <input type="number" min="0" step="0.25" value="1" class="n-input q-note"
                           style="width:100px" name="questions[${qi}][note]" required>
                </div>
            </div>
            <small style="color:var(--muted)">Cochez le rond de la bonne réponse.</small>
        `;
        container.appendChild(div);

        const nbOptions = data ? data.options.length : 2;
        for (let i = 0; i < nbOptions; i++) addOption(div);

        if (data) {
            div.querySelector('input[name$="[texte]"]').value = data.texte;
            div.querySelector('.q-note').value = data.note;
            div.querySelectorAll('.opt-row').forEach((row, i) => {
                row.querySelector('input[type="text"]').value = data.options[i];
                row.querySelector('input[type="radio"]').checked = (i === data.correct);
            });
        }
        refreshQuestions();
    }

    function addOption(qDiv) {
        const qi = qDiv.dataset.qi;
        const oi = parseInt(qDiv.dataset.oCounter);
        qDiv.dataset.oCounter = oi + 1;
        qDiv.querySelector('.options-box').insertAdjacentHTML('beforeend', optionHTML(qi, oi));
    }

    function refreshQuestions() {
        container.querySelectorAll('.q-card').forEach((q, i) => {
            q.querySelector('.q-label').textContent = 'Question ' + (i + 1);
        });
        computeTotal();
    }

    function computeTotal() {
        let total = 0;
        document.querySelectorAll('.q-note').forEach(n => total += parseFloat(n.value) || 0);
        document.getElementById('totalNote').textContent = total;
    }

    container.addEventListener('click', e => {
        const qDiv = e.target.closest('.q-card');
        if (!qDiv) return;

        if (e.target.closest('.btn-add-option')) {
            addOption(qDiv);
        }
        if (e.target.closest('.btn-remove-option')) {
            if (qDiv.querySelectorAll('.opt-row').length <= 2) {
                alert('Une question doit avoir au moins 2 propositions.');
                return;
            }
            e.target.closest('.opt-row').remove();
        }
        if (e.target.closest('.btn-remove-question')) {
            if (container.querySelectorAll('.q-card').length <= 1) {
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
    document.getElementById('addQuestionBtn').addEventListener('click', () => addQuestion());

    // ===== Étudiants =====
    const checks  = document.querySelectorAll('.student-check');
    const countEl = document.getElementById('selectedCount');

    function updateCount() {
    const isExam = currentType() === 'Examen';

    countEl.textContent = isExam
        ? [...checks].filter(c => c.checked).length
        : 0;
}
    checks.forEach(c => c.addEventListener('change', updateCount));

    document.getElementById('selectAll').addEventListener('change', e => {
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
    const isExam = currentType() === 'Examen';

    if (
        isExam &&
        dateDebut.value &&
        dateFin.value &&
        dateFin.value <= dateDebut.value
    ) {
        e.preventDefault();
        alert('La date de fermeture doit être après la date d\'ouverture.');
    }
});

    // ===== Initialisation =====
    applyType();
    const EXISTING = @json($qcm['questions'] ?? []);
    if (EXISTING.length) {
        EXISTING.forEach(q => addQuestion(q));
    } else {
        addQuestion();
    }
    desc.dispatchEvent(new Event('input'));
    updateCount();
</script>
@endpush