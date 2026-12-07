@extends('layouts.student')

@section('title', 'Créer un QCM')
@section('role', 'Professeur')
@section('home', '/professeur/dashboard')

@section('nav')
     @include('partials.nav-prof-dark')
@endsection

@section('content')

{{-- En-tête --}}
<div class="f-header">
    <div class="f-header-left">
        <div class="s-hero-ico"><i class="bi bi-file-earmark-plus-fill"></i></div>
        <div>
            <h1>{{ isset($qcm) ? 'Modifier' : 'Créer' }} un <span>QCM</span></h1>
            <p>Concevez facilement votre questionnaire</p>
        </div>
    </div>
    <svg viewBox="0 0 300 160" xmlns="http://www.w3.org/2000/svg">
        <path d="M70 20 h140 a8 8 0 0 1 8 8 v82 H62 V28 a8 8 0 0 1 8 -8z" fill="#2e1065" stroke="#a78bfa" stroke-width="3"/>
        <g stroke="#c4b5fd" stroke-width="4" stroke-linecap="round">
            <line x1="100" y1="42" x2="190" y2="42"/>
            <line x1="100" y1="62" x2="190" y2="62"/>
            <line x1="100" y1="82" x2="170" y2="82"/>
        </g>
        <g fill="none" stroke="#c026ff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
            <path d="M80 40l5 5 8-9"/><path d="M80 60l5 5 8-9"/><path d="M80 80l5 5 8-9"/>
        </g>
        <path d="M30 120 h220 l-14 22 H44 z" fill="#8b5cf6"/>
        <rect x="215" y="20" width="62" height="56" rx="16" fill="#c026ff"/>
        <text x="246" y="60" text-anchor="middle" font-size="36" font-weight="700" fill="#fff">?</text>
    </svg>
</div>

