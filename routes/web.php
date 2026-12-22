<?php

use App\Http\Controllers\AdminActiviteController;
use App\Http\Controllers\AdminMessagerieController;
use App\Http\Controllers\AnneeScolaireController;
use App\Http\Controllers\AnnonceController;
use App\Http\Controllers\BibliothequeController;
use App\Http\Controllers\BulletinController;
use App\Http\Controllers\CahierTexteController;
use App\Http\Controllers\CategorieLivreController;
use App\Http\Controllers\ClasseController;
use App\Http\Controllers\CoefficientController;
use App\Http\Controllers\ConfigController;
use App\Http\Controllers\CreneauEmploiTempsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EcoleSettingController;
use App\Http\Controllers\EleveController;
use App\Http\Controllers\EmploiTempsController;
use App\Http\Controllers\EnseignantController;
use App\Http\Controllers\EspaceEleveBibliothequeController;
use App\Http\Controllers\EspaceEleveController;
use App\Http\Controllers\EspaceParentActiviteController;
use App\Http\Controllers\EspaceParentAnnonceController;
use App\Http\Controllers\EspaceParentController;
use App\Http\Controllers\EspaceParentMessagerieController;
use App\Http\Controllers\FraisDashboardController;
use App\Http\Controllers\GenerationFraisController;
use App\Http\Controllers\InscriptionController;
use App\Http\Controllers\LivreController;
use App\Http\Controllers\MatiereController;
use App\Http\Controllers\PaiementController;
use App\Http\Controllers\ParentEleveController;
use App\Http\Controllers\PeriodeController;
use App\Http\Controllers\RangMatiereController;
use App\Http\Controllers\RapportFinancierController;
use App\Http\Controllers\RecuController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SalleController;
use App\Http\Controllers\SituationFinanciereController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\SuperAdminEcoleController;
use App\Http\Controllers\TarifFraisController;
use App\Http\Controllers\TypeFraisController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| REDIRECTION
|--------------------------------------------------------------------------
*/
Route::get('/pwa-start', function () {
    return view('pwa-start');
})->name('pwa.start');

Route::post('/pwa-start/logout', function (\Illuminate\Http\Request $request) {
    \Illuminate\Support\Facades\Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
})->name('pwa.start.logout');
Route::get('/', function () {
    return redirect()->route('dashboard');
});

/*
|--------------------------------------------------------------------------
| ROUTES PROTÉGÉES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'ecole', 'non.eleve'])->group(function () {

    Route::prefix('presences')->name('presences.')->controller(\App\Http\Controllers\PresenceController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/preparer', 'preparer')->name('preparer');
        Route::get('/rapports', 'rapports')->name('rapports');
        Route::get('/{seance}/imprimer', 'imprimer')->whereNumber('seance')->name('imprimer');
        Route::get('/{seance}/saisie', 'saisie')->whereNumber('seance')->name('saisie');
        Route::post('/{seance}/saisie', 'enregistrer')->whereNumber('seance')->name('enregistrer');
        Route::patch('/{seance}/annuler', 'annuler')->whereNumber('seance')->name('annuler');
        Route::get('/{seance}', 'show')->whereNumber('seance')->name('show');
    });


/*
|--------------------------------------------------------------------------
| IDENTITÉ DE L'ÉCOLE
|--------------------------------------------------------------------------
*/

    Route::middleware(['admin.only'])->group(function () {

        Route::get('/config/ecole-identite', [EcoleSettingController::class, 'index'])
            ->name('config.ecole-identite');

        Route::post('/config/ecole-identite', [EcoleSettingController::class, 'update'])
            ->name('config.ecole-identite.update');

    });
/*
|--------------------------------------------------------------------------
| SALLE
|--------------------------------------------------------------------------
*/

    Route::resource('salles', SalleController::class)
        ->parameters(['salles' => 'salle']);

/*
|--------------------------------------------------------------------------
| ENSEIGNANTS
|--------------------------------------------------------------------------
*/

    Route::resource('enseignants', EnseignantController::class)
        ->parameters([
            'enseignants' => 'enseignant',
        ]);

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

