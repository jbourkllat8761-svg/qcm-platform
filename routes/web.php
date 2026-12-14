
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfesseurController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\ResultatController;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\AttemptController;

// Accueil
Route::get('/', function () {
    if (auth()->check()) {
        if (auth()->user()->role === 'professeur') {
            return redirect('/professeur/dashboard');
        }

        return redirect('/etudiant/dashboard');
    }

    return redirect()->route('login');
});

// Authentification
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Routes Professeur
Route::middleware(['auth', 'role:professeur'])->group(function () {

    Route::get('/professeur/dashboard', [ProfesseurController::class, 'dashboard'])
        ->name('professeur.dashboard');

    Route::get('/professeur/qcm', [ExamController::class, 'index'])
        ->name('professeur.qcm.index');

    Route::get('/professeur/qcm/create', [ExamController::class, 'create'])
        ->name('professeur.qcm.create');

    Route::post('/professeur/qcm', [ExamController::class, 'store'])
        ->name('professeur.qcm.store');

    Route::get('/professeur/qcm/{id}/edit', [ExamController::class, 'edit'])
        ->name('professeur.qcm.edit');

    Route::put('/professeur/qcm/{id}', [ExamController::class, 'update'])
        ->name('professeur.qcm.update');

    Route::delete('/professeur/qcm/{id}', [ExamController::class, 'destroy'])
        ->name('professeur.qcm.destroy');

    Route::get('/professeur/resultats', [ResultatController::class, 'index'])
        ->name('professeur.resultats');
});

// Routes Etudiant
Route::middleware(['auth', 'role:etudiant'])->group(function () {

    Route::get('/etudiant/dashboard', [EtudiantController::class, 'dashboard'])
        ->name('etudiant.dashboard');

    Route::get('/etudiant/qcm', [EtudiantController::class, 'index'])
        ->name('etudiant.qcm.index');

    Route::get('/etudiant/qcm/{id}', [AttemptController::class, 'show'])
        ->name('etudiant.qcm.show');

    Route::post('/etudiant/qcm/{id}/soumettre', [AttemptController::class, 'submit'])
        ->name('etudiant.qcm.submit');

    Route::post('/etudiant/qcm/{id}/evenement', [AttemptController::class, 'event'])
        ->name('etudiant.qcm.event');

    Route::get('/etudiant/qcm/{id}/resultat', [AttemptController::class, 'result'])
        ->name('etudiant.qcm.resultat');

    Route::get('/etudiant/resultats', [EtudiantController::class, 'resultats'])
        ->name('etudiant.resultats');
});