<form id="qcmCreateForm" method="POST"
      action="{{ isset($qcm) ? '/professeur/qcm/'.$qcm['id'] : '/professeur/qcm' }}">
    @csrf
    @if(isset($qcm)) @method('PUT') @endif

    {{-- A. Informations générales --}}
    <div class="f-section">
        <div class="f-tab"><i class="bi bi-info-circle-fill"></i> A. Informations générales</div>

        <div class="row g-4">
            <div class="col-md-4">
                <label class="f-label"><i class="bi bi-pencil-fill"></i> Titre <span class="req">*</span></label>
                <input type="text" name="titre" class="f-input" placeholder="Ex: Mathématiques - Chapitre 1"
       value="{{ $qcm['titre'] ?? '' }}" required>
            </div>
            <div class="col-md-4">
                <label class="f-label"><i class="bi bi-layers-fill"></i> Matière <span class="req">*</span></label>
                <select name="matiere" class="f-input" required>
                   <option value="" disabled {{ isset($qcm) ? '' : 'selected' }}>Sélectionner une matière</option>
                   @foreach(['Java', 'Laravel', 'Réseaux', 'Base de données', 'Développement Web', 'Autre'] as $m)
                       <option value="{{ $m }}" {{ ($qcm['matiere'] ?? '') === $m ? 'selected' : '' }}>{{ $m }}</option>
                   @endforeach 
                   <option value="Exercice" {{ ($qcm['type'] ?? '') === 'Exercice' ? 'selected' : '' }}>Pratique (Exercice)</option>
                   <option value="Examen" {{ ($qcm['type'] ?? '') === 'Examen' ? 'selected' : '' }}>Examen</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="f-label"><i class="bi bi-tag-fill"></i> Type <span class="req">*</span></label>
                <select name="type" id="typeSelect" class="f-input" required>
                    <option value="Exercice">Pratique (Exercice)</option>
                    <option value="Examen">Examen</option>
                </select>
            </div>
            <div class="col-12">
                <label class="f-label"><i class="bi bi-file-text-fill"></i> Description</label>
                <textarea name="description" id="descInput" rows="3" maxlength="500" class="f-input"
                       placeholder="Décrivez votre QCM...">{{ $qcm['description'] ?? '' }}</textarea>
                <div class="f-counter"><span id="descCount">0</span>/500</div>
            </div>
        </div>
    </div>

    {{-- B + C. Durée, dates, tentatives --}}
    <div class="f-section f-has-art">
        <div class="f-tab"><i class="bi bi-clock-fill"></i> B. Durée et accessibilité &nbsp;|&nbsp; C. Tentatives</div>

        <svg class="f-hourglass" viewBox="0 0 100 140" xmlns="http://www.w3.org/2000/svg">
            <rect x="12" y="8" width="64" height="10" rx="5" fill="#a855f7"/>
            <rect x="12" y="116" width="64" height="10" rx="5" fill="#a855f7"/>
            <path d="M20 18 h48 c0 30 -14 36 -14 46 s14 16 14 46 h-48 c0 -30 14 -36 14 -46 s-14 -16 -14 -46z"
                  fill="rgba(196,181,253,.25)" stroke="#c4b5fd" stroke-width="3"/>
            <path d="M32 100 h24 l6 10 h-36z" fill="#ec4899"/>
            <rect x="60" y="86" width="34" height="38" rx="6" fill="#7c3aed"/>
            <rect x="60" y="86" width="34" height="10" rx="4" fill="#c026ff"/>
        </svg>

        <div class="row g-4">
            <div class="col-md-4">
                <label class="f-label">Durée (minutes) <span class="req" id="dureeReq">*</span></label>
                <div class="f-icon-wrap">
                    <i class="bi bi-stopwatch"></i>
                    <input type="number" min="1" name="duree" id="dureeInput" class="f-input" value="{{ $qcm['duree'] ?? 60 }}">
                </div>
            </div>
            <div class="col-md-4">
                <label class="f-label">Date d'ouverture</label>
                <div class="f-icon-wrap">
                    <i class="bi bi-calendar3"></i>
                    <input type="datetime-local" name="date_debut" id="dateDebut" class="f-input" value="{{ $qcm['date_debut'] ?? '' }}">
                </div>
            </div>
            <div class="col-md-4">
                <label class="f-label">Date de fermeture</label>
                <div class="f-icon-wrap">
                    <i class="bi bi-calendar3"></i>
                    <input type="datetime-local" name="date_fin" id="dateFin" class="f-input" value="{{ $qcm['date_fin'] ?? '' }}">
                </div>
            </div>
            <div class="col-md-4">
                <label class="f-label">Nombre de tentatives</label>
                <div class="f-icon-wrap">
                    <i class="bi bi-arrow-repeat"></i>
                    <input type="text" id="tentativesInfo" class="f-input" readonly>
                </div>
                <input type="hidden" name="tentatives" id="tentativesHidden">
            </div>
        </div>
    </div>

    {{-- D. Questions --}}
    <div class="f-section">
        <div class="f-tab"><i class="bi bi-question-circle-fill"></i> D. Questions</div>

        <div class="d-flex justify-content-end mb-3">
            <div class="f-total">Note totale : <span id="totalNote">0</span></div>
        </div>

        <div id="questionsContainer"></div>

        <button type="button" id="addQuestionBtn" class="f-mini">
            <i class="bi bi-plus-lg"></i> Ajouter une question
        </button>
    </div>

    {{-- E. Étudiants --}}
    <div class="f-section">
        <div class="f-tab"><i class="bi bi-people-fill"></i> E. Étudiants autorisés</div>

        <div class="row g-2 mb-3">
            <div class="col-md-8">
                <div class="f-icon-wrap">
                    <i class="bi bi-search"></i>
                    <input type="text" id="studentSearch" class="f-input" placeholder="Rechercher par nom ou email...">
                </div>
            </div>
            <div class="col-md-4 d-flex align-items-center">
                <div class="form-check">
                    <input type="checkbox" id="selectAll" class="form-check-input">
                    <label for="selectAll" class="form-check-label">Tout sélectionner</label>
                </div>
            </div>
        </div>

        <div class="f-students">
            @foreach($etudiants as $e)
            <div class="form-check student-row" data-search="{{ strtolower($e['nom'].' '.$e['email']) }}">
                <input type="checkbox" class="form-check-input student-check"
                       name="etudiants[]" value="{{ $e['id'] }}" id="etu{{ $e['id'] }}" {{ in_array($e['id'], $qcm['etudiants'] ?? []) ? 'checked' : '' }}>
                <label class="form-check-label" for="etu{{ $e['id'] }}">
                    {{ $e['nom'] }} <small>({{ $e['email'] }})</small>
                </label>
            </div>
            @endforeach
        </div>
        <small class="d-block mt-2" style="color:#b9a8e8">
            <span id="selectedCount">0</span> étudiant(s) sélectionné(s)
        </small>
    </div>

    {{-- Boutons --}}
    <div class="f-actions">
        <button type="button" id="resetBtn" class="f-btn f-btn-reset">
            <i class="bi bi-arrow-clockwise"></i> Réinitialiser
        </button>
        <button type="submit" class="f-btn f-btn-save">
            <i class="bi bi-send-fill"></i> Enregistrer le QCM
        </button>
    </div>