/*
|--------------------------------------------------------------------------
| UTILISATEURS
|--------------------------------------------------------------------------
*/

    Route::middleware(['admin.only'])->group(function () {

        Route::get('/users/create', [ConfigController::class, 'usersCreate'])
            ->name('config.users.create');

        Route::get('/users', [ConfigController::class, 'usersList'])
            ->name('config.users.list');

        Route::post('/users/store', [ConfigController::class, 'usersStore'])
            ->name('config.users.store');

        Route::get('/users/{user}/edit', [ConfigController::class, 'usersEdit'])
            ->name('config.users.edit');

        Route::put('/users/{user}', [ConfigController::class, 'usersUpdate'])
            ->name('config.users.update');

        Route::delete('/users/{user}', [ConfigController::class, 'usersDelete'])
            ->name('config.users.delete');

        Route::get('/users/{user}/show', [ConfigController::class, 'usersShow'])
            ->name('config.users.show');

    });

    /*
        |--------------------------------------------------------------------------
        | INSCRIPTIONS AUX ACTIVITÉS PARASCOLAIRES
        |--------------------------------------------------------------------------
        */

    Route::get(
        '/admin/activites/inscriptions',
        [AdminActiviteController::class, 'inscriptions']
    )->name('admin.activites.inscriptions');

    Route::get(
        '/admin/activites/inscriptions/{inscription}/notification',
        [AdminActiviteController::class, 'voirNotification']
    )->name('admin.activites.inscriptions.notification');

    Route::patch(
        '/admin/activites/inscriptions/{inscription}/statut',
        [AdminActiviteController::class, 'modifierStatut']
    )->name('admin.activites.inscriptions.statut');

/*
    |--------------------------------------------------------------------------
    | CLASSES
    |--------------------------------------------------------------------------
    */

    Route::resource('classes', ClasseController::class)
        ->parameters([
            'classes' => 'classe',
        ]);

/*
    |--------------------------------------------------------------------------
    | MATIÈRES
    |--------------------------------------------------------------------------
    */

    Route::resource('matieres', MatiereController::class);

/*
    |--------------------------------------------------------------------------
    | COEFF
    |--------------------------------------------------------------------------
    */

    Route::prefix('coefficients')

        ->name('coefficients.')

        ->group(function () {

            Route::get(
                '/',
                [CoefficientController::class, 'index']
            )

                ->name('index');

            Route::get(
                '/matiere/{id}',
                [CoefficientController::class, 'edit']
            )

                ->name('edit');

            Route::post(
                '/save/{id}',
                [CoefficientController::class, 'save']
            )

                ->name('save');
        });

/*
    |--------------------------------------------------------------------------
    | ÉLÈVES
    |--------------------------------------------------------------------------
    */

    Route::resource('eleves', EleveController::class)
        ->parameters([
            'eleves' => 'eleve',
        ]);

/*
    |--------------------------------------------------------------------------
    | INSCRIPTIONS
    |--------------------------------------------------------------------------
    */

    Route::resource('inscriptions', InscriptionController::class)
        ->parameters([
            'inscriptions' => 'inscription',
        ]);

/*
    |--------------------------------------------------------------------------
    | MODULE FRAIS ET ÉCOLAGES
    |--------------------------------------------------------------------------
    */

    Route::prefix('frais')
        ->name('frais.')
        ->group(function () {

            // TABLEAU DE BORD FINANCIER
            Route::get('/dashboard', [FraisDashboardController::class, 'index'])
                ->name('dashboard');

            // TYPES DE FRAIS
            Route::resource('types', TypeFraisController::class);

            // TARIFS SCOLAIRES
            Route::resource('tarifs', TarifFraisController::class);

            // SITUATION FINANCIÈRE DES ÉLÈVES
            Route::get('/situations', [SituationFinanciereController::class, 'index'])
                ->name('situations.index');

            Route::get('/situations/{eleve}', [SituationFinanciereController::class, 'show'])
                ->name('situations.show');

            // ENCAISSEMENTS
            Route::get('/paiements', [PaiementController::class, 'index'])
                ->name('paiements.index');

            Route::get('/paiements/create', [PaiementController::class, 'create'])
                ->name('paiements.create');

            Route::post('/paiements', [PaiementController::class, 'store'])
                ->name('paiements.store');

            Route::get('/paiements/{paiement}', [PaiementController::class, 'show'])
                ->name('paiements.show');

            Route::post('/paiements/{paiement}/annuler', [PaiementController::class, 'annuler'])
                ->name('paiements.annuler');

            // REÇUS DE PAIEMENT
            Route::get('/recus', [RecuController::class, 'index'])
                ->name('recus.index');

            Route::get('/recus/{recu}/imprimer', [RecuController::class, 'imprimer'])
                ->name('recus.imprimer');

            // RAPPORTS FINANCIERS
            Route::get('/rapports', [RapportFinancierController::class, 'index'])
                ->name('rapports.index');

            // Génération automatique des frais
            Route::get('/generation', [GenerationFraisController::class, 'index'])
                ->name('generation.index');

            Route::post('/generation', [GenerationFraisController::class, 'generer'])
                ->name('generation.generer');

        });

