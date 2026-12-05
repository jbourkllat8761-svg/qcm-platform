@extends('layouts.app')

@section('title', $qcm['titre'])

@section('nav-links')
    <li class="nav-item"><span class="nav-link">{{ $qcm['titre'] }}</span></li>
@endsection

@section('content')
<form id="qcmForm" method="POST" action="/etudiant/qcm/{{ $qcm['id'] }}/soumettre">
    @csrf

   {{-- En-tête : titre + timer --}}
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">{{ $qcm['titre'] }}</h4>
    <div class="d-flex gap-2 align-items-center">
        @if($qcm['type'] === 'Examen')
            <span id="warningBadge" class="fraud-badge">⚠ Avertissements : 0</span>
        @endif
        @if($qcm['duree'])
            <div id="timer" class="timer-box">--:--</div>
        @endif
    </div>
</div>

    {{-- Barre de progression --}}
    <div class="progress mb-4" style="height: 10px;">
        <div id="progressBar" class="progress-bar" style="width: 0%"></div>
    </div>

    <div class="row g-4">
        {{-- Questions --}}
        <div class="col-lg-9">
            <div class="card card-qcm">
                <div class="card-body p-4">

                    @foreach($qcm['questions'] as $i => $q)
                    <div class="question-block {{ $i > 0 ? 'd-none' : '' }}">
                        <p class="text-muted mb-1">
                            Question {{ $i + 1 }} / {{ count($qcm['questions']) }}
                        </p>
                        <h5 class="mb-4">{{ $q['texte'] }}</h5>

                        @foreach($q['options'] as $o)
                        <label class="option-item">
                            <input type="radio"
                                   name="answers[{{ $q['id'] }}]"
                                   value="{{ $o['id'] }}">
                            <span>{{ $o['texte'] }}</span>
                        </label>
                        @endforeach
                    </div>
                    @endforeach

                    {{-- Navigation --}}
                    <div class="d-flex justify-content-between mt-4">
                        <button type="button" id="prevBtn" class="btn btn-outline-secondary">← Précédent</button>
                        <button type="button" id="nextBtn" class="btn btn-primary">Suivant →</button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Grille des questions + Terminer --}}
        <div class="col-lg-3">
            <div class="card card-qcm">
                <div class="card-body">
                    <h6 class="mb-3">Questions</h6>
                    <div class="q-grid mb-3">
                        @foreach($qcm['questions'] as $i => $q)
                            <button type="button" class="q-grid-btn" data-index="{{ $i }}">{{ $i + 1 }}</button>
                        @endforeach
                    </div>
                    <button type="button" class="btn btn-danger w-100"
                            data-bs-toggle="modal" data-bs-target="#confirmModal">
                        Terminer
                    </button>
                </div>
            </div>
        </div>
    </div>

    <input type="hidden" name="auto_submit" id="autoSubmit" value="0">
</form>

{{-- Modal de confirmation --}}
<div class="modal fade" id="confirmModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Terminer le QCM ?</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p id="modalText" class="mb-0"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Continuer</button>
                <button type="button" id="confirmFinish" class="btn btn-danger">Oui, terminer</button>
            </div>
        </div>
    </div>
