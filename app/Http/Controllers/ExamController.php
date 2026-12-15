<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Question;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ExamController extends Controller
{
    // Liste des QCM du professeur connecté
    public function index()
    {
        $qcms = Exam::where('user_id', Auth::id())
            ->withCount('attempts')
            ->latest()
            ->get();

        return view('professeur.mes-qcm', compact('qcms'));
    }

    // Formulaire de création
    public function create()
    {
        $etudiants = User::where('role', 'etudiant')
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        return view('professeur.creer-qcm', compact('etudiants'));
    }

    // Enregistrer un nouveau QCM
    public function store(Request $request)
    {
        $data = $request->validate(
            $this->validationRules(),
            $this->validationMessages()
        );

        $this->validateCorrectOptions($data['questions']);

        DB::transaction(function () use ($data) {
            $exam = Exam::create([
                'user_id' => Auth::id(),
                'titre' => $data['titre'],
                'matiere' => $data['matiere'],
                'type' => $data['type'],
                'description' => $data['description'] ?? null,
                'duree' => $data['type'] === 'Examen'
                    ? $data['duree']
                    : null,
                'date_debut' => $data['type'] === 'Examen'
                    ? $data['date_debut']
                    : null,
                'date_fin' => $data['type'] === 'Examen'
                    ? $data['date_fin']
                    : null,
                'tentatives' => $data['type'] === 'Examen'
                    ? 1
                    : null,
            ]);

            $this->saveQuestions($exam, $data['questions']);

            if ($data['type'] === 'Examen') {
    $exam->etudiants()->sync($data['etudiants'] ?? []);
} else {
    $exam->etudiants()->sync([]);
}
        });

        return redirect('/professeur/qcm')
            ->with('success', 'QCM créé avec succès.');
    }

    // Afficher le formulaire de modification
    public function edit($id)
    {
        $qcm = Exam::where('user_id', Auth::id())
            ->with(['questions.options', 'etudiants'])
            ->findOrFail($id);

        $etudiants = User::where('role', 'etudiant')
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        $modificationQuestionsAutorisee = !$qcm->attempts()->exists();

        return view('professeur.creer-qcm', compact(
            'qcm',
            'etudiants',
            'modificationQuestionsAutorisee'
        ));
    }

    // Modifier un QCM
    public function update(Request $request, $id)
    {
        $qcm = Exam::where('user_id', Auth::id())
            ->findOrFail($id);

        $hasAttempts = $qcm->attempts()->exists();

        $data = $request->validate(
            $this->validationRules(!$hasAttempts),
            $this->validationMessages()
        );

        if (!$hasAttempts) {
            $this->validateCorrectOptions($data['questions']);
        }

        DB::transaction(function () use ($qcm, $data, $hasAttempts) {
            $qcm->update([
                'titre' => $data['titre'],
                'matiere' => $data['matiere'],
                'type' => $data['type'],
                'description' => $data['description'] ?? null,
                'duree' => $data['type'] === 'Examen'
                    ? $data['duree']
                    : null,
                'date_debut' => $data['type'] === 'Examen'
                    ? $data['date_debut']
                    : null,
                'date_fin' => $data['type'] === 'Examen'
                    ? $data['date_fin']
                    : null,
                'tentatives' => $data['type'] === 'Examen'
                    ? 1
                    : null,
            ]);

            // Les questions sont modifiables uniquement
            // si aucune tentative n'existe.
            if (!$hasAttempts) {
                $qcm->questions()->delete();
                $this->saveQuestions($qcm, $data['questions']);
            }

            if ($data['type'] === 'Examen') {
    $qcm->etudiants()->sync($data['etudiants'] ?? []);
} else {
    $qcm->etudiants()->sync([]);
}
        });

        return redirect('/professeur/qcm')
            ->with('success', 'QCM modifié avec succès.');
    }

    // Supprimer un QCM
    public function destroy($id)
    {
        $qcm = Exam::where('user_id', Auth::id())
            ->findOrFail($id);

        $qcm->delete();

        return redirect('/professeur/qcm')
            ->with('success', 'QCM supprimé avec succès.');
    }

    // Règles de validation
    private function validationRules(bool $includeQuestions = true): array
    {
        $rules = [
            'titre' => ['required', 'string', 'max:255'],
            'matiere' => ['required', 'string', 'max:100'],
            'type' => ['required', Rule::in(['Exercice', 'Examen'])],
            'description' => ['nullable', 'string', 'max:500'],
            'duree' => [
                Rule::requiredIf(fn () => request('type') === 'Examen'),
                'nullable',
                'integer',
                'min:1',
            ],
            'date_debut' => [
                Rule::requiredIf(fn () => request('type') === 'Examen'),
                'nullable',
                'date',
            ],
            'date_fin' => [
                Rule::requiredIf(fn () => request('type') === 'Examen'),
                'nullable',
                'date',
                'after:date_debut',
            ],
            'etudiants' => ['nullable', 'array'],
            'etudiants.*' => [
                'integer',
                'distinct',
                Rule::exists('users', 'id')
                    ->where(fn ($query) => $query->where('role', 'etudiant')),
            ],
        ];

        if ($includeQuestions) {
            $rules = array_merge($rules, [
                'questions' => ['required', 'array', 'min:1'],
                'questions.*.texte' => ['required', 'string'],
                'questions.*.note' => ['required', 'numeric', 'min:0'],
                'questions.*.options' => ['required', 'array', 'min:2'],
                'questions.*.options.*' => [
                    'required',
                    'string',
                    'max:500',
                ],
                'questions.*.correct' => [
                    'required',
                    'integer',
                    'min:0',
                ],
            ]);
        }

        return $rules;
    }

    // Messages de validation en français
    private function validationMessages(): array
    {
        return [
            'titre.required' => 'Le titre est obligatoire.',
            'matiere.required' => 'La matière est obligatoire.',
            'type.required' => 'Le type du QCM est obligatoire.',
            'type.in' => 'Le type doit être Exercice ou Examen.',
            'duree.required' => 'La durée est obligatoire pour un examen.',
            'duree.min' => 'La durée doit être supérieure à zéro.',
            'date_debut.required' => 'La date de début est obligatoire.',
            'date_fin.required' => 'La date de fin est obligatoire.',
            'date_fin.after' => 'La date de fin doit être après la date de début.',
            'questions.required' => 'Ajoutez au moins une question.',
            'questions.min' => 'Le QCM doit contenir au moins une question.',
            'questions.*.texte.required' => 'Le texte de chaque question est obligatoire.',
            'questions.*.options.min' => 'Chaque question doit avoir au moins deux options.',
            'questions.*.correct.required' => 'Choisissez la bonne réponse.',
            'etudiants.*.exists' => 'Un étudiant sélectionné est invalide.',
        ];
    }

    // Vérifier que l'index de la bonne réponse existe
    private function validateCorrectOptions(array $questions): void
    {
        foreach ($questions as $index => $question) {
            $options = $question['options'] ?? [];
            $correct = $question['correct'] ?? null;

            if (
                !is_array($options) ||
                !array_key_exists((int) $correct, $options)
            ) {
                abort(422, 'La bonne réponse sélectionnée est invalide.');
            }
        }
    }

    // Enregistrer les questions et leurs options
    private function saveQuestions(Exam $exam, array $questions): void
    {
        foreach ($questions as $questionIndex => $questionData) {
            $question = $exam->questions()->create([
                'texte' => $questionData['texte'],
                'note' => $questionData['note'],
                'ordre' => $questionIndex,
            ]);

            foreach ($questionData['options'] as $optionIndex => $optionText) {
                $question->options()->create([
                    'texte' => $optionText,
                    'is_correct' => (
                        (int) $optionIndex ===
                        (int) $questionData['correct']
                    ),
                    'ordre' => $optionIndex,
                ]);
            }
        }
    }
}