/*
    |--------------------------------------------------------------------------
    | CAHIER DE TEXTE
    |--------------------------------------------------------------------------
    */

    Route::resource('cahier', CahierTexteController::class);

/*
    |--------------------------------------------------------------------------
    | EMPLOI DU TEMPS
    |--------------------------------------------------------------------------
    */

    Route::resource('emplois-temps', EmploiTempsController::class)
        ->parameters(['emplois-temps' => 'emploiTemps'])
        ->except(['show']);

    Route::get(
        'emplois-temps/{emploiTemps}',
        [EmploiTempsController::class, 'show']
    )->name('emplois-temps.show');

    Route::patch(
        'emplois-temps/{emploiTemps}/publier',
        [EmploiTempsController::class, 'publier']
    )->name('emplois-temps.publier');

    Route::patch(
        'emplois-temps/{emploiTemps}/brouillon',
        [EmploiTempsController::class, 'brouillon']
    )->name('emplois-temps.brouillon');

/*
|--------------------------------------------------------------------------
| Créneaux de l'emploi du temps
|--------------------------------------------------------------------------
*/
    Route::post(
        'emplois-temps/{emploiTemps}/creneaux',
        [CreneauEmploiTempsController::class, 'store']
    )->name('emplois-temps.creneaux.store');

    Route::delete(
        'emplois-temps/{emploiTemps}/creneaux/{creneau}',
        [CreneauEmploiTempsController::class, 'destroy']
    )->name('emplois-temps.creneaux.destroy');

    // LIVRES ET BIBLIOTHÈQUE
    Route::middleware(['auth'])->group(function () {

        Route::resource('livres', LivreController::class);

        Route::get('/biblio', [BibliothequeController::class, 'index'])
            ->name('biblio.index');

        Route::get('/biblio/emprunt', [BibliothequeController::class, 'emprunt'])
            ->name('biblio.emprunt');

        Route::post('/biblio/emprunt', [BibliothequeController::class, 'storeEmprunt'])
            ->name('biblio.emprunt.store');

        Route::post('/biblio/emprunt/{emprunt}/retour', [BibliothequeController::class, 'retour'])
            ->name('biblio.emprunt.retour');
    });

    // CATÉGORIES : ADMINISTRATEUR UNIQUEMENT
    Route::middleware(['admin.only'])->group(function () {

        Route::resource('categories-livres', CategorieLivreController::class)
            ->parameters(['categories-livres' => 'categories_livre'])
            ->except(['show']);
    });

    /*
    |--------------------------------------------------------------------------
    | MODULE PARENTS
    |--------------------------------------------------------------------------
    */

    Route::resource('parents', ParentEleveController::class)
        ->middleware('auth');

    /*
    |--------------------------------------------------------------------------
    | PERIODE
    |--------------------------------------------------------------------------
    */
    Route::resource('periodes', PeriodeController::class);

