<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\ExamAttempt;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class EtudiantController extends Controller
{
    // Dashboard de l'étudiant
    public function dashboard()
    {
        $userId = Auth::id();

        // Tentatives terminées de l'étudiant
        $attempts = ExamAttempt::where('user_id', $userId)
            ->where('statut', 'termine')
            ->with('exam.questions')
            ->get();

        // Calcul des statistiques sur 20
        $scores = $attempts->map(function ($attempt) {
            $total = (float) $attempt->exam->questions->sum('note');

            if ($total <= 0) {
                return 0;
            }

            return ((float) $attempt->note / $total) * 20;
        });

        $stats = [
            'moyenne' => round($scores->avg() ?? 0, 2),
            'meilleur' => round($scores->max() ?? 0, 2),
            'taux' => $scores->isEmpty()
                ? 0
                : round(($scores->filter(fn ($score) => $score >= 10)->count()
                    / $scores->count()) * 100, 2),
        ];

        // QCM autorisés pour cet étudiant
        $qcms = $this->getQcmsEtudiant();

        return view('etudiant.dashboard', compact('stats', 'qcms'));
    }

    // Liste des QCM autorisés
    public function index()
    {
        $qcms = $this->getQcmsEtudiant();

        return view('etudiant.mes-qcm', compact('qcms'));
    }

    // Historique des résultats
    public function resultats()
    {
        $attempts = ExamAttempt::where('user_id', Auth::id())
            ->where('statut', 'termine')
            ->with(['exam.questions'])
            ->orderByDesc('finished_at')
            ->get();

        $resultats = $attempts->map(function ($attempt) {
            $exam = $attempt->exam;
            $noteTotale = (float) $exam->questions->sum('note');

            return [
                'qcm_id' => $exam->id,
                'titre' => $exam->titre,
                'matiere' => $exam->matiere,
                'type' => $exam->type,
                'note' => $attempt->note,
                'note_totale' => $noteTotale,
                'date' => $attempt->finished_at
                    ? $attempt->finished_at->format('d/m/Y')
                    : $attempt->created_at->format('d/m/Y'),
            ];
        });

        return view('etudiant.mes-resultats', compact('resultats'));
    }

    // Préparer la liste des QCM et leur statut
    
private function getQcmsEtudiant()
{
    $userId = Auth::id();
    $now = Carbon::now();

    $exams = Exam::where(function ($query) use ($userId) {
            $query->where('type', 'Exercice')
                ->orWhere(function ($q) use ($userId) {
                    $q->where('type', 'Examen')
                        ->whereHas('etudiants', function ($studentQuery) use ($userId) {
                            $studentQuery->where('users.id', $userId);
                        });
                });
        })
        ->with([
            'attempts' => function ($query) use ($userId) {
                $query->where('user_id', $userId);
            },
        ])
        ->withCount('questions')
        ->orderByDesc('created_at')
        ->get();

    return $exams->map(function ($exam) use ($now) {
        $attemptTerminee = $exam->attempts
            ->contains('statut', 'termine');

        if ($exam->type === 'Exercice') {
            $statut = 'disponible';
        } elseif ($attemptTerminee) {
            $statut = 'termine';
        } elseif (
            ($exam->date_debut && $now->lt($exam->date_debut)) ||
            ($exam->date_fin && $now->gt($exam->date_fin))
        ) {
            $statut = 'ferme';
        } else {
            $statut = 'disponible';
        }

        return [
            'id' => $exam->id,
            'titre' => $exam->titre,
            'matiere' => $exam->matiere,
            'type' => $exam->type,
            'duree' => $exam->type === 'Exercice'
                ? 'Libre'
                : $exam->duree . ' min',
            'statut' => $statut,
        ];
    });
}

}