</form>
@endsection

@push('scripts')
<script>
    const container  = document.getElementById('questionsContainer');
    const typeSelect = document.getElementById('typeSelect');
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
    function applyType() {
        const isExam = typeSelect.value === 'Examen';
        dureeInput.required = isExam;
        dateDebut.required  = isExam;
        dateFin.required    = isExam;
        document.getElementById('dureeReq').style.display = isExam ? 'inline' : 'none';
        document.getElementById('tentativesInfo').value   = isExam ? 'Une seule tentative' : 'Illimitées';
        document.getElementById('tentativesHidden').value = isExam ? '1' : 'illimite';
    }
    typeSelect.addEventListener('change', applyType);

    // ===== Questions dynamiques =====
    function optionHTML(qi, oi) {
        return `
        <div class="opt-row">
            <input type="radio" name="questions[${qi}][correct]" value="${oi}" title="Bonne réponse" required>
            <input type="text" class="f-input" name="questions[${qi}][options][${oi}]"
                   placeholder="Proposition de réponse" required>
            <button type="button" class="f-mini danger btn-remove-option">✕</button>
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
                <button type="button" class="f-mini danger btn-remove-question">
                    <i class="bi bi-trash-fill"></i> Supprimer
                </button>
            </div>
            <div class="mb-3">
                <input type="text" class="f-input" name="questions[${qi}][texte]"
                       placeholder="Intitulé de la question" required>
            </div>
            <div class="options-box"></div>
            <div class="d-flex justify-content-between align-items-center mt-2 flex-wrap gap-2">
                <button type="button" class="f-mini btn-add-option">+ Proposition</button>
                <div class="d-flex align-items-center gap-2">
                    <label class="mb-0">Note :</label>
                    <input type="number" min="0" step="0.25" value="1" class="f-input q-note"
                           style="width:100px" name="questions[${qi}][note]" required>
                </div>
            </div>
            <small style="color:#b9a8e8">Cochez le rond de la bonne réponse.</small>
        `;
        container.appendChild(div);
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
    document.getElementById('addQuestionBtn').addEventListener('click', addQuestion);

    // ===== Étudiants =====
    const checks  = document.querySelectorAll('.student-check');
    const countEl = document.getElementById('selectedCount');

    function updateCount() {
        countEl.textContent = [...checks].filter(c => c.checked).length;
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

    // ===== Réinitialiser =====
    document.getElementById('resetBtn').addEventListener('click', () => {
        if (confirm('Réinitialiser tout le formulaire ?')) {
            window.location.href = window.location.pathname;
        }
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