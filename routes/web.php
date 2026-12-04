<?php

use Illuminate\Support\Facades\Route;
Route::get('/', function () {
    return redirect('/login');
});
Route::get('/login', function () {
    return view('auth.login');
});
Route::get('/professeur/dashboard', function () {
    $stats = [
        'qcm' => 8,
        'examens' => 3,
        'exercices' => 5,
        'participations' => 42,
    ];
    $qcms = [
        ['id' => 1, 'titre' => 'Examen Java',  'matiere' => 'Java',    'type' => 'Examen',   'date' => '10/12/2026', 'participants' => 18],
        ['id' => 2, 'titre' => 'QCM 1 Laravel', 'matiere' => 'Laravel', 'type' => 'Exercice', 'date' => '03/12/2026', 'participants' => 24],
        ['id' => 3, 'titre' => 'QCM Réseaux',  'matiere' => 'Réseaux', 'type' => 'Exercice', 'date' => '28/11/2026', 'participants' => 0],
    ];
    return view('professeur.dashboard', compact('stats', 'qcms'));
});

Route::get('/etudiant/dashboard', function () {
    $qcms = [
        ['id' => 1, 'titre' => 'Examen Java',   'matiere' => 'Java',    'type' => 'Examen',   'duree' => '45 min', 'statut' => 'disponible'],
        ['id' => 2, 'titre' => 'QCM 1',         'matiere' => 'Laravel', 'type' => 'Exercice', 'duree' => 'Libre',  'statut' => 'disponible'],
        ['id' => 3, 'titre' => 'QCM 2',         'matiere' => 'Réseaux', 'type' => 'Exercice', 'duree' => '20 min', 'statut' => 'termine'],
        ['id' => 4, 'titre' => 'Examen Réseaux','matiere' => 'Réseaux', 'type' => 'Examen',   'duree' => '60 min', 'statut' => 'ferme'],
    ];
    return view('etudiant.dashboard', compact('qcms'));
});

