<?php
use Illuminate\Http\Request;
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
        'etudiants' => 3,
        'participants' => 5,
        'resultats' => 42,
    ];
    $qcms = [
        ['id' => 1, 'titre' => 'Examen Java',  'matiere' => 'Java',    'type' => 'Examen',   'date' => '10/12/2026', 'participants' => 18],
        ['id' => 2, 'titre' => 'QCM 1 Laravel', 'matiere' => 'Laravel', 'type' => 'Exercice', 'date' => '03/12/2026', 'participants' => 24],
        ['id' => 3, 'titre' => 'QCM Réseaux',  'matiere' => 'Réseaux', 'type' => 'Exercice', 'date' => '28/11/2026', 'participants' => 0],
    ];
    return view('professeur.dashboard', compact('stats', 'qcms'));
});

Route::get('/etudiant/dashboard', function () {
    $stats = ['moyenne' => 14.83, 'meilleur' => 19, 'taux' => 67];
    $qcms = [
        ['id' => 1, 'titre' => 'Examen Java',    'matiere' => 'Java',    'type' => 'Examen',   'duree' => '45 min', 'statut' => 'disponible'],
        ['id' => 2, 'titre' => 'QCM 1',          'matiere' => 'Laravel', 'type' => 'Exercice', 'duree' => 'Libre',  'statut' => 'disponible'],
        ['id' => 3, 'titre' => 'QCM 2',          'matiere' => 'Réseaux', 'type' => 'Exercice', 'duree' => '20 min', 'statut' => 'termine'],
        ['id' => 4, 'titre' => 'Examen Réseaux', 'matiere' => 'Réseaux', 'type' => 'Examen',   'duree' => '60 min', 'statut' => 'ferme'],
    ];
    return view('etudiant.dashboard', compact('stats', 'qcms'));
});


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
    return redirect('/etudiant/qcm/' . $id . '/resultat');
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
Route::get('/professeur/resultats', function () {
    $qcm = ['id' => 1, 'titre' => 'Examen Java', 'note_totale' => 20];

    $resultats = [
        ['nom' => 'Aya Benali',      'email' => 'aya.benali@est.ma',      'note' => 16,   'bonnes' => 8, 'total' => 10, 'statut' => 'Terminé'],
        ['nom' => 'Youssef Idrissi', 'email' => 'youssef.idrissi@est.ma', 'note' => 9.5,  'bonnes' => 5, 'total' => 10, 'statut' => 'Terminé'],
        ['nom' => 'Salma Fassi',     'email' => 'salma.fassi@est.ma',     'note' => 19,   'bonnes' => 9, 'total' => 10, 'statut' => 'Terminé'],
        ['nom' => 'Omar Alaoui',     'email' => 'omar.alaoui@est.ma',     'note' => null, 'bonnes' => 0, 'total' => 10, 'statut' => 'Non terminé'],
    ];

    $mesQcm = [
        ['id' => 1, 'titre' => 'Examen Java'],
        ['id' => 2, 'titre' => 'QCM 1 Laravel'],
        ['id' => 3, 'titre' => 'QCM Réseaux'],
    ];

    return view('professeur.resultats', compact('qcm', 'resultats', 'mesQcm'));
});

Route::get('/etudiant/qcm/{id}/resultat', function ($id) {
    // Test : id 1 = Examen, autre = Exercice
    $type = ($id == 1) ? 'Examen' : 'Exercice';

    $resultat = [
        'id' => (int) $id,
        'titre' => $type === 'Examen' ? 'Examen Java' : 'QCM 1 Laravel',
        'type' => $type,
        'note' => 16,
        'note_totale' => 20,
        'bonnes' => 8,
        'total' => 10,
        'afficher_corrections' => ($type === 'Exercice'),
        'corrections' => [
            [
                'texte' => 'Quel mot-clé permet d\'hériter d\'une classe en Java ?',
                'options' => ['extends', 'implements', 'inherits', 'super'],
                'choix' => 0, 'correcte' => 0,
            ],
            [
                'texte' => 'Quelle méthode est le point d\'entrée d\'un programme Java ?',
                'options' => ['start()', 'main()', 'run()'],
                'choix' => 2, 'correcte' => 1,
            ],
            [
                'texte' => 'Quel type permet de stocker un nombre décimal ?',
                'options' => ['int', 'boolean', 'double', 'char'],
                'choix' => 2, 'correcte' => 2,
            ],
        ],
    ];

    return view('etudiant.resultat', compact('resultat'));
});
Route::post('/login', function (Request $request) {
    // TEMPORAIRE (démo) : P2 le remplacera par la vraie authentification
    // Si l'email contient "prof" -> dashboard professeur, sinon -> étudiant
    if (str_contains(strtolower($request->email), 'prof')) {
        return redirect('/professeur/dashboard');
    }
    return redirect('/etudiant/dashboard');
});

Route::post('/logout', function () {
    // TEMPORAIRE : P2 ajoutera la vraie déconnexion
    return redirect('/login');
});
// ===== Pages ajoutées =====

// Modifier un QCM (même formulaire que la création, pré-rempli)
Route::get('/professeur/qcm/{id}/edit', function ($id) {
    $qcm = [
        'id' => $id,
        'titre' => 'Examen Java',
        'matiere' => 'Java',
        'type' => 'Examen',
        'description' => 'Examen final du module Java.',
        'duree' => 45,
        'date_debut' => '2026-12-10T09:00',
        'date_fin' => '2026-12-10T11:00',
        'etudiants' => [1, 3],
        'questions' => [
            ['texte' => 'Quel mot-clé permet d\'hériter d\'une classe ?', 'note' => 2, 'correct' => 0,
             'options' => ['extends', 'implements', 'inherits', 'super']],
            ['texte' => 'Quelle méthode est le point d\'entrée ?', 'note' => 2, 'correct' => 1,
             'options' => ['start()', 'main()', 'run()']],
        ],
    ];
    $etudiants = [
        ['id' => 1, 'nom' => 'Aya Benali',      'email' => 'aya.benali@est.ma'],
        ['id' => 2, 'nom' => 'Youssef Idrissi', 'email' => 'youssef.idrissi@est.ma'],
        ['id' => 3, 'nom' => 'Salma Fassi',     'email' => 'salma.fassi@est.ma'],
        ['id' => 4, 'nom' => 'Omar Alaoui',     'email' => 'omar.alaoui@est.ma'],
    ];
    return view('professeur.creer-qcm', compact('qcm', 'etudiants'));
});

Route::put('/professeur/qcm/{id}', function (Request $request, $id) {
    // Temporaire : P2 fera la vraie mise à jour
    Log::info('QCM modifié', ['id' => $id, 'data' => $request->all()]);
    return redirect('/professeur/dashboard')->with('success', 'QCM modifié (test) !');
});

// Supprimer un QCM
Route::delete('/professeur/qcm/{id}', function ($id) {
    // Temporaire : P2 fera la vraie suppression
    return redirect('/professeur/dashboard')->with('success', 'QCM supprimé (test) !');
});

// Login admin + inscription (temporaires)
Route::get('/admin/login', function () {
    return view('auth.login', ['admin' => true]);
});
Route::post('/admin/login', function () {
    return redirect('/professeur/dashboard');
});
Route::post('/register', function () {
    // Temporaire : P2 créera le vrai compte
    return redirect('/login');
});

// URLs de la colega : redirigées vers nos pages
Route::get('/admin/dashboard', fn () => redirect('/professeur/dashboard'));
Route::get('/admin/exams/create', fn () => redirect('/professeur/qcm/create'));
Route::get('/admin/exams/{id}/edit', fn ($id) => redirect('/professeur/qcm/' . $id . '/edit'));
Route::get('/admin/notes', fn () => redirect('/professeur/resultats'));
// Mes QCM (professeur)
Route::get('/professeur/qcm', function () {
    $qcms = [
        ['id' => 1, 'titre' => 'Examen Java',   'matiere' => 'Java',    'type' => 'Examen',   'date' => '10/12/2026', 'participants' => 18],
        ['id' => 2, 'titre' => 'QCM 1 Laravel', 'matiere' => 'Laravel', 'type' => 'Exercice', 'date' => '03/12/2026', 'participants' => 24],
        ['id' => 3, 'titre' => 'QCM Réseaux',   'matiere' => 'Réseaux', 'type' => 'Exercice', 'date' => '28/11/2026', 'participants' => 0],
    ];
    return view('professeur.mes-qcm', compact('qcms'));
});

// Mes QCM (étudiant)
Route::get('/etudiant/qcm', function () {
    $qcms = [
        ['id' => 1, 'titre' => 'Examen Java',    'matiere' => 'Java',    'type' => 'Examen',   'duree' => '45 min', 'statut' => 'disponible'],
        ['id' => 2, 'titre' => 'QCM 1',          'matiere' => 'Laravel', 'type' => 'Exercice', 'duree' => 'Libre',  'statut' => 'disponible'],
        ['id' => 3, 'titre' => 'QCM 2',          'matiere' => 'Réseaux', 'type' => 'Exercice', 'duree' => '20 min', 'statut' => 'termine'],
        ['id' => 4, 'titre' => 'Examen Réseaux', 'matiere' => 'Réseaux', 'type' => 'Examen',   'duree' => '60 min', 'statut' => 'ferme'],
    ];
    return view('etudiant.mes-qcm', compact('qcms'));
});

// Résultats (étudiant)
Route::get('/etudiant/resultats', function () {
    $resultats = [
        ['qcm_id' => 3, 'titre' => 'QCM 2',        'matiere' => 'Réseaux', 'type' => 'Exercice', 'note' => 14, 'note_totale' => 20, 'date' => '28/11/2026'],
        ['qcm_id' => 2, 'titre' => 'QCM 1 Laravel', 'matiere' => 'Laravel', 'type' => 'Exercice', 'note' => 18, 'note_totale' => 20, 'date' => '03/12/2026'],
        ['qcm_id' => 1, 'titre' => 'Examen Java',   'matiere' => 'Java',    'type' => 'Examen',   'note' => 8,  'note_totale' => 20, 'date' => '10/12/2026'],
    ];
    return view('etudiant.mes-resultats', compact('resultats'));
});