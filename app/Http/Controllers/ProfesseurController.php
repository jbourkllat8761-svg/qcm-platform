<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ProfesseurController extends Controller
{
    public function dashboard()
    {
        $professeurId = Auth::id();

        // Nombre total de QCM créés par ce professeur
        $qcmCount = DB::table('exams')
            ->where('user_id', $professeurId)
            ->count();

        // Nombre d'étudiants autorisés
        $etudiantsCount = DB::table('exam_student')
            ->join('exams', 'exam_student.exam_id', '=', 'exams.id')
            ->where('exams.user_id', $professeurId)
            ->distinct()
            ->count('exam_student.user_id');

        // Nombre d'étudiants ayant participé
        $participantsCount = DB::table('exam_attempts')
            ->join('exams', 'exam_attempts.exam_id', '=', 'exams.id')
            ->where('exams.user_id', $professeurId)
            ->distinct()
            ->count('exam_attempts.user_id');

        // Nombre de tentatives terminées
        $resultatsCount = DB::table('exam_attempts')
            ->join('exams', 'exam_attempts.exam_id', '=', 'exams.id')
            ->where('exams.user_id', $professeurId)
            ->where('exam_attempts.statut', 'termine')
            ->count();

        // Statistiques
        $stats = [
            'qcm' => $qcmCount,
            'etudiants' => $etudiantsCount,
            'participants' => $participantsCount,
            'resultats' => $resultatsCount,
        ];

        // Derniers QCM du professeur
        $qcms = DB::table('exams')
            ->leftJoin(
                'exam_attempts',
                'exams.id',
                '=',
                'exam_attempts.exam_id'
            )
            ->where('exams.user_id', $professeurId)
            ->select(
                'exams.id',
                'exams.titre',
                'exams.matiere',
                'exams.type',
                'exams.date_debut',
                'exams.created_at',
                DB::raw('COUNT(exam_attempts.id) as participants')
            )
            ->groupBy(
                'exams.id',
                'exams.titre',
                'exams.matiere',
                'exams.type',
                'exams.date_debut',
                'exams.created_at'
            )
            ->orderByDesc('exams.created_at')
            ->limit(5)
            ->get()
            ->map(function ($qcm) {
                $date = $qcm->date_debut ?? $qcm->created_at;

                return [
                    'id' => $qcm->id,
                    'titre' => $qcm->titre,
                    'matiere' => $qcm->matiere,
                    'type' => $qcm->type,
                    'date' => Carbon::parse($date)->format('d/m/Y'),
                    'participants' => (int) $qcm->participants,
                ];
            });

        return view('professeur.dashboard', compact('stats', 'qcms'));
    }
}
