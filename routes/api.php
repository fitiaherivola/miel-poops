<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DonneesController;
use Illuminate\Support\Facades\Route;

// API REST (jetons Sanctum). Mêmes rôles, policies et isolation que l'interface web.
Route::post('login', [AuthController::class, 'login'])->middleware('throttle:5,1');

Route::middleware(['auth:sanctum', 'actif', 'throttle:60,1'])->group(function () {
    Route::get('me', [AuthController::class, 'me']);
    Route::post('logout', [AuthController::class, 'logout']);

    Route::middleware('role:responsable,agent')->group(function () {
        Route::get('ruchers', [DonneesController::class, 'ruchers']);
        Route::get('ruches', [DonneesController::class, 'ruches']);
        Route::get('ruches/{ruche}', [DonneesController::class, 'ruche']);
        Route::get('campagnes', [DonneesController::class, 'campagnes']);
        Route::get('produits', [DonneesController::class, 'produits']);
        Route::get('activites', [DonneesController::class, 'activites']);
        Route::post('activites', [DonneesController::class, 'enregistrerActivite']);
    });
});
