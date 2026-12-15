
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ParametreController;
use App\Http\Controllers\ImportationController;
use App\Http\Controllers\ScannerUploadController;
use App\Http\Controllers\ValidationController;
use App\Http\Controllers\EnseignantController;
use App\Http\Controllers\EvaluationController;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\JuryController;
use App\Http\Controllers\BulletinController;
use App\Http\Controllers\DeliberationController;
use App\Http\Controllers\EspaceEtudiantController;
use App\Http\Controllers\ModuleController;
// Accueil
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Tableau de bord
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

// Pages principales
Route::middleware('auth')->group(function () {

    // Validation : Administrateur et Responsable
    Route::middleware('role:Administrateur,Responsable')->group(function () {

        Route::get('/validation', [ValidationController::class, 'index'])
            ->name('validation');

        Route::post('/validation/{id}', [ValidationController::class, 'traiter'])
            ->name('validation.traiter');
    });

    // Exportation
    Route::view('/exportation', 'exportation')
        ->name('exportation');

    // Profils et modules
    Route::view('/profils', 'profils')
        ->name('profils');

   Route::get('/modules', [ModuleController::class, 'index'])
    ->name('modules');

Route::post('/modules', [ModuleController::class, 'store'])
    ->name('modules.store');

Route::put('/modules/{id}', [ModuleController::class, 'update'])
    ->name('modules.update');

Route::delete('/modules/{id}', [ModuleController::class, 'destroy'])
    ->name('modules.destroy');

    // Profil Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // Paramètres
    Route::get('/parametres', [ParametreController::class, 'index'])
        ->name('parametres');

    Route::post('/parametres', [ParametreController::class, 'update'])
        ->name('parametres.update');

    Route::post('/parametres/mot-de-passe', [ParametreController::class, 'updatePassword'])
        ->name('parametres.password');

    Route::post('/parametres/deconnexion-sessions', [ParametreController::class, 'logoutOtherSessions'])
        ->name('parametres.sessions');

    // Importation
    Route::get('/importation', [ImportationController::class, 'index'])
        ->name('importation');

    Route::post('/importation', [ImportationController::class, 'store'])
        ->name('importation.store');

    // Feuilles de notes
    Route::view('/feuilles-notes', 'feuilles_notes')
        ->name('feuilles-notes');

    // Archives
    Route::view('/archives', 'archives')
        ->name('archives');

    // Scanner / Upload
    Route::get('/scanner-upload', [ScannerUploadController::class, 'index'])
        ->name('scanner.upload');

    Route::post('/scanner-upload', [ScannerUploadController::class, 'store'])
        ->name('scanner.upload.store');

    // Enseignants
    Route::get('/enseignants', [EnseignantController::class, 'index'])
        ->name('enseignants');

    Route::post('/enseignants', [EnseignantController::class, 'store'])
        ->name('enseignants.store');

    // Évaluations
    Route::get('/evaluation', [EvaluationController::class, 'index'])
        ->name('evaluation');

    Route::post('/evaluation', [EvaluationController::class, 'store'])
        ->name('evaluation.store');

    // Étudiants
    Route::get('/etudiants', [EtudiantController::class, 'index'])
        ->name('etudiants');

    Route::post('/etudiants', [EtudiantController::class, 'store'])
        ->name('etudiants.store');

    Route::put('/etudiants/{id}', [EtudiantController::class, 'update'])
        ->name('etudiants.update');

    Route::delete('/etudiants/{id}', [EtudiantController::class, 'destroy'])
        ->name('etudiants.destroy');

    // Notes : consultation autorisée au Responsable
    Route::middleware('role:Enseignant,Administrateur,Responsable')->group(function () {

        Route::get('/notes', [NoteController::class, 'index'])
            ->name('notes');
    });

    // Actions sur les notes : Enseignant et Administrateur uniquement
    Route::middleware('role:Enseignant,Administrateur')->group(function () {

        Route::post('/notes', [NoteController::class, 'store'])
            ->name('notes.store');

        Route::put('/notes/{id}', [NoteController::class, 'update'])
            ->name('notes.update');

        Route::delete('/notes/{id}', [NoteController::class, 'destroy'])
            ->name('notes.destroy');
    });
});

// Authentification Breeze
require __DIR__.'/auth.php';
Route::middleware(['auth', 'role:Etudiant'])->group(function () {
    Route::get('/espace-etudiant', [EspaceEtudiantController::class, 'index'])
        ->name('espace.etudiant');
});

// Espace Jury
Route::middleware(['auth', 'role:Jury'])->group(function () {

    Route::get('/jury', [JuryController::class, 'index'])
        ->name('jury.dashboard');
});

// Bulletins de notes
Route::middleware(['auth', 'role:Administrateur,Responsable,Jury'])->group(function () {

    Route::get('/bulletins', [BulletinController::class, 'index'])
        ->name('bulletins');

    Route::get('/bulletins/{id}', [BulletinController::class, 'show'])
        ->name('bulletins.show');

    Route::get('/bulletins/{id}/telecharger', [BulletinController::class, 'telecharger'])
        ->name('bulletins.telecharger');
});

// Délibérations du Jury
Route::middleware(['auth', 'role:Jury'])->group(function () {

    Route::get('/deliberations', [DeliberationController::class, 'index'])
        ->name('deliberations');

    Route::post('/deliberations/{id}', [DeliberationController::class, 'store'])
        ->name('deliberations.store');
});
Route::post('/filieres', [ModuleController::class, 'storeFiliere'])
    ->name('filieres.store');

Route::put('/filieres/{id}', [ModuleController::class, 'updateFiliere'])
    ->name('filieres.update');

Route::delete('/filieres/{id}', [ModuleController::class, 'destroyFiliere'])
    ->name('filieres.destroy');