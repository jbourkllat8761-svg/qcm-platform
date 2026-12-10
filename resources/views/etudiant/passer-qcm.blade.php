@extends('layouts.neon')

@section('title', $qcm['titre'])
@section('role', 'Étudiant')
@section('role-label', 'Étudiante')
@section('home', '/etudiant/dashboard')

@section('nav')
    @include('partials.nav-etu-neon')
@endsection

@section('content')
<form id="qcmForm" method="POST" action="/etudiant/qcm/{{ $qcm['id'] }}/soumettre">
    @csrf

    {{-- En-tête : titre + avertissements + timer --}}
    <div class="n-panel mt-0 d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="n-hero-ico" style="width:52px;height:52px;font-size:1.5rem">
                <i class="bi bi-journal-check"></i>
            </div>
            <div>
                <h4 class="mb-0">{{ $qcm['titre'] }}</h4>
                <span class="n-pill {{ $qcm['type'] === 'Examen' ? 'p-exam' : 'p-qcm' }}">{{ $qcm['type'] }}</span>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2">
            @if($qcm['type'] === 'Examen')
                <span id="warningBadge" class="n-warn">⚠ Avertissements : 0</span>
            @endif
            @if($qcm['duree'])
                <div id="timer" class="n-timer"><i class="bi bi-stopwatch"></i> <span id="timerText">--:--</span></div>
            @endif
        </div>
    </div>

    {{-- Progression --}}
    <div class="n-progress my-3"><div id="progressBar"></div></div>

    <div class="row g-3">
        {{-- Question --}}
        <div class="col-lg-9">
            <div class="n-panel mt-0">

                @foreach($qcm['questions'] as $i => $q)
                <div class="question-block {{ $i > 0 ? 'd-none' : '' }}">
                    <p class="mb-1" style="color:var(--muted)">
                        Question {{ $i + 1 }} / {{ count($qcm['questions']) }}
                    </p>
                    <h5 class="mb-4">{{ $q['texte'] }}</h5>

                    @foreach($q['options'] as $o)
                    <label class="n-opt">
                        <input type="radio" name="answers[{{ $q['id'] }}]" value="{{ $o['id'] }}">
                        <span>{{ $o['texte'] }}</span>
                    </label>
                    @endforeach
                </div>
                @endforeach

                <div class="d-flex justify-content-between mt-4">
                    <button type="button" id="prevBtn" class="n-btn n-btn-outline">
                        <i class="bi bi-arrow-left"></i> Précédent
                    </button>
                    <button type="button" id="nextBtn" class="n-btn">
                        Suivant <i class="bi bi-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>

        {{-- Grille + Terminer --}}
        <div class="col-lg-3">
            <div class="n-panel mt-0">
                <h6 class="mb-3">Questions</h6>
                <div class="q-grid mb-3">
                    @foreach($qcm['questions'] as $i => $q)
                        <button type="button" class="q-grid-btn" data-index="{{ $i }}">{{ $i + 1 }}</button>
                    @endforeach
                </div>
                <button type="button" class="n-btn danger w-100"
                        data-bs-toggle="modal" data-bs-target="#confirmModal">
                    <i class="bi bi-flag-fill"></i> Terminer
                </button>
            </div>
        </div>
    </div>

    <input type="hidden" name="auto_submit" id="autoSubmit" value="0">
</form>

{{-- Modal : confirmation --}}
<div class="modal fade" id="confirmModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Terminer le QCM ?</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body"><p id="modalText" class="mb-0"></p></div>
            <div class="modal-footer">
                <button type="button" class="n-btn n-btn-outline" data-bs-dismiss="modal">Continuer</button>
                <button type="button" id="confirmFinish" class="n-btn danger">Oui, terminer</button>
            </div>
        </div>
    </div>
</div>

{{-- Modal : avertissement anti-fraude --}}
@if($qcm['type'] === 'Examen')
<div class="modal fade" id="warningModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title">⚠ Attention</h5></div>
            <div class="modal-body"><p id="warningText" class="mb-0"></p></div>
            <div class="modal-footer">
                <button type="button" class="n-btn" data-bs-dismiss="modal">J'ai compris</button>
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

    function isAnswered(block) { return block.querySelector('input:checked') !== null; }
    function countAnswered()   { return [...blocks].filter(isAnswered).length; }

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

    // Modal de confirmation
    document.getElementById('confirmModal').addEventListener('show.bs.modal', () => {
        const missing = blocks.length - countAnswered();
        modalText.textContent = missing > 0
            ? `Il vous reste ${missing} question(s) sans réponse. Voulez-vous vraiment terminer ?`
            : 'Vous avez répondu à toutes les questions. Confirmer la soumission ?';
    });
    document.getElementById('confirmFinish').addEventListener('click', () => form.submit());

    // Timer
    let remaining = {{ $qcm['duree'] ? $qcm['duree'] * 60 : 'null' }};
    const timerEl   = document.getElementById('timer');
    const timerText = document.getElementById('timerText');

    if (remaining !== null && timerEl) {
        function renderTimer() {
            const m = String(Math.floor(remaining / 60)).padStart(2, '0');
            const s = String(remaining % 60).padStart(2, '0');
            timerText.textContent = `${m}:${s}`;
            timerEl.classList.toggle('danger', remaining <= 60);
        }
        renderTimer();

        const interval = setInterval(() => {
            remaining--;
            renderTimer();
            if (remaining <= 0) {
                clearInterval(interval);
                document.getElementById('autoSubmit').value = '1';
                form.submit();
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

        function logEvent(type) {
            fetch('/etudiant/qcm/{{ $qcm['id'] }}/evenement', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ type: type, at: new Date().toISOString() })
            }).catch(() => {});
        }

        function warn(type, message) {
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

        document.addEventListener('visibilitychange', () => {
            if (document.hidden) warn('tab_hidden', 'Vous avez quitté la page de l\'examen.');
        });
        window.addEventListener('blur', () => {
            warn('window_blur', 'La fenêtre de l\'examen a perdu le focus.');
        });

        ['copy', 'cut', 'paste', 'contextmenu', 'dragstart', 'selectstart'].forEach(evt => {
            document.addEventListener(evt, e => {
                e.preventDefault();
                if (evt !== 'selectstart' && evt !== 'dragstart') logEvent(evt);
            });
        });

        document.addEventListener('keydown', e => {
            const k = e.key.toLowerCase();
            const blocked =
                (e.ctrlKey && ['c', 'v', 'x', 'a', 'p', 's', 'u'].includes(k)) ||
                e.key === 'F12' || e.key === 'PrintScreen' ||
                (e.ctrlKey && e.shiftKey && ['i', 'j', 'c'].includes(k));
            if (blocked) {
                e.preventDefault();
                logEvent('shortcut_' + k);
            }
        });

        window.addEventListener('beforeunload', e => {
            if (!form.dataset.submitting) { e.preventDefault(); e.returnValue = ''; }
        });
        form.addEventListener('submit', () => { form.dataset.submitting = '1'; });
    })();
    @endif

    refresh();
</script>
@endpush