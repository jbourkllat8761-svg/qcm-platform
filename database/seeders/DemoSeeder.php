<?php

namespace Database\Seeders;

use App\Models\Exam;
use App\Models\Option;
use App\Models\Question;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@easyqcm.test')->first();

        Student::updateOrCreate(
            ['email' => 'etudiant@uca.ac.ma'],
            ['name' => 'Etudiant Test']
        );

        $exam = Exam::updateOrCreate(
            ['title' => 'QCM Demo PHP', 'user_id' => $admin->id],
            [
                'description' => 'QCM de test',
                'subject' => 'PHP',
                'type' => 'exercice',
                'duration' => null,
                'max_attempts' => null,
                'shuffle_questions' => false,
                'shuffle_options' => false,
                'show_correct_answers' => true,
            ]
        );

        if ($exam->questions()->count() === 0) {
            $q1 = Question::create([
                'exam_id' => $exam->id,
                'question_text' => 'PHP est un langage ?',
                'points' => 1,
            ]);
            Option::create(['question_id' => $q1->id, 'option_text' => 'Côté serveur', 'is_correct' => true]);
            Option::create(['question_id' => $q1->id, 'option_text' => 'Compilé uniquement', 'is_correct' => false]);
            Option::create(['question_id' => $q1->id, 'option_text' => 'Un SGBD', 'is_correct' => false]);

            $q2 = Question::create([
                'exam_id' => $exam->id,
                'question_text' => 'Quel symbole commence une variable PHP ?',
                'points' => 1,
            ]);
            Option::create(['question_id' => $q2->id, 'option_text' => '$', 'is_correct' => true]);
            Option::create(['question_id' => $q2->id, 'option_text' => '@', 'is_correct' => false]);
            Option::create(['question_id' => $q2->id, 'option_text' => '#', 'is_correct' => false]);
        }
    }
}
