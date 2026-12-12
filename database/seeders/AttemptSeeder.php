<?php

namespace Database\Seeders;

use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\User;
use Illuminate\Database\Seeder;

class AttemptSeeder extends Seeder
{
    public function run(): void
    {
        // [email, titre du QCM, numéros (1-based) des questions ratées (null = en cours), warnings, événements]
        $attempts = [
            ['aya.benali@est.ma', 'Examen Java', [9, 10], 0, []],
            ['youssef.idrissi@est.ma', 'Examen Java', [3, 4, 5, 6, 7], 2, ['changement_onglet', 'perte_focus']],
            ['salma.fassi@est.ma', 'Examen Java', [10], 0, []],
            ['omar.alaoui@est.ma', 'Examen Java', null, 0, []],
            ['aya.benali@est.ma', 'QCM 1 Laravel', [5], 0, []],
            ['aya.benali@est.ma', 'QCM Réseaux', [1], 0, []],
        ];

        foreach ($attempts as [$email, $titre, $rates, $warnings, $events]) {
            $user = User::where('email', $email)->firstOrFail();
            $exam = Exam::where('titre', $titre)->firstOrFail();
            $enCours = $rates === null;

            $attempt = ExamAttempt::firstOrCreate(
                ['exam_id' => $exam->id, 'user_id' => $user->id],
                [
                    'started_at' => $enCours ? now()->subMinutes(10) : now()->subHours(3),
                    'statut' => $enCours ? 'en_cours' : 'termine',
                    'warnings' => $warnings,
                    'auto_submitted' => false,
                ]
            );

            if (! $attempt->wasRecentlyCreated || $enCours) {
                continue;
            }

            $note = 0;
            $questions = $exam->questions()->with('options')->orderBy('ordre')->get();

            foreach ($questions as $i => $question) {
                $bonne = $question->options->firstWhere('is_correct', true);
                $fausse = $question->options->firstWhere('is_correct', false);
                $choix = in_array($i + 1, $rates) ? $fausse : $bonne;

                $attempt->answers()->create([
                    'question_id' => $question->id,
                    'option_id' => $choix->id,
                ]);

                if ($choix->is_correct) {
                    $note += $question->note;
                }
            }

            $attempt->update([
                'finished_at' => $attempt->started_at->copy()->addMinutes(30),
                'note' => $note,
            ]);

            foreach ($events as $n => $type) {
                $attempt->events()->create([
                    'type' => $type,
                    'occurred_at' => $attempt->started_at->copy()->addMinutes(5 + $n * 3),
                ]);
            }
        }
    }
}
