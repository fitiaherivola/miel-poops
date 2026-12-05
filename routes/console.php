<?php

use App\Models\Produit;
use App\Services\AlerteService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Alertes quotidiennes : stocks sous le seuil et campagnes en cours arrivant à échéance (7 jours).
Artisan::command('alertes:generer', function (AlerteService $alertes) {
    $total = 0;

    Produit::where('actif', true)->whereColumn('quantite_disponible', '<', 'seuil_minimum')
        ->each(function (Produit $produit) use ($alertes, &$total) {
            $total += $alertes->stockCritique($produit);
        });

    $total += $alertes->echeances();

    $this->info("{$total} alerte(s) créée(s).");
})->purpose('Génère les alertes de stock et d\'échéance de campagne')->dailyAt('06:00');