/*
    |--------------------------------------------------------------------------
    | BULLETIN
    |--------------------------------------------------------------------------
    */

    Route::prefix('bulletin')

        ->name('bulletin.')

        ->group(function () {

            Route::get(

                '/saisie',

                [
                    BulletinController::class,

                    'saisie',
                ]

            )

                ->name(
                    'saisie'
                );

            Route::get(

                '/eleve/{id}',

                [
                    BulletinController::class,

                    'getEleve',
                ]

            )

                ->name(
                    'eleve'
                );

            Route::post(

                '/store',

                [
                    BulletinController::class,

                    'store',
                ]

            )

                ->name(
                    'store'
                );

            Route::get(

                '/generer',

                [

                    BulletinController::class,

                    'generer',

                ]

            )

                ->name(
                    'generer'
                );

            Route::post(

                '/verifier',

                [

                    BulletinController::class,

                    'verifierPeriodes',

                ]

            )

                ->name(
                    'verifier'
                );

            Route::post(

                '/afficher',

                [

                    BulletinController::class,

                    'afficherBulletin',

                ]

            )

                ->name(
                    'afficher'
                );

            Route::get(
                '/affichage',
                [BulletinController::class, 'afficherBulletinGet']
            )->name('affichageGet');

            Route::post(

                '/save-image',

                [

                    BulletinController::class,

                    'saveImage',

                ]

            )

                ->name(

                    'saveImage'

                );

            Route::get(

                '/voir/{id}',

                [

                    BulletinController::class,

                    'voirImage',

                ]

            )

                ->name(

                    'voirImage'
                );

            Route::get(
                '/download/{id}',
                [BulletinController::class, 'downloadImage']
            )->name('downloadImage');

            Route::get(
                '/print/{id}',
                [BulletinController::class, 'printImage']
            )->name('printImage');

            Route::get(
                '/voir-direct',
                [BulletinController::class, 'voirDirect']
            )->name('voirDirect');

            Route::get(
                '/download-direct',
                [BulletinController::class, 'downloadDirect']
            )->name('downloadDirect');

            Route::get(
                '/print-direct',
                [BulletinController::class, 'printDirect']
            )->name('printDirect');
            Route::get(
                '/download-pdf/{id}',
                [BulletinController::class, 'downloadPdf']
            )->name('downloadPdf');

            Route::get(
                '/download-direct-png',
                [BulletinController::class, 'downloadDirectPng']
            )->name('downloadDirectPng');

            Route::get(
                '/download-direct-pdf',
                [BulletinController::class, 'downloadDirectPdf']
            )->name('downloadDirectPdf');
        });