</div>
@if($qcm['type'] === 'Examen')
<div class="modal fade" id="warningModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title">⚠ Attention</h5>
            </div>
            <div class="modal-body">
                <p id="warningText" class="mb-0"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">J'ai compris</button>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
    const form      = document.getElementById('qcmForm');
    const blocks    = document.querySelectorAll('.question-block');
    const gridBtns  = document.querySelectorAll('.q-grid-btn');
    const prevBtn   = document.getElementById('prevBtn');
    const nextBtn   = document.getElementById('nextBtn');
    const bar       = document.getElementById('progressBar');
    const modalText = document.getElementById('modalText');
    let current = 0;

    function isAnswered(block) {
        return block.querySelector('input:checked') !== null;
    }

    function countAnswered() {
        return [...blocks].filter(isAnswered).length;
    }

    function refresh() {
        blocks.forEach((b, i) => b.classList.toggle('d-none', i !== current));
        gridBtns.forEach((btn, i) => {
            btn.classList.toggle('current', i === current);
            btn.classList.toggle('answered', isAnswered(blocks[i]));
        });
        prevBtn.disabled = current === 0;
        nextBtn.disabled = current === blocks.length - 1;
        bar.style.width = (countAnswered() / blocks.length * 100) + '%';
    }

    prevBtn.addEventListener('click', () => { current--; refresh(); });
    nextBtn.addEventListener('click', () => { current++; refresh(); });
    gridBtns.forEach(btn => btn.addEventListener('click', () => {
        current = parseInt(btn.dataset.index);
        refresh();
    }));
    form.addEventListener('change', refresh);

    // Modal : afficher le nombre de questions sans réponse
    document.getElementById('confirmModal').addEventListener('show.bs.modal', () => {
        const missing = blocks.length - countAnswered();
        modalText.textContent = missing > 0
            ? `Il vous reste ${missing} question(s) sans réponse. Voulez-vous vraiment terminer ?`
            : 'Vous avez répondu à toutes les questions. Confirmer la soumission ?';
    });
    document.getElementById('confirmFinish').addEventListener('click', () => form.submit());

    // Timer (seulement si une durée est définie)
    let remaining = {{ $qcm['duree'] ? $qcm['duree'] * 60 : 'null' }};
    const timerEl = document.getElementById('timer');

    if (remaining !== null && timerEl) {
        function renderTimer() {
            const m = String(Math.floor(remaining / 60)).padStart(2, '0');
            const s = String(remaining % 60).padStart(2, '0');
            timerEl.textContent = `${m}:${s}`;
            timerEl.classList.toggle('danger', remaining <= 60);
        }
        renderTimer();

        const interval = setInterval(() => {
            remaining--;
            renderTimer();
            if (remaining <= 0) {
                clearInterval(interval);
                document.getElementById('autoSubmit').value = '1';
                form.submit(); // soumission automatique
            }
        }, 1000);
    }
     // ===== Anti-fraude (examens uniquement) =====
@if($qcm['type'] === 'Examen')
(function () {
    const MAX_WARNINGS = 3;
    let warnings = 0;
    let lastEventAt = 0;
    const badge = document.getElementById('warningBadge');
    const warningModal = new bootstrap.Modal(document.getElementById('warningModal'));
    const warningText = document.getElementById('warningText');
    const csrf = document.querySelector('meta[name="csrf-token"]').content;

    document.querySelector('main').classList.add('exam-protected');

    // 1) Envoi de l'événement au serveur (P3 l'enregistrera)
    function logEvent(type) {
        fetch('/etudiant/qcm/{{ $qcm['id'] }}/evenement', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrf,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ type: type, at: new Date().toISOString() })
        }).catch(() => {}); // on ignore les erreurs réseau
    }

    // 2) Avertissement
    function warn(type, message) {
        // Anti-doublon : blur + visibilitychange arrivent presque ensemble
        const now = Date.now();
        if (now - lastEventAt < 1500) return;
        lastEventAt = now;

        warnings++;
        badge.textContent = '⚠ Avertissements : ' + warnings;
        logEvent(type);

        if (warnings >= MAX_WARNINGS) {
            warningText.textContent = 'Nombre maximum d\'avertissements atteint. Votre examen va être soumis.';
            warningModal.show();
            setTimeout(() => {
                document.getElementById('autoSubmit').value = '1';
                form.submit();
            }, 2500);
        } else {
            warningText.textContent = message + ' (' + warnings + '/' + MAX_WARNINGS + ')';
            warningModal.show();
        }
    }

    // 3) Sortie de la page / changement d'onglet
    document.addEventListener('visibilitychange', () => {
        if (document.hidden) warn('tab_hidden', 'Vous avez quitté la page de l\'examen.');
    });
    window.addEventListener('blur', () => {
        warn('window_blur', 'La fenêtre de l\'examen a perdu le focus.');
    });

    // 4) Blocage copier / coller / couper / clic droit / glisser
    ['copy', 'cut', 'paste', 'contextmenu', 'dragstart', 'selectstart'].forEach(evt => {
        document.addEventListener(evt, e => {
            e.preventDefault();
            if (evt !== 'selectstart' && evt !== 'dragstart') logEvent(evt);
        });
    });

    // 5) Raccourcis clavier
    document.addEventListener('keydown', e => {
        const k = e.key.toLowerCase();
        const blocked =
            (e.ctrlKey && ['c', 'v', 'x', 'a', 'p', 's', 'u'].includes(k)) ||
            e.key === 'F12' ||
            e.key === 'PrintScreen' ||
            (e.ctrlKey && e.shiftKey && ['i', 'j', 'c'].includes(k));
        if (blocked) {
            e.preventDefault();
            logEvent('shortcut_' + k);
        }
    });

    // 6) Confirmation avant de fermer/rafraîchir la page
    window.addEventListener('beforeunload', e => {
        if (!form.dataset.submitting) {
            e.preventDefault();
            e.returnValue = '';
        }
    });
    form.addEventListener('submit', () => { form.dataset.submitting = '1'; });
})();
@endif
    refresh();
</script>
@endpush