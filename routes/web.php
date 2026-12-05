<?php

use App\Http\Controllers\ActiviteController;
use App\Http\Controllers\Admin\ExploitationController;
use App\Http\Controllers\Admin\UtilisateurController;
use App\Http\Controllers\CampagneController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ColonieController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EquipeController;
use App\Http\Controllers\MouvementStockController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RapportController;
use App\Http\Controllers\RecolteController;
use App\Http\Controllers\RucheController;
use App\Http\Controllers\RucherController;
use App\Http\Controllers\VenteController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::patch('/notifications', [NotificationController::class, 'toutLire'])->name('notifications.lire');
    Route::get('/notifications/{id}', [NotificationController::class, 'ouvrir'])->name('notifications.ouvrir');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Équipe : le responsable gère les agents de sa propre exploitation.
Route::middleware(['auth', 'verified', 'role:responsable'])->group(function () {
    Route::get('rapports', [RapportController::class, 'index'])->name('rapports.index');
    Route::get('rapports/export', [RapportController::class, 'export'])->name('rapports.export');
    Route::get('equipe', [EquipeController::class, 'index'])->name('equipe.index');
    Route::post('equipe', [EquipeController::class, 'store'])->name('equipe.store');
    Route::patch('equipe/{agent}/etat', [EquipeController::class, 'basculer'])->name('equipe.basculer');
});

// Unités de production : accessibles aux responsables et agents (les droits fins sont dans les Policies).
Route::middleware(['auth', 'verified', 'role:responsable,agent'])->group(function () {
    Route::resource('ruchers', RucherController::class)
        ->parameters(['ruchers' => 'rucher']);

    Route::resource('ruches', RucheController::class)
        ->parameters(['ruches' => 'ruche']);

    Route::resource('produits', ProduitController::class)
        ->parameters(['produits' => 'produit']);
    Route::patch('produits/{produit}/archivage', [ProduitController::class, 'archivage'])
        ->name('produits.archivage');

    Route::get('mouvements', [MouvementStockController::class, 'index'])->name('mouvements.index');
    Route::post('produits/{produit}/entrees', [MouvementStockController::class, 'entree'])->name('produits.entrees.store');
    Route::post('produits/{produit}/sorties', [MouvementStockController::class, 'sortie'])->name('produits.sorties.store');
    Route::post('produits/{produit}/ajustements', [MouvementStockController::class, 'ajustement'])->name('produits.ajustements.store');

    Route::resource('activites', ActiviteController::class)
        ->parameters(['activites' => 'activite'])
        ->only(['index', 'create', 'store', 'show']);

    Route::get('recoltes', [RecolteController::class, 'index'])->name('recoltes.index');
    Route::post('recoltes', [RecolteController::class, 'store'])->name('recoltes.store');

    foreach (['clients' => ClientController::class, 'ventes' => VenteController::class] as $nom => $controleur) {
        Route::get($nom, [$controleur, 'index'])->name("{$nom}.index");
        Route::post($nom, [$controleur, 'store'])->name("{$nom}.store");
    }

    Route::resource('campagnes', CampagneController::class)
        ->parameters(['campagnes' => 'campagne'])
        ->except('destroy');
    foreach (['demarrer', 'terminer', 'annuler'] as $action) {
        Route::patch("campagnes/{campagne}/{$action}", [CampagneController::class, $action])
            ->name("campagnes.{$action}");
    }

    Route::post('ruches/{ruche}/colonies', [ColonieController::class, 'store'])
        ->name('ruches.colonies.store');
    Route::patch('colonies/{colonie}/terminer', [ColonieController::class, 'terminer'])
        ->name('colonies.terminer');
});

Route::middleware(['auth', 'verified', 'role:administrateur'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('exploitations', [ExploitationController::class, 'index'])->name('exploitations.index');
    Route::post('exploitations', [ExploitationController::class, 'store'])->name('exploitations.store');
    Route::patch('exploitations/{exploitation}/etat', [ExploitationController::class, 'basculer'])->name('exploitations.basculer');
    Route::get('utilisateurs', [UtilisateurController::class, 'index'])->name('utilisateurs.index');
    Route::post('utilisateurs', [UtilisateurController::class, 'store'])->name('utilisateurs.store');
    Route::patch('utilisateurs/{utilisateur}/etat', [UtilisateurController::class, 'basculer'])->name('utilisateurs.basculer');
});

require __DIR__.'/auth.php';
