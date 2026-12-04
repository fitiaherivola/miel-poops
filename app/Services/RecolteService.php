<?php

namespace App\Services;

use App\Enums\CategorieProduit;
use App\Enums\OrigineMouvement;
use App\Enums\StatutCampagne;
use App\Exceptions\RegleMetierException;
use App\Models\Campagne;
use App\Models\Produit;
use App\Models\Recolte;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Une récolte appartient à une campagne en cours et alimente le stock d'un produit fini,
 * dans une seule transaction.
 */
class RecolteService
{
    public function __construct(private readonly StockService $stock) {}

    public function enregistrer(User $user, array $donnees): Recolte
    {
        return DB::transaction(function () use ($user, $donnees) {
            $campagne = Campagne::lockForUpdate()->findOrFail($donnees['campagne_id']);
            $produit = Produit::findOrFail($donnees['produit_id']);
            $date = Carbon::parse($donnees['date_recolte'])->startOfDay();

            if ((int) $campagne->exploitation_id !== (int) $user->exploitation_id
                || (int) $produit->exploitation_id !== (int) $user->exploitation_id) {
                throw new RegleMetierException('Campagne ou produit étranger à votre exploitation.');
            }

            if ($campagne->statut !== StatutCampagne::EnCours) {
                throw new RegleMetierException('La campagne doit être « en cours » pour enregistrer une récolte.');
            }

            if ($produit->categorie !== CategorieProduit::ProduitFini) {
                throw new RegleMetierException('Une récolte alimente uniquement un produit fini.');
            }

            if ($date->lt($campagne->date_debut) || $date->isFuture()) {
                throw new RegleMetierException('La date de récolte doit être comprise entre le début de la campagne et aujourd\'hui.');
            }

            $recolte = new Recolte([
                'date_recolte' => $date->toDateString(),
                'quantite' => $donnees['quantite'],
                'observations' => $donnees['observations'] ?? null,
            ]);
            $recolte->exploitation_id = $user->exploitation_id;
            $recolte->campagne_id = $campagne->id;
            $recolte->produit_id = $produit->id;
            $recolte->user_id = $user->id;
            $recolte->save();

            $this->stock->entrer($produit, $donnees['quantite'], OrigineMouvement::Recolte, $user, [
                'recolte_id' => $recolte->id,
                'campagne_id' => $campagne->id,
            ]);

            return $recolte;
        });
    }
}
