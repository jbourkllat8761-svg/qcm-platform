<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\AttemptEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AttemptController extends Controller
{
    // Démarrer ou reprendre un QCM
    
public function show($id)
{
    $userId = Auth::id();

    // Récupérer le QCM
    $exam = Exam::with('questions.options')->findOrFail($id);

    // Vérifier l'affectation uniquement pour les examens
    if (
        $exam->type === 'Examen' &&
        !$exam->etudiants()->where('users.id', $userId)->exists()
    ) {
        abort(403, 'Vous n\'êtes pas autorisé à passer cet examen.');
    }

    $now = now();

    // Vérifier les dates uniquement pour les examens
    if (
        $exam->type === 'Examen' &&
        (
            ($exam->date_debut && $now->lt($exam->date_debut)) ||
            ($exam->date_fin && $now->gt($exam->date_fin))
        )
    ) {
        abort(403, 'Cet examen est fermé.');
    }

    // Chercher une tentative en cours
    $attempt = ExamAttempt::where('exam_id', $exam->id)
        ->where('user_id', $userId)
        ->where('statut', 'en_cours')
        ->latest()
        ->first();

    // Un seul essai pour Examen
    if (!$attempt && $exam->type === 'Examen') {
        $completed = ExamAttempt::where('exam_id', $exam->id)
            ->where('user_id', $userId)
            ->where('statut', 'termine')
            ->exists();

        if ($completed) {
            abort(403, 'Vous avez déjà terminé cet examen.');
        }
    }

    // Mélanger les questions et les réponses
    if (!$attempt) {
        $questionIds = $exam->questions
            ->pluck('id')
            ->shuffle()
            ->values()
            ->all();

        $optionOrders = [];

        foreach ($exam->questions as $question) {
            $optionOrders[$question->id] = $question->options
                ->pluck('id')
                ->shuffle()
                ->values()
                ->all();
        }

        $attempt = ExamAttempt::create([
            'exam_id' => $exam->id,
            'user_id' => $userId,
            'started_at' => $now,
            'statut' => 'en_cours',
            'warnings' => 0,
            'ordre_questions' => $questionIds,
            'ordre_options' => $optionOrders,
        ]);
    }

    // Calculer le temps restant uniquement pour Examen
    $remaining = null;

    if ($exam->type === 'Examen' && $exam->duree) {
        $deadline = $attempt->started_at->copy()
            ->addMinutes($exam->duree);

        $remaining = max(0, (int) ceil(
            $now->diffInSeconds($deadline, false) / 60
        ));

        if ($now->gt($deadline)) {
            $this->finishAttempt($attempt, [], true);

            return redirect("/etudiant/qcm/{$id}/resultat");
        }
    }

    // Préparer les questions dans l'ordre mélangé
    $questionsById = $exam->questions->keyBy('id');
    $questions = [];

    foreach ($attempt->ordre_questions ?? [] as $questionId) {
        $question = $questionsById->get($questionId);

        if (!$question) {
            continue;
        }

        $optionsById = $question->options->keyBy('id');
        $options = [];

        foreach ($attempt->ordre_options[$questionId] ?? [] as $optionId) {
            $option = $optionsById->get($optionId);

            if ($option) {
                $options[] = [
                    'id' => $option->id,
                    'texte' => $option->texte,
                ];
            }
        }

        $questions[] = [
            'id' => $question->id,
            'texte' => $question->texte,
            'options' => $options,
        ];
    }

    // Ne jamais envoyer les bonnes réponses à la vue
    $qcm = [
        'id' => $exam->id,
        'titre' => $exam->titre,
        'type' => $exam->type,
        'duree' => $remaining,
        'questions' => $questions,
    ];

    return view('etudiant.passer-qcm', compact('qcm'));
}


    // Soumettre les réponses
    
public function submit(Request $request, $id)
{
    $attempt = $this->activeAttempt($id);
    $exam = $attempt->exam;

    $data = $request->validate([
        'answers' => ['nullable', 'array'],
        'answers.*' => ['nullable', 'integer'],
        'auto_submit' => ['nullable', 'boolean'],
    ]);

    $autoSubmit = (bool) ($data['auto_submit'] ?? false);

    // Vérifier la durée uniquement pour Examen
    $deadline = null;

    if ($exam->type === 'Examen' && $exam->duree) {
        $deadline = $attempt->started_at->copy()
            ->addMinutes($exam->duree);
    }

    if ($deadline && now()->gt($deadline->copy()->addSeconds(60))) {
        $this->finishAttempt($attempt, [], true);

        return redirect("/etudiant/qcm/{$id}/resultat")
            ->with('error', 'Le délai est dépassé. Votre note est zéro.');
    }

    $answers = $data['answers'] ?? [];

    $this->finishAttempt($attempt, $answers, $autoSubmit);

    return redirect("/etudiant/qcm/{$id}/resultat")
        ->with('success', 'Votre QCM a été soumis.');
}


    // Enregistrer les événements anti-fraude
    
public function event(Request $request, $id)
{
    $exam = Exam::findOrFail($id);

    // Pas de surveillance anti-fraude pour Exercice
    if ($exam->type !== 'Examen') {
        return response()->json(['ok' => true]);
    }

    // Vérifier que l'étudiant est autorisé
    if (!$exam->etudiants()->where('users.id', Auth::id())->exists()) {
        abort(403);
    }

    $attempt = ExamAttempt::where('exam_id', $exam->id)
        ->where('user_id', Auth::id())
        ->where('statut', 'en_cours')
        ->latest()
        ->first();

    if (!$attempt) {
        return response()->json(['ok' => true]);
    }

    $data = $request->validate([
        'type' => ['required', 'string', 'max:100'],
    ]);

    DB::transaction(function () use ($attempt, $data) {
        AttemptEvent::create([
            'attempt_id' => $attempt->id,
            'type' => $data['type'],
            'occurred_at' => now(),
        ]);

        if (in_array($data['type'], ['tab_hidden', 'window_blur'])) {
            $attempt->increment('warnings');
            $attempt->refresh();

            if ($attempt->warnings >= 3) {
                $this->finishAttempt($attempt, [], true);
            }
        }
    });

    return response()->json(['ok' => true]);
}


    // Afficher le résultat et éventuellement la correction
    
public function result($id)
{
    $userId = Auth::id();

    $exam = Exam::with('questions.options')->findOrFail($id);

    // Vérifier l'affectation uniquement pour les examens
    if (
        $exam->type === 'Examen' &&
        !$exam->etudiants()->where('users.id', $userId)->exists()
    ) {
        abort(403);
    }

    // Récupérer la tentative terminée de cet étudiant
    $attempt = ExamAttempt::where('exam_id', $exam->id)
        ->where('user_id', $userId)
        ->where('statut', 'termine')
        ->with(['answers.option', 'answers.question.options'])
        ->latest('finished_at')
        ->firstOrFail();

    // Afficher la correction uniquement pour Exercice
    $afficherCorrections = $exam->type === 'Exercice';
    $corrections = [];

    if ($afficherCorrections) {
        foreach ($attempt->ordre_questions ?? [] as $questionId) {
            $question = $exam->questions
                ->firstWhere('id', $questionId);

            if (!$question) {
                continue;
            }

            $orderedIds = $attempt->ordre_options[$questionId] ?? [];

            $options = [];
            $correctPosition = null;
            $selectedPosition = null;

            foreach ($orderedIds as $optionId) {
                $option = $question->options
                    ->firstWhere('id', $optionId);

                if (!$option) {
                    continue;
                }

                $options[] = $option->texte;

                if ($option->is_correct) {
                    $correctPosition = count($options) - 1;
                }

                $answer = $attempt->answers
                    ->firstWhere('question_id', $questionId);

                if (
                    $answer &&
                    (int) $answer->option_id === (int) $optionId
                ) {
                    $selectedPosition = count($options) - 1;
                }
            }

            $corrections[] = [
                'texte' => $question->texte,
                'options' => $options,
                'choix' => $selectedPosition,
                'correcte' => $correctPosition,
            ];
        }
    }

    $bonnes = $attempt->answers
        ->filter(fn ($answer) => $answer->option?->is_correct === true)
        ->count();

    $resultat = [
        'id' => $exam->id,
        'titre' => $exam->titre,
        'type' => $exam->type,
        'note' => $attempt->note,
        'note_totale' => $exam->questions()->sum('note'),
        'bonnes' => $bonnes,
        'total' => $exam->questions()->count(),
        'afficher_corrections' => $afficherCorrections,
        'corrections' => $corrections,
    ];

    return view('etudiant.resultat', compact('resultat'));
}


    // Récupérer la tentative active du bon étudiant
    private function activeAttempt($examId): ExamAttempt
    {
        return ExamAttempt::where('exam_id', $examId)
            ->where('user_id', Auth::id())
            ->where('statut', 'en_cours')
            ->with('exam')
            ->latest()
            ->firstOrFail();
    }

    // Calculer et enregistrer le résultat
    private function finishAttempt(
        ExamAttempt $attempt,
        array $answers,
        bool $autoSubmit = false
    ): void {
        DB::transaction(function () use ($attempt, $answers, $autoSubmit) {
            $exam = Exam::with('questions.options')->findOrFail($attempt->exam_id);

            $score = 0;

            if (!$autoSubmit || $answers) {
                foreach ($answers as $questionId => $optionId) {
                    if (!$optionId) {
                        continue;
                    }

                    $question = $exam->questions
                        ->firstWhere('id', $questionId);

                    if (!$question) {
                        abort(422, 'Question invalide.');
                    }

                    $option = $question->options
                        ->firstWhere('id', $optionId);

                    if (!$option) {
                        abort(422, 'Réponse invalide pour cette question.');
                    }

                    if ($option->is_correct) {
                        $score += (float) $question->note;
                    }

                    $attempt->answers()->updateOrCreate(
                        ['question_id' => $question->id],
                        ['option_id' => $option->id]
                    );
                }
            }

            $attempt->update([
                'note' => round($score, 2),
                'statut' => 'termine',
                'finished_at' => now(),
                'auto_submitted' => $autoSubmit,
            ]);
        });
    }
}
