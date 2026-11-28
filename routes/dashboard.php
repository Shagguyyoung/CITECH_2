<?php

use App\Http\Controllers\dashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\UserAuthController;

/*
|--------------------------------------------------------------------------
| Dashboard Routes
|--------------------------------------------------------------------------
| Toutes les routes liées au dashboard sont regroupées sous le préfixe /Dashboard
| et utilisent le dashboardController.
*/

Route::prefix('admin')->group(function () {

    // Connexion et accueil

    Route::get('/', [UserAuthController::class, 'showLogin'])->name('login');
    Route::post('/', [UserAuthController::class, 'login']);

    Route::middleware(['auth'])->group(function () {
        Route::get('/accueil', [dashboardController::class, 'Accueil'])->name('Accueil');
        Route::post('/logout', [UserAuthController::class, 'logout'])->name('logout');

        /*
        |--------------------------------------------------------------------------
        | Admission
        |--------------------------------------------------------------------------
        */
        Route::get('/Admission', [dashboardController::class, 'Admission'])->name('Admission');
        Route::post('/Admission/update-decision', [dashboardController::class, 'updateDecision'])->name('admission.updateDecision');
        Route::post('/Admission/update-centre', [dashboardController::class, 'updateCentre'])->name('admission.updateCentre');

        /*
        |--------------------------------------------------------------------------
        | Mouvement
        |--------------------------------------------------------------------------
        */
        Route::get('/Mouvement', [dashboardController::class, 'Mouvement'])->name('Mouvement');

        /*
        |--------------------------------------------------------------------------
        | Recrutement
        |--------------------------------------------------------------------------
        */
        Route::get('/Recrutement', [dashboardController::class, 'recrutement'])->name('recrutement');
        Route::put('/Recrutement/{ecole}/{auditeur}', [dashboardController::class, 'update'])->name('recrutement.update');
        Route::delete('/Recrutement/{ecole}/{auditeur}', [dashboardController::class, 'destroy'])->name('recrutement.destroy');


        Route::get('/profil', [dashboardController::class, 'profil'])->name('profil');
        Route::post('/profil/password', [dashboardController::class, 'updatePassword'])
            ->name('profil.password.update');
        /*
        |--------------------------------------------------------------------------
        | Test Admission
        |--------------------------------------------------------------------------
        */
        Route::get('/Test_admission', [dashboardController::class, 'Test_admission'])->name('Test_admission');
        Route::post('/envoyer-message-test', [dashboardController::class, 'envoyerMessageTest'])->name('envoyer.message.test');
        Route::post('/Test_admission/{auditeur}/envoyer-message', [dashboardController::class, 'envoyerMessage'])->name('recrutement.envoyer_message');
        Route::post('/test/invitation/envoyer', [dashboardController::class, 'envoyerInvitationTest'])->name('test.invitation.envoyer');

        /*
           |--------------------------------------------------------------------------
           | Test
           |--------------------------------------------------------------------------
           */
        Route::get('/add_test', [dashboardController::class, 'add_test'])->name('add_test');

        Route::post('/test_store', [dashboardController::class, 'storeTEST'])->name('test.store');
        Route::get('/see_test', [dashboardController::class, 'see_test'])->name('see_test');

        Route::post('/passages/{passage}/update-score', [DashboardController::class, 'updateScore'])
            ->name('passages.update-score');

        Route::post('/update-decision/{testPassageId}', [DashboardController::class, 'updateDecCo'])
            ->name('passages.update-decision');

        // Route pour mise à jour de la décision
        Route::post('/update-decision/{id}', [DashboardController::class, 'updateDec'])
            ->name('update-decision');

        Route::get('/test/{id}/preview', [dashboardController::class, 'previewTest'])->name('test.preview');

        // Simulation d'un test par l'admin (rien n'est enregistré en base)
        Route::get('/test/{id}/simuler', [dashboardController::class, 'simulerTest'])->name('test.simuler');
        Route::post('/test/{id}/simuler', [dashboardController::class, 'resultatSimulationTest'])->name('test.simuler.resultat');
        Route::delete('/test_delete/{id}', [dashboardController::class, 'destroyTEST'])->name('test.destroy');


        // Route pour editer le test  
        Route::put('/test/{test}/update', [dashboardController::class, 'updateTest'])->name('test.update');

        // API pour passage de test (si auditeur passe le test en ligne)
        Route::post('/test/{id}/start', [dashboardController::class, 'startTest'])->name('test.start');
        Route::post('/passage/{id}/submit', [dashboardController::class, 'submitTest'])->name('test.submit');

        // Routes pour les catégories templates
        Route::get('/categories/templates', [dashboardController::class, 'getCategoriesTemplates'])->name('categories.templates');
        Route::post('/categories/templates/store', [dashboardController::class, 'storeCategorieTemplate'])->name('categories.templates.store');
        /*
        |--------------------------------------------------------------------------
        | Versement (Échéanciers)
        |--------------------------------------------------------------------------
        */
        Route::get('/Versement', [dashboardController::class, 'Versement'])->name('Versement');
        Route::post('/Versement', [dashboardController::class, 'storeversement'])->name('echeances.store');

        Route::post('/echeances/remplacer', [dashboardController::class, 'remplacerEcheances'])->name('echeances.remplacer');



        Route::post('/test/invitation/reset/{auditeurId}', [dashboardController::class, 'resetPassage'])->name('test.invitation.reset');

        // Routes pour la gestion de l'engagement (validation/refus/réinitialisation)
        Route::post('/engagement/valider', [dashboardController::class, 'validerEngagement'])->name('engagement.valider');
        Route::post('/engagement/refuser', [dashboardController::class, 'refuserEngagement'])->name('engagement.refuser');
        Route::post('/engagement/reinitialiser', [dashboardController::class, 'reinitialiserEngagement'])->name('engagement.reinitialiser');


        Route::put(
            '/echeancier/{id}/scolarite',
            [dashboardController::class, 'updateScolarite']
        )->name('echeancier.updateScolarite');


        // Routes pour la validation/refus d'engagement
        Route::post('/engagement/valider', [dashboardController::class, 'validerEngagement'])->name('engagement.valider');
        Route::post('/engagement/refuser', [dashboardController::class, 'refuserEngagement'])->name('engagement.refuser');
        Route::post('/Versement/update-Etat', [dashboardController::class, 'updateEtat'])->name('echeancier.updateEtat');

        /*
        |--------------------------------------------------------------------------
        | Gestion des Paiements Auditeurs
        |--------------------------------------------------------------------------
        | La gestion des versements est intégrée dans /Dashboard/Versement?ecole=id
        */
        Route::post('/versement/{id}/valider', [dashboardController::class, 'validerVersement'])->name('versement.valider');
        Route::post('/versement/{id}/refuser', [dashboardController::class, 'refuserVersement'])->name('versement.refuser');
        Route::put('/echeancier/{id}/eligible', [dashboardController::class, 'updateEligible'])
            ->name('echeancier.updateEligible');

        /*
        |--------------------------------------------------------------------------
        | Utilisateur
        |--------------------------------------------------------------------------
        */
        // Route pour afficher la liste des utilisateurs
        Route::get('/Utilisateur', [dashboardController::class, 'Utilisateur'])->name('Utilisateur');

        // Route pour créer un utilisateur
        Route::post('/Utilisateur', [dashboardController::class, 'storeuser'])->name('users.store');

        // Route pour récupérer les données d'un utilisateur (pour modification)
        Route::get('/Utilisateur/{id}/edit', [dashboardController::class, 'edituser'])->name('users.edit');

        // Route pour mettre à jour un utilisateur
        Route::put('/Utilisateur/{id}', [dashboardController::class, 'updateuser'])->name('users.update');

        // Route pour supprimer un utilisateur
        Route::delete('/Utilisateur/{id}', [dashboardController::class, 'destroyuser'])->name('users.destroy');

        /*
        |--------------------------------------------------------------------------
        | Gestion des Auditeurs
        |--------------------------------------------------------------------------
        */
        // Route pour afficher le formulaire d'ajout d'auditeur et la liste
        Route::get('/auditeur/add', [dashboardController::class, 'addAuditeur'])->name('auditeur.add');

        // Route pour créer un auditeur
        Route::post('/auditeur/store', [dashboardController::class, 'storeAuditeur'])->name('auditeur.store');

        // Route pour supprimer un auditeur
        Route::delete('/auditeur/{id}', [dashboardController::class, 'destroyAuditeur'])->name('auditeur.destroy');

        /*
        |--------------------------------------------------------------------------
        | Abandon
        |--------------------------------------------------------------------------
        */
        Route::get('/Abandon', [dashboardController::class, 'Abandon'])->name('Abandon');
        Route::post('/Abandon/Abandonner/{id}', [dashboardController::class, 'abandonAuditeur'])->name('auditeur.abandon');

        /*
        |--------------------------------------------------------------------------
        | Réinscription
        |--------------------------------------------------------------------------
        */


        Route::get('/roles', [dashboardController::class, 'indexrole'])->name('roles.index');
        Route::post('/roles', [dashboardController::class, 'storerole'])->name('roles.store');
        Route::get('/roles/{id}/edit', [dashboardController::class, 'editrole'])->name('roles.edit');
        Route::get('/roles/{id}', [dashboardController::class, 'showrole'])->name('roles.show');
        Route::put('/roles/{id}', [dashboardController::class, 'updaterole'])->name('roles.update');
        Route::delete('/roles/{id}', [dashboardController::class, 'destroyrole'])->name('roles.destroy');

        Route::get('/Reinscription', [dashboardController::class, 'Reinscrit'])->name('Reinscrit');

        // Route pour traiter la réinscription d'un auditeur
        Route::post('/Reinscription/Reinscrire/{id}', [dashboardController::class, 'ReinscritAuditeur'])->name('auditeur.Reinscrit');

        /*
        |--------------------------------------------------------------------------
        | Report
        |--------------------------------------------------------------------------
        */
        Route::get('/Report', [dashboardController::class, 'Report'])->name('Report');

        // Route pour traiter le report d'un auditeur
        Route::post('/Report/Reporter/{id}', [dashboardController::class, 'reportAuditeur'])->name('auditeur.Report');

        /*
         |--------------------------------------------------------------------------
         | specialite 
         |--------------------------------------------------------------------------
         */
        Route::get('/specialite', [dashboardController::class, 'specialite'])->name('specialite');

        // Route pour traiter le specialite d'un auditeur
        Route::post('/specialite/Reporter/{id}', [dashboardController::class, 'specialiteAuditeur'])->name('auditeur.specialite');

        /*
        |--------------------------------------------------------------------------
        | Prospere
        |--------------------------------------------------------------------------
        */
        Route::get('/Prospere', [dashboardController::class, 'prospere'])->name('prospere');
        Route::post('/Prospere/reinscrire/{id}', [dashboardController::class, 'ProspereAuditeur'])->name('auditeur.Prospere');

        /*
        |--------------------------------------------------------------------------
        | Gestion des fichiers
        |--------------------------------------------------------------------------
        */
        Route::get('/add_file', [dashboardController::class, 'Add_files'])->name('Add_files');
        Route::post('/add_file', [dashboardController::class, 'files_store'])->name('fichiers.store');
        Route::get('/see_file', [dashboardController::class, 'see_file'])->name('see_file');

        /*
          |--------------------------------------------------------------------------
          | Gestion des Memoire
          |--------------------------------------------------------------------------
          */
        Route::get('/memoire', [dashboardController::class, 'memoire'])->name('memoire');

        // ── CRUD JSON ────────────────────────────────────────────────
        Route::post('/memoire', [dashboardController::class, 'memoireStore'])->name('memoire.store');
        Route::put('/memoire/{id}', [dashboardController::class, 'memoireUpdate'])->name('memoire.update');
        Route::delete('/memoire/{id}', [dashboardController::class, 'memoireDestroy'])->name('memoire.destroy');

        // ── API cascadés (selects dynamiques) ────────────────────────
        Route::get('/api/ecoles/{ecoleId}/filieres', [dashboardController::class, 'ecolesFilieres']);
        Route::get('/api/filieres/{filiereId}/auditeurs', [dashboardController::class, 'filieresAuditeurs']);


        /*
        |--------------------------------------------------------------------------
        | Gestion des E-projet
        |--------------------------------------------------------------------------
        */
        // E-projets
        Route::get('/eprojet', [dashboardController::class, 'eprojet'])->name('eprojet');
        Route::post('/eprojet', [dashboardController::class, 'eprojetStore'])->name('eprojet.store');
        Route::post('/eprojet/{id}', [dashboardController::class, 'eprojetUpdate'])->name('eprojet.update');
        Route::delete('/eprojet/{id}', [dashboardController::class, 'eprojetDestroy'])->name('eprojet.destroy');
        Route::get('/eprojet/document/{id}', [dashboardController::class, 'getEprojetDocument'])->name('eprojet.document');


        /*
        |--------------------------------------------------------------------------
        | Gestion des promotions
        |--------------------------------------------------------------------------
        */
        Route::get('/add_promo', [dashboardController::class, 'add_promo'])->name('add_promo');
        Route::post('/add_promo', [dashboardController::class, 'storepromo'])->name('dashboard.promotions.store');
        Route::post('/add_promo/toggle/{id}', [dashboardController::class, 'togglePromotion'])
            ->name('dashboard.promotions.toggle');
        Route::post('/classes/{id}/toggle', [dashboardController::class, 'toggleClasse'])->name('classes.toggle');
        /*
        |--------------------------------------------------------------------------
        | Gestion des écoles
        |--------------------------------------------------------------------------x
        */
        Route::get('/add_school', [dashboardController::class, 'add_school'])->name('dashboard.add_school');
        Route::post('/add_school', [dashboardController::class, 'storeschool'])->name('dashboard.ecoles.store');
        Route::put('/add_school/{id}', [dashboardController::class, 'updateSchool'])->name('dashboard.ecoles.update');
        Route::delete('/add_school/{ecole}', [dashboardController::class, 'destroyschool'])->name('dashboard.ecoles.destroy');


        /*
        |--------------------------------------------------------------------------
        | Portail interne / public / extranet
        |--------------------------------------------------------------------------
        */
        // Redirection vers portail interne
        Route::get('redirect_interne', [dashboardController::class, 'redirect_interne'])->name('redirect_interne');

        // Portail interne
        Route::get('/portail_interne/{filiere}', [dashboardController::class, 'portail_interne'])->name('portail_interne');
        Route::post('/portail_interne/store', [dashboardController::class, 'store_interne'])->name('portail.store');
        Route::put('/portail_interne/update/{id}', [dashboardController::class, 'update_interne'])->name('portail.update');
        Route::get('/details_portail_interne/{classe}', [dashboardController::class, 'details_portail_interne'])
            ->name('details_portail_interne');
        // Store info pédagogique
        Route::post('/info_pedagogique/store', [dashboardController::class, 'storeInfoPedagogique'])
            ->name('info_pedagogique.store');

        // Update info pédagogique
        Route::put('/info_pedagogique/update/{infoPedagogique}', [dashboardController::class, 'updateInfoPedagogique'])
            ->name('info_pedagogique.update');

        Route::post('/passages/{id}/valider', [dashboardController::class, 'validerPassage'])->name('passages.valider');


        // Portail public
        Route::get('/redirect_public', [dashboardController::class, 'redirect_public'])->name('redirect_public');
        Route::get('/portail_public', [dashboardController::class, 'portail_public'])->name('portail_public');
        Route::post('/portail_public', [dashboardController::class, 'store_public'])->name('portail_public.store');
        Route::post('/ckeditor/upload', [dashboardController::class, 'ckeditor_upload']);
        Route::delete('/images/{id}', [dashboardController::class, 'deleteImage'])->name('images.delete');

        Route::post('/echeancier/toggle-engagement', [dashboardController::class, 'toggleEngagement'])
            ->name('echeancier.toggleEngagement');


        Route::put('/personnalite/update/{id}', [dashboardController::class, 'updatePersonnalite'])
            ->name('personnalite.update');

        ###########
        Route::get('/evenements', [dashboardController::class, 'Evenement'])
            ->name('evenements.index');

        Route::post('/evenements', [dashboardController::class, 'storeEvenement'])
            ->name('evenements.store');

        Route::put('/evenements/{evenement}', [dashboardController::class, 'updateEvenement'])
            ->name('evenements.update');

        Route::delete('/evenements/{evenement}', [dashboardController::class, 'destroyEvenement'])
            ->name('evenements.destroy');


        Route::get('/journal', [dashboardController::class, 'journal'])->name('journal');
        Route::post('/force-logout/{userId}', [dashboardController::class, 'forceLogout'])->name('force.logout');
        Route::get('/check-session', function (Request $request) {
            return response()->json([
                'authenticated' => auth()->check(),
                'timestamp' => now()->toDateTimeString()
            ]);
        })->name('session.check');

        // Prolonger la session (quand l'utilisateur dit "oui je suis là")
        Route::post('/keep-session', function (Request $request) {
            // Rafraîchir la session
            $request->session()->put('last_activity', now());

            return response()->json([
                'success' => true,
                'message' => 'Session prolongée'
            ]);
        })->middleware('auth')->name('session.keep');

        // Rafraîchir le token CSRF
        Route::get('/refresh-csrf', function () {
            return response()->json([
                'csrf_token' => csrf_token()
            ]);
        })->name('csrf.refresh');

        // Déconnexion silencieuse
        Route::post('/logout-silent', function (Request $request) {
            // Supprimer la session courante de la table sessions
            DB::table('sessions')->where('id', $request->session()->getId())->delete();

            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            $request->session()->flush();

            return response()->json([
                'success' => true,
                'message' => 'Déconnecté avec succès'
            ]);
        })->name('logout.silent');

        // web.php - Ajoutez ces routes

        Route::get('/Participants/{id}', [dashboardController::class, 'participants'])
            ->name('Participants');

        Route::put('/participant/{id}', [dashboardController::class, 'updateParticipant'])
            ->name('participant.update');

        Route::delete('/participant/{id}', [dashboardController::class, 'destroyParticipant'])
            ->name('participant.destroy');
        ######################
// ========================================================================
// VOS ROUTES COMPLÈTES DEVIENNENT :
// ========================================================================

        Route::get('/personnalite', [dashboardController::class, 'Personnalite'])
            ->name('personnalite.index');

        Route::post('/personnalite/store', [dashboardController::class, 'storePersonnalite'])
            ->name('personnalite.store');

        Route::delete('/personnalite/delete/{id}', [dashboardController::class, 'deletePersonnalite'])
            ->name('personnalite.delete');



        ##############

        // More specific routes first
        Route::post('/echeancier/{id}/echeances', [dashboardController::class, 'saveEcheances'])->name('echeancier.saveEcheances');
        Route::get('/echeancier/{id}/echeances', [dashboardController::class, 'getEcheances'])->name('echeancier.getEcheances');
        Route::get('/auditeur/{auditeurId}/versements', [dashboardController::class, 'getAuditeurVersements'])
            ->name('auditeur.versements')
        ;
        ################



        Route::get('/importation', [dashboardController::class, 'index'])->name('importation.index');

        // Traitement de l'importation
        Route::post('/importation/import', [dashboardController::class, 'import'])->name('importation.import');

        // Routes API pour charger les données dynamiquement
        Route::prefix('api')->group(function () {
            Route::get('/ecoles/{ecole}/filieres', [dashboardController::class, 'getFilieres']);
            Route::get('/filieres/{filiere}/classes', [dashboardController::class, 'getClasses']);
        });

    });


});
/*
|--------------------------------------------------------------------------
| Pages d’erreur
|--------------------------------------------------------------------------
*/
Route::get('/404', [dashboardController::class, 'Error404'])->name('404');
Route::get('/403', [dashboardController::class, 'Error403'])->name('403');
Route::get('/504', [dashboardController::class, 'Error504'])->name('504');

/*
|--------------------------------------------------------------------------
| Routes de test
|--------------------------------------------------------------------------
*/
Route::get('/test1', [dashboardController::class, 'test1'])->name('test1'); // Affiche le formulaire
Route::post('/test1', [dashboardController::class, 'storeTest1'])->name('test1.ajout'); // Traite le formulaire
Route::get('/Inscription_evenement1/{id}', [dashboardController::class, 'Inscription_evenement1'])
    ->name('inscription_evenement1');

Route::get('/Inscription_evenement2/{id}', [dashboardController::class, 'Inscription_evenement2'])
    ->name('inscription_evenement2');

Route::get('/Inscription_evenement3/{id}', [dashboardController::class, 'Inscription_evenement3']);

Route::post('/Inscription_evenement/{id}/participant', [dashboardController::class, 'storeParticipant'])
    ->name('inscription.store');

// Route::post('/inscription/lien/{id}', [dashboardController::class, 'storeParticipant'])
//     ->name('inscription.lien.store');

/*
|--------------------------------------------------------------------------
| Personnailtés
|--------------------------------------------------------------------------
*/