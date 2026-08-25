<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\auditeurController;
use App\Http\Controllers\Auth\AuditeurAuthController;

// ✅ AJOUTEZ ->prefix('auditeur') ICI
Route::middleware(['auditeur.session'])->prefix('auditeur')->name('auditeur.')->group(function () {

    // Dashboard → URL sera /auditeur/dashboard
    Route::get('/', [AuditeurController::class, 'index_auditeur'])
        ->name('dashboard');

    // Dossiers
    Route::get('/dossier', [AuditeurController::class, 'ismparis_dossier'])
        ->name('dossier');
    Route::post('/dossier/save', [AuditeurController::class, 'save_dossier'])
        ->name('dossier.save');
    Route::get('/dossier-2', [AuditeurController::class, 'dossier_2'])->name('dossier.2');
    Route::post('/dossier-2/save', [AuditeurController::class, 'save_dossier_2'])
        ->name('dossier.2.save');
    Route::post('/experience/add', [AuditeurController::class, 'add_experience'])
        ->name('experience.add');
    Route::put('/experience/{id}', [AuditeurController::class, 'update_experience'])
        ->name('experience.update');
    Route::delete('/experience/{id}', [AuditeurController::class, 'delete_experience'])
        ->name('experience.delete');
    Route::get('/dossier-3', [AuditeurController::class, 'dossier_3'])->name('dossier.3');
    Route::post('/dossier-3/save', [AuditeurController::class, 'save_dossier_3'])
        ->name('dossier.3.save');

    // Routes pour parcours universitaires
    Route::post('/parcours/add', [AuditeurController::class, 'add_parcours'])
        ->name('parcours.add');
    Route::put('/parcours/{id}', [AuditeurController::class, 'update_parcours'])
        ->name('parcours.update');
    Route::delete('/parcours/{id}', [AuditeurController::class, 'delete_parcours'])
        ->name('parcours.delete');

    // Routes pour formations/certificats
    Route::post('/formation/add', [AuditeurController::class, 'add_formation'])
        ->name('formation.add');
    Route::put('/formation/{id}', [AuditeurController::class, 'update_formation'])
        ->name('formation.update');
    Route::delete('/formation/{id}', [AuditeurController::class, 'delete_formation'])
        ->name('formation.delete');

    Route::get('/dossier-4', [AuditeurController::class, 'dossier_4'])->name('dossier.4');
    Route::post('/dossier/soumettre', [AuditeurController::class, 'soumettre_dossier'])
        ->name('dossier.soumettre');

    // Pages
    Route::get('/messagerie', [AuditeurController::class, 'messagerie'])->name('messagerie');
    Route::get('/profil', [AuditeurController::class, 'profil'])->name('profil');
    Route::get('/memoire', [AuditeurController::class, 'memoire'])->name('memoire');


   Route::post('/profil/update', [AuditeurController::class, 'updateProfil'])
    ->name('profil.update');



    ######
    // Page d'engagement
    Route::get('/engagement', [AuditeurController::class, 'engagement'])
        ->name('engagement');

    // Validation de la demande de facilité de paiement
    Route::post('/engagement/valider', [AuditeurController::class, 'validerEngagement'])
        ->name('engagement.valider');

    // Route pour le profil (si elle n'existe pas déjà)
    Route::get('/profil', [AuditeurController::class, 'profil'])
        ->name('profil');

    // Route pour modifier les accès (si elle n'existe pas déjà)
    Route::get('/modifier-acces', [AuditeurController::class, 'modifierAcces'])
        ->name('modifier.acces');

    #######
    Route::get('/situation', [AuditeurController::class, 'situation'])->name('situation');
    Route::get('/echeancier', [AuditeurController::class, 'echeancier'])->name('echeancier');
    Route::get('/versement', [AuditeurController::class, 'versement'])->name('versement');
    Route::post('/versement/mobile-money', [AuditeurController::class, 'paiementMobileMoney'])->name('versement.mobile.money');
    Route::post('/versement/virement', [AuditeurController::class, 'paiementVirement'])->name('versement.virement');
    Route::get('/info-centre', [AuditeurController::class, 'info_centre'])->name('info.centre');
    Route::get('/e-projet', [AuditeurController::class, 'e_projet'])->name('e.projet');

    // Tests
    Route::get('/test', [AuditeurController::class, 'test'])->name('test');
    Route::get('/test/{id}/passer', [AuditeurController::class, 'passerTest'])->name('test.passer');
    Route::post('/test/{id}/start', [AuditeurController::class, 'startTest'])->name('test.start');
    Route::post('/passage/{id}/submit', [AuditeurController::class, 'submitTest'])->name('passage.submit');
    Route::get('/test-2', [AuditeurController::class, 'test_2'])->name('test.2');
    Route::get('/test-info', [AuditeurController::class, 'test_info'])->name('test.info');
    Route::get('/fichiers/{chemin}', [AuditeurController::class, 'telechargerFichier'])
            ->name('auditeur.fichier')
            ->where('chemin', '.*');
        // Déconnexion
    Route::post('/logout', [AuditeurAuthController::class, 'logout'])->name('logout');
});
