<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Log;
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
use Illuminate\Http\Request;

Route::get('/etudiant/qcm/{id}', function ($id) {
    $qcm = [
        'id' => $id,
        'titre' => 'Examen Java',
        'type' => 'Examen',
        'duree' => 1, // en minutes (null = pas de timer, pour un exercice)
        'questions' => [
            ['id' => 1, 'texte' => 'Quel mot-clé permet d\'hériter d\'une classe en Java ?', 'options' => [
                ['id' => 1, 'texte' => 'extends'],
                ['id' => 2, 'texte' => 'implements'],
                ['id' => 3, 'texte' => 'inherits'],
                ['id' => 4, 'texte' => 'super'],
            ]],
            ['id' => 2, 'texte' => 'Quelle méthode est le point d\'entrée d\'un programme Java ?', 'options' => [
                ['id' => 5, 'texte' => 'start()'],
                ['id' => 6, 'texte' => 'main()'],
                ['id' => 7, 'texte' => 'run()'],
            ]],
            ['id' => 3, 'texte' => 'Quel type permet de stocker un nombre décimal ?', 'options' => [
                ['id' => 8, 'texte' => 'int'],
                ['id' => 9, 'texte' => 'boolean'],
                ['id' => 10, 'texte' => 'double'],
                ['id' => 11, 'texte' => 'char'],
            ]],
        ],
    ];
    return view('etudiant.passer-qcm', compact('qcm'));
});

Route::post('/etudiant/qcm/{id}/soumettre', function (Request $request, $id) {
    // Temporaire : P3 fera la vraie correction
    return redirect('/etudiant/dashboard')
        ->with('success', 'QCM soumis ! Réponses : ' . json_encode($request->input('answers')));
});
Route::post('/etudiant/qcm/{id}/evenement', function (Request $request, $id) {
    // Temporaire : P3 enregistrera ça dans la base
    Log::info('Événement examen', ['qcm' => $id, 'data' => $request->all()]);
    return response()->json(['ok' => true]);
});
Route::get('/professeur/qcm/create', function () {
    $etudiants = [
        ['id' => 1, 'nom' => 'Aya Benali',     'email' => 'aya.benali@est.ma'],
        ['id' => 2, 'nom' => 'Youssef Idrissi', 'email' => 'youssef.idrissi@est.ma'],
        ['id' => 3, 'nom' => 'Salma Fassi',    'email' => 'salma.fassi@est.ma'],
        ['id' => 4, 'nom' => 'Omar Alaoui',    'email' => 'omar.alaoui@est.ma'],
    ];
    return view('professeur.creer-qcm', compact('etudiants'));
});

Route::post('/professeur/qcm', function (Request $request) {
    // Temporaire : P2 fera la vraie validation + sauvegarde
    Log::info('Nouveau QCM', $request->all());
    return redirect('/professeur/dashboard')->with('success', 'QCM créé (test) !');
});