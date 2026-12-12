<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfesseurController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\ResultatController;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\AttemptController;


/*
|--------------------------------------------------------------------------
| Routes publiques
|--------------------------------------------------------------------------
*/

// Page d'accueil
Route::get('/', [AuthController::class, 'home'])
    ->name('home');

// Connexion
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.post');

// Connexion administrateur / professeur
Route::get('/admin/login', [AuthController::class, 'showLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AuthController::class, 'adminLogin'])
    ->name('admin.login.post');

// Inscription (selon la décision du groupe)
Route::post('/register', [AuthController::class, 'register'])
    ->name('register');


/*
|--------------------------------------------------------------------------
| Routes accessibles aux utilisateurs connectés
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Déconnexion
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');


    /*
    |--------------------------------------------------------------------------
    | Espace professeur
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:professeur')->group(function () {

        // Dashboard professeur
        Route::get('/professeur/dashboard', [ProfesseurController::class, 'dashboard'])
            ->name('professeur.dashboard');

        // Liste des QCM
        Route::get('/professeur/qcm', [ExamController::class, 'index'])
            ->name('professeur.qcm.index');

        // Formulaire de création
        Route::get('/professeur/qcm/create', [ExamController::class, 'create'])
            ->name('professeur.qcm.create');

        // Enregistrer un nouveau QCM
        Route::post('/professeur/qcm', [ExamController::class, 'store'])
            ->name('professeur.qcm.store');

        // Formulaire de modification
        Route::get('/professeur/qcm/{id}/edit', [ExamController::class, 'edit'])
            ->name('professeur.qcm.edit');

        // Modifier un QCM
        Route::put('/professeur/qcm/{id}', [ExamController::class, 'update'])
            ->name('professeur.qcm.update');

        // Supprimer un QCM
        Route::delete('/professeur/qcm/{id}', [ExamController::class, 'destroy'])
            ->name('professeur.qcm.destroy');

        // Résultats des étudiants
        Route::get('/professeur/resultats', [ResultatController::class, 'index'])
            ->name('professeur.resultats');


        /*
         * Anciennes adresses conservées pour compatibilité
         * avec les liens du front-end.
         */

        Route::get('/admin/dashboard', [ProfesseurController::class, 'dashboard']);

        Route::get('/admin/exams/create', [ExamController::class, 'create']);

        Route::get('/admin/exams/{id}/edit', [ExamController::class, 'edit']);

        Route::get('/admin/notes', [ResultatController::class, 'index']);

    });


    /*
    |--------------------------------------------------------------------------
    | Espace étudiant
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:etudiant')->group(function () {

        // Dashboard étudiant
        Route::get('/etudiant/dashboard', [EtudiantController::class, 'dashboard'])
            ->name('etudiant.dashboard');

        // Liste des QCM autorisés
        Route::get('/etudiant/qcm', [EtudiantController::class, 'index'])
            ->name('etudiant.qcm.index');

        // Démarrer ou reprendre un QCM
        Route::get('/etudiant/qcm/{id}', [AttemptController::class, 'show'])
            ->name('etudiant.qcm.show');

        // Soumettre les réponses
        Route::post('/etudiant/qcm/{id}/soumettre', [AttemptController::class, 'submit'])
            ->name('etudiant.qcm.submit');

        // Enregistrer les événements anti-fraude
        Route::post('/etudiant/qcm/{id}/evenement', [AttemptController::class, 'event'])
            ->name('etudiant.qcm.event');

        // Afficher le résultat
        Route::get('/etudiant/qcm/{id}/resultat', [AttemptController::class, 'result'])
            ->name('etudiant.qcm.result');

        // Liste des résultats de l'étudiant
        Route::get('/etudiant/resultats', [EtudiantController::class, 'resultats'])
            ->name('etudiant.resultats');

    });

});