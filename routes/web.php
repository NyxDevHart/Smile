<?php

use App\Http\Controllers\AtelierController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CollaborateurController;
use App\Http\Controllers\CompteController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EquipeController;
use App\Http\Controllers\FournisseurController;
use App\Http\Controllers\InscriptionController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\IncidentController;
use App\Http\Controllers\LigneProductionController;
use App\Http\Controllers\LotProductionController;
use App\Http\Controllers\MachineController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\OperateurController;
use App\Http\Controllers\PieceController;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\TypeIncidentController;
use Illuminate\Support\Facades\Route;

// Roles : ADMINISTRATEUR, RESPONSABLE_ATELIER, COLLABORATEUR_RESPONSABLE, OPERATEUR
// l'admin passe partout (voir VerifierRole)

// Ecran de demarrage "Smile"
Route::view('/', 'accueil')->name('accueil');

// Connexion / inscription
Route::middleware('guest')->group(function () {
    Route::get('/connexion', [AuthController::class, 'create'])->name('login');
    Route::post('/connexion', [AuthController::class, 'store'])->middleware('throttle:10,1');
    Route::get('/inscription', [InscriptionController::class, 'create'])->name('inscription');
    Route::post('/inscription', [InscriptionController::class, 'store'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/deconnexion', [AuthController::class, 'destroy'])->name('logout');
    Route::get('/tableau-de-bord', DashboardController::class)->name('dashboard');

    Route::get('/profil', [ProfilController::class, 'show'])->name('profil');
    Route::put('/profil/mot-de-passe', [ProfilController::class, 'motDePasse'])->name('profil.mot-de-passe');

    // Responsable des ateliers
    Route::middleware('role:RESPONSABLE_ATELIER')->group(function () {
        Route::resource('ateliers', AtelierController::class);
        Route::resource('lignes', LigneProductionController::class)->parameters(['lignes' => 'ligne']);
        Route::resource('produits', ProduitController::class);
    });

    // Lots + ouvriers (responsable atelier et collaborateur)
    Route::middleware('role:RESPONSABLE_ATELIER,COLLABORATEUR_RESPONSABLE')->group(function () {
        Route::resource('lots', LotProductionController::class)->parameters(['lots' => 'lot']);
        Route::resource('operateurs', OperateurController::class);
        Route::post('operateurs/{operateur}/affecter', [OperateurController::class, 'affecter'])->name('operateurs.affecter');
    });

    // Collaborateur responsable
    Route::middleware('role:COLLABORATEUR_RESPONSABLE')->group(function () {
        Route::resource('equipes', EquipeController::class);
        Route::get('incidents/export', [IncidentController::class, 'export'])->name('incidents.export');
        Route::resource('incidents', IncidentController::class);
        Route::resource('types-incident', TypeIncidentController::class)
            ->only(['index', 'store', 'edit', 'update', 'destroy'])
            ->parameters(['types-incident' => 'type']);
    });

    // Operateur
    Route::middleware('role:OPERATEUR')->group(function () {
        Route::resource('machines', MachineController::class);

        Route::resource('maintenances', MaintenanceController::class);
        Route::post('maintenances/{maintenance}/interventions', [MaintenanceController::class, 'ajouterIntervention'])->name('maintenances.interventions.store');
        Route::delete('interventions/{intervention}', [MaintenanceController::class, 'retirerIntervention'])->name('interventions.destroy');
        Route::post('consommations', [MaintenanceController::class, 'consommer'])->name('consommations.store');
        Route::delete('consommations/{consommation}', [MaintenanceController::class, 'annulerConsommation'])->name('consommations.destroy');

        Route::get('pieces/export', [PieceController::class, 'export'])->name('pieces.export');
        Route::resource('pieces', PieceController::class);
        Route::post('pieces/{piece}/stock', [PieceController::class, 'mettreAJourStock'])->name('pieces.stock');
        Route::post('pieces/{piece}/composants', [PieceController::class, 'ajouterComposant'])->name('pieces.composants.store');
        Route::put('pieces/{piece}/composants/{composant}', [PieceController::class, 'modifierComposant'])->name('pieces.composants.update');
        Route::delete('pieces/{piece}/composants/{composant}', [PieceController::class, 'retirerComposant'])->name('pieces.composants.destroy');
        Route::post('pieces/{piece}/prix', [PieceController::class, 'noterPrix'])->name('pieces.prix');
    });

    // Administrateur
    Route::middleware('role:ADMINISTRATEUR')->group(function () {
        Route::get('fournisseurs/historique', [FournisseurController::class, 'historique'])->name('fournisseurs.historique');
        Route::get('fournisseurs/historique/export', [FournisseurController::class, 'exportHistorique'])->name('fournisseurs.historique.export');
        Route::resource('fournisseurs', FournisseurController::class);
        Route::post('fournisseurs/{fournisseur}/pieces', [FournisseurController::class, 'associerPiece'])->name('fournisseurs.pieces.store');
        Route::delete('fournisseurs/{fournisseur}/pieces/{piece}', [FournisseurController::class, 'dissocierPiece'])->name('fournisseurs.pieces.destroy');
        Route::post('fournisseurs/{fournisseur}/achats', [FournisseurController::class, 'ajouterAchat'])->name('fournisseurs.achats.store');
        Route::delete('achats/{achat}', [FournisseurController::class, 'supprimerAchat'])->name('achats.destroy');

        Route::resource('comptes', CompteController::class)->except(['show']);
        Route::patch('comptes/{compte}/activer', [CompteController::class, 'activer'])->name('comptes.activer');
        Route::resource('collaborateurs', CollaborateurController::class)->only(['index', 'store', 'edit', 'update', 'destroy']);
    });
});
