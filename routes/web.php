<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuditeurController;
use App\Http\Controllers\Auth\AuditeurAuthController;
use App\Http\Controllers\Auth\UserAuthController;
use App\Http\Controllers\dashboardController;

// ********PAGES D'ACCUEIL PUBLIQUES******* //
Route::get('/', [HomeController::class, 'index'])->name('index');
Route::get('/accueil', [HomeController::class, 'accueil'])->name('accueil');
Route::get('/filieres/{niveau}', [HomeController::class, 'filieresByNiveau'])->name('filiere.niveau');
Route::get('/programme', [HomeController::class, 'programme'])->name('programme');
Route::get('/equipe', [HomeController::class, 'equipe'])->name('equipe');
Route::get('/conditions', [HomeController::class, 'conditions'])->name('conditions');
Route::get('/modalites', [HomeController::class, 'modalites'])->name('modalites');
Route::get('/ismparis', [HomeController::class, 'ismparis'])->name('ismparis');


######
Route::get('/reset', [HomeController::class, 'reset'])->name('reset');
Route::post('/reset/send-otp', [HomeController::class, 'sendOtp'])->name('reset.sendOtp');
Route::post('/reset/verify-otp', [HomeController::class, 'verifyOtp'])->name('reset.verifyOtp');
Route::post('/reset/change-password', [HomeController::class, 'changePassword'])->name('reset.changePassword');
Route::post('/reset/select-account', [HomeController::class, 'selectAccount'])->name('reset.selectAccount');
#######

Route::get('/verification', [HomeController::class, 'verification'])->name('verification');
Route::post('/verification/check-matricule', [HomeController::class, 'checkMatricule'])->name('verification.check.matricule');
Route::post('/verification/confirm-inscription', [HomeController::class, 'confirmerInscription'])->name('verification.confirm.inscription');

Route::get('/ecoles/{niveau}', [HomeController::class, 'ecolesByNiveau'])
     ->name('ecoles.niveau');
Route::get(
    '/ecole/{ecole}/{niveau}/',
    [HomeController::class, 'filieresParEcoleEtNiveau']
)->name('ecole.filieres.niveau');

// Inscriptions
Route::get('/inscription/{token}', [HomeController::class, 'inscription'])->name('inscription');
Route::post('/inscription/{token}', [HomeController::class, 'storeinscription'])->name('storeinscription');
Route::get('/inscription-success', [HomeController::class, 'successinscription'])->name('inscription.success');

// ********CONNEXION AUDITEUR******** //
// Route pour afficher le formulaire de login
Route::prefix('auditeur')->name('auditeur.')->group(function () {
    Route::get('/login', [AuditeurAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuditeurAuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AuditeurAuthController::class, 'logout'])->name('logout');

    // Route pour connexion admin vers espace auditeur
    Route::post('/login-as', [AuditeurAuthController::class, 'loginAsAuditeur'])->name('login.as');
});

// ********ESPACE AUDITEUR PROTÉGÉ******** //