/*
    |--------------------------------------------------------------------------
    | CONFIGURATION
    |--------------------------------------------------------------------------
    */

    Route::middleware(['auth', 'non.eleve'])
        ->prefix('config')
        ->name('config.')
        ->group(function () {

            /*
        |--------------------------------------------------------------------------
    |       GESTION DES RÔLES
        |--------------------------------------------------------------------------
        */

            Route::middleware(['admin.only'])->group(function () {
                Route::get('/roles', [RoleController::class, 'index'])
                    ->name('roles.index');

                Route::get('/roles/create', [RoleController::class, 'create'])
                    ->name('roles.create');

                Route::post('/roles', [RoleController::class, 'store'])
                    ->name('roles.store');

                Route::delete('/roles/{role}', [RoleController::class, 'destroy'])
                    ->name('roles.destroy');

                Route::get('/roles/{role}/permissions', [RoleController::class, 'editPermissions'])
                    ->name('roles.permissions.edit');

                Route::put('/roles/{role}/permissions', [RoleController::class, 'updatePermissions'])
                    ->name('roles.permissions.update');
            });

            /*
|--------------------------------------------------------------------------
| ANNÉE SCOLAIRE
|--------------------------------------------------------------------------
*/

            Route::resource(
                'annees-scolaires',
                AnneeScolaireController::class
            )->parameters([
                'annees-scolaires' => 'anneeScolaire',
            ]);

            Route::patch(
                'annees-scolaires/{anneeScolaire}/activer',
                [AnneeScolaireController::class, 'activer']
            )->name('annees-scolaires.activer');

            /*
        |--------------------------------------------------------------------------
        | DROITS
        |--------------------------------------------------------------------------
        */

            Route::get('/droit-inscription', [ConfigController::class, 'droitInscription'])
                ->name('droit.inscription');

            Route::get('/droit-reinscription', [ConfigController::class, 'droitReinscription'])
                ->name('droit.reinscription');

            /*
        |--------------------------------------------------------------------------
        | MODE DE PAIEMENT
        |--------------------------------------------------------------------------
        */

            Route::get('/mode-paiement', [ConfigController::class, 'modePaiement'])
                ->name('mode.paiement');

            Route::put('/mode-paiement', [ConfigController::class, 'updateModePaiement'])
                ->name('mode.paiement.update');

            /*
        |--------------------------------------------------------------------------
        | ÉCOLES
        |--------------------------------------------------------------------------
        */

            Route::get('/ecoles', [ConfigController::class, 'ecoles'])
                ->name('ecoles');

            /*
        |--------------------------------------------------------------------------
        | TEST NIVEAU
        |--------------------------------------------------------------------------
        */

            Route::get('/test-niveau', [ConfigController::class, 'testNiveau'])
                ->name('test.niveau');

            /*
        |--------------------------------------------------------------------------
        | FRAIS DIVERS
        |--------------------------------------------------------------------------
        */

            Route::get('/frais-divers', [ConfigController::class, 'fraisDivers'])
                ->name('frais.divers');

            /*
        |--------------------------------------------------------------------------
        | PARASCOLAIRES
        |--------------------------------------------------------------------------
        */

            Route::get('/parascolaires', [ConfigController::class, 'parascolaires'])
                ->name('parascolaires');

            // INSCRIRE UN ÉLÈVE À UNE ACTIVITÉ
            Route::post('/parascolaires/inscrire', [ConfigController::class, 'parascolairesInscrire'])
                ->name('parascolaires.inscrire');

            Route::post('/parascolaires', [ConfigController::class, 'parascolairesStore'])
                ->name('parascolaires.store');

            Route::get('/parascolaires/{activite}/edit', [ConfigController::class, 'parascolairesEdit'])
                ->name('parascolaires.edit');

            Route::put('/parascolaires/{activite}', [ConfigController::class, 'parascolairesUpdate'])
                ->name('parascolaires.update');

            Route::patch('/parascolaires/{activite}/toggle', [ConfigController::class, 'parascolairesToggle'])
                ->name('parascolaires.toggle');

            Route::delete('/parascolaires/{activite}', [ConfigController::class, 'parascolairesDestroy'])
                ->name('parascolaires.destroy');

            /*
        |--------------------------------------------------------------------------
        | CLASSEMENT DES MATIÈRES
        |--------------------------------------------------------------------------
        */

            Route::get('/rang-matiere', [RangMatiereController::class, 'index'])
                ->name('rang_matiere');

            Route::post('/rang-matiere/deplacer', [RangMatiereController::class, 'deplacer'])
                ->name('rang_matiere.deplacer');

            Route::post('/rang-matiere/enregistrer', [RangMatiereController::class, 'enregistrer'])
                ->name('rang_matiere.enregistrer');
        });

    /*
    |--------------------------------------------------------------------------
    | POINTAGE
    |--------------------------------------------------------------------------
    */

    Route::prefix('config')
        ->name('config.')
        ->group(function () {

            Route::get('/pointage', [ConfigController::class, 'pointage'])
                ->name('pointage');

            Route::put('/pointage', [ConfigController::class, 'updatePointage'])
                ->name('pointage.update');

        });

});
/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

require __DIR__ . '/auth.php';

// TABLEAU DE BORD GENERAL
Route::middleware(['auth', 'ecole'])
    ->get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

// ESPACE ELEVE
Route::middleware(['auth', 'ecole', 'eleve'])
    ->prefix('espace-eleve')
    ->name('eleve.')
    ->controller(EspaceEleveController::class)
    ->group(function () {

        Route::get('/dashboard', 'dashboard')->name('dashboard');

        Route::get('/notes', 'notes')->name('notes');

        Route::get('/bulletins', 'bulletins')->name('bulletins.index');

        Route::get('/bulletins/{bulletin}', 'showBulletin')
            ->name('bulletins.show');

        Route::get('/bulletins/{bulletin}/telecharger', 'downloadBulletin')
            ->name('bulletins.download');
    });

// ======================================================
// ESPACE ELEVE - BIBLIOTHEQUE (CONSULTATION)
// ======================================================

Route::middleware(['auth', 'ecole', 'eleve'])
    ->prefix('espace-eleve')
    ->name('eleve.')
    ->controller(EspaceEleveBibliothequeController::class)
    ->group(function () {
        Route::get('/bibliotheque', 'catalogue')
            ->name('bibliotheque');
        Route::get('/bibliotheque/{livre}/lire', 'lire')
            ->whereNumber('livre')
            ->name('bibliotheque.lire');
        Route::get('/bibliotheque/{livre}/lecture', 'lecteur')
            ->whereNumber('livre')
            ->name('bibliotheque.lecture');

        Route::get('/bibliotheque/emprunts', 'emprunts')
            ->name('bibliotheque.emprunts');
    });
// ESPACE PARENT
Route::middleware(['auth', 'ecole', 'parent'])
    ->prefix('espace-parent')
    ->name('parent.')
    ->controller(EspaceParentController::class)
    ->group(function () {

        Route::get('/notes-bulletins', 'notes')
            ->name('notes.index');

        Route::get('/dashboard', 'dashboard')
            ->name('dashboard');

        Route::get('/mes-enfants', 'mesEnfants')
            ->name('enfants');

        Route::get('/emploi-temps', 'emploiTemps')
            ->name('emploi-temps');

        Route::get('/frais', 'frais')
            ->name('frais');

        Route::get('/historique-paiements', 'historiquePaiements')
            ->name('paiements.historique');
    });

// ======================================================
// ESPACE PARENT - ACTIVITÉS PARASCOLAIRES
// ======================================================

Route::middleware(['auth', 'ecole', 'parent'])
    ->prefix('espace-parent/activites')
    ->name('parent.activites.')
    ->controller(EspaceParentActiviteController::class)
    ->group(function () {

        // Afficher les activités disponibles
        Route::get('/', 'index')
            ->name('index');

        // Envoyer une demande d'inscription
        Route::post('/inscrire', 'store')
            ->name('store');

        // Consulter les demandes d'inscription
        Route::get('/demandes', 'mesDemandes')
            ->name('demandes');

        // Annuler une demande d'inscription
        Route::patch('/{inscription}/annuler', 'annuler')
            ->name('annuler');
    });

// CONSULTATION DES ANNONCES : utilisateurs autorisés
Route::middleware(['auth', 'ecole'])
    ->prefix('admin')
    ->group(function () {
        Route::get('/annonces', [AnnonceController::class, 'index'])
            ->name('annonces.index');
    });

// GESTION DES ANNONCES : administrateur uniquement
Route::middleware(['auth', 'ecole', 'admin.only'])
    ->prefix('admin')
    ->group(function () {

        Route::resource('annonces', AnnonceController::class)
            ->except(['index', 'show']);

        Route::post('/annonces/{annonce}/publier',
            [AnnonceController::class, 'publier'])
            ->name('annonces.publier');

        Route::post('/annonces/{annonce}/depublier',
            [AnnonceController::class, 'depublier'])
            ->name('annonces.depublier');
    });
// ======================================================
// ESPACE PARENT - ANNONCES EN LECTURE SEULE
// ======================================================

Route::middleware(['auth', 'ecole', 'parent'])
    ->prefix('espace-parent/annonces')
    ->name('parent.annonces.')
    ->controller(EspaceParentAnnonceController::class)
    ->group(function () {

        Route::get('/', 'index')
            ->name('index');

        Route::get('/{annonce}', 'show')
            ->name('show');
    });

// MESSAGERIE PARENT
Route::middleware(['auth', 'ecole', 'parent'])
    ->prefix('espace-parent/messagerie')
    ->name('parent.messagerie.')
    ->controller(EspaceParentMessagerieController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');

        Route::post('/envoyer', 'envoyer')->name('envoyer');

        Route::put('/messages/{message}/modifier', 'modifier')
            ->name('messages.modifier');

        Route::post('/messages/{message}/masquer', 'masquer')
            ->name('messages.masquer');

        Route::delete('/messages/{message}/supprimer-pour-tous', 'supprimerPourTous')
            ->name('messages.supprimer');
    });

// MESSAGERIE ADMINISTRATEUR
Route::middleware(['auth', 'ecole', 'admin.only'])
    ->prefix('admin/messagerie')
    ->name('admin.messagerie.')
    ->controller(AdminMessagerieController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');

        Route::get('/parent/{parent}', 'ouvrirPourParent')
            ->name('parent');

        Route::get('/{conversation}', 'show')->name('show');

        Route::post('/{conversation}/repondre', 'repondre')
            ->name('repondre');

        Route::put('/{conversation}/messages/{message}/modifier', 'modifier')
            ->name('messages.modifier');

        Route::post('/{conversation}/messages/{message}/masquer', 'masquer')
            ->name('messages.masquer');

        Route::delete('/{conversation}/messages/{message}/supprimer-pour-tous', 'supprimerPourTous')
            ->name('messages.supprimer');
    });

Route::middleware(['auth', 'ecole'])->get(
    '/notifications/son/check',
    [\App\Http\Controllers\NotificationSoundController::class, 'check']
)->name('notifications.sound.check');

// NOTIFICATIONS PUSH (NAVIGATEUR / WINDOWS)
Route::middleware(['auth', 'ecole'])->group(function () {
    Route::post('/push-subscriptions', [
        \App\Http\Controllers\PushSubscriptionController::class,
        'store',
    ])->name('push-subscriptions.store');

    Route::delete('/push-subscriptions', [
        \App\Http\Controllers\PushSubscriptionController::class,
        'destroy',
    ])->name('push-subscriptions.destroy');
});

// ======================================================
// ESPACE SUPER ADMINISTRATEUR SAAS
// ======================================================

Route::middleware(['auth', 'super.admin'])
    ->prefix('super-admin')
    ->name('super-admin.')
    ->group(function () {

        Route::get('/', [SuperAdminController::class, 'index'])
            ->name('dashboard');

        // Administration des comptes de démonstration.
        Route::get('/demo', [\App\Http\Controllers\SuperAdminDemoController::class, 'index'])->name('demo.index');
        Route::patch('/demo/parametres', [\App\Http\Controllers\SuperAdminDemoController::class, 'settings'])->name('demo.settings');
        Route::patch('/demo/notifications', [\App\Http\Controllers\SuperAdminDemoController::class, 'read'])->name('demo.read');
        Route::patch('/demo/{id}', [\App\Http\Controllers\SuperAdminDemoController::class, 'update'])
            ->whereNumber('id')->name('demo.update');

        Route::get('/corbeille', [\App\Http\Controllers\SuperAdminCorbeilleController::class, 'index'])
            ->name('corbeille.index');

        Route::get('/abonnements', [\App\Http\Controllers\SuperAdminAbonnementController::class, 'index'])
            ->name('abonnements.index');

        Route::post('/abonnements/{id}/renouveler', [\App\Http\Controllers\SuperAdminAbonnementController::class, 'renouveler'])
            ->whereNumber('id')
            ->name('abonnements.renouveler');

        Route::get('/abonnements/{id}/historique', [\App\Http\Controllers\SuperAdminAbonnementController::class, 'historique'])
            ->whereNumber('id')
            ->name('abonnements.historique');


        Route::patch('/corbeille/comptes/{id}/restore', [\App\Http\Controllers\SuperAdminCorbeilleController::class, 'restaurerCompte'])
            ->whereNumber('id')
            ->name('corbeille.comptes.restore');

        Route::delete('/corbeille/comptes/{id}/force-delete', [\App\Http\Controllers\SuperAdminCorbeilleController::class, 'supprimerCompte'])
            ->whereNumber('id')
            ->name('corbeille.comptes.force-delete');

        Route::patch('/corbeille/ecoles/{id}/restore', [\App\Http\Controllers\SuperAdminCorbeilleController::class, 'restaurerEcole'])
            ->whereNumber('id')
            ->name('corbeille.ecoles.restore');

        Route::delete('/corbeille/ecoles/{id}/force-delete', [\App\Http\Controllers\SuperAdminCorbeilleController::class, 'supprimerEcole'])
            ->whereNumber('id')
            ->name('corbeille.ecoles.force-delete');


Route::get('/ecoles', [SuperAdminEcoleController::class, 'index'])
            ->name('ecoles.index');

        Route::get('/ecoles/create', [SuperAdminEcoleController::class, 'create'])
            ->name('ecoles.create');

        Route::post('/ecoles', [SuperAdminEcoleController::class, 'store'])
            ->name('ecoles.store');

        Route::get('/ecoles/{ecole}/edit', [SuperAdminEcoleController::class, 'edit'])
            ->name('ecoles.edit');

        Route::put('/ecoles/{ecole}', [SuperAdminEcoleController::class, 'update'])
            ->name('ecoles.update');

        Route::delete('/ecoles/{ecole}', [SuperAdminEcoleController::class, 'destroy'])
            ->name('ecoles.destroy');

        Route::delete('/ecoles/{ecole}/administrateur/{user}', [SuperAdminEcoleController::class, 'destroyAdministrateur'])
            ->name('ecoles.administrateur.destroy');
    });

Route::view('/abonnement-expire', 'auth.abonnement-expire')
    ->name('abonnement.expire');
