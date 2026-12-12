<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\ExamAttempt;
use Illuminate\Support\Facades\Auth;

class ResultatController extends Controller
{
    public function index()
    {
        $professeurId = Auth::id();

        // QCM appartenant au professeur connecté
        $mesQcm = Exam::where('user_id', $professeurId)
            ->orderByDesc('created_at')
            ->get(['id', 'titre']);

        // QCM sélectionné (facultatif)
        $qcmId = request()->query('qcm_id', request()->query('qcm'));

$qcm = null;
$resultats = collect();

if (!$qcmId) {
    $qcmId = $mesQcm->first()?->id;
}

        if ($qcmId) {
            $qcm = Exam::where('user_id', $professeurId)
                ->withCount('questions')
                ->findOrFail($qcmId);

            // Tous les étudiants autorisés à ce QCM
            $etudiants = $qcm->etudiants()
                ->select('users.id', 'users.name', 'users.email')
                ->get();

            $resultats = $etudiants->map(function ($etudiant) use ($qcm) {

                // Dernière tentative terminée de cet étudiant
                $attempt = ExamAttempt::where('exam_id', $qcm->id)
                    ->where('user_id', $etudiant->id)
                    ->where('statut', 'termine')
                    ->with('answers.option')
                    ->latest('finished_at')
                    ->first();

                $bonnes = 0;

                if ($attempt) {
                    $bonnes = $attempt->answers
                        ->filter(fn ($answer) =>
                            $answer->option?->is_correct === true
                        )
                        ->count();
                }

                return [
                    'nom' => $etudiant->name,
                    'email' => $etudiant->email,
                    'note' => $attempt?->note,
                    'bonnes' => $bonnes,
                    'total' => $qcm->questions_count,
                    'statut' => $attempt ? 'Terminé' : 'Non terminé',
                ];
            });
        }

        return view('professeur.resultats', compact(
            'qcm',
            'mesQcm',
            'resultats'
        ));
    }
}
