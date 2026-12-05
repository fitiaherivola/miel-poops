<?php

namespace App\Services;

use App\Enums\CategorieOperation;
use App\Enums\CategorieProduit;
use App\Enums\OrigineMouvement;
use App\Exceptions\RegleMetierException;
use App\Models\Client;
use App\Models\Produit;
use App\Models\User;
use App\Models\Vente;
use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Une vente est une seule transaction : lignes, sorties de stock et recette.
 * Si un produit manque, rien n'est enregistré.
 */
class VenteService
{
    public function __construct(
        private readonly StockService $stock,
        private readonly FinanceService $finance,
    ) {}

    /**
     * @param  array<int, array{produit_id: int, quantite: string|int|float, prix_unitaire: string|int|float}>  $lignes
     */
    public function enregistrer(User $user, array $donnees, array $lignes): Vente
    {
        if ($lignes === []) {
            throw new RegleMetierException('Une vente contient au moins un produit.');
        }

        return DB::transaction(function () use ($user, $donnees, $lignes) {
            $client = Client::findOrFail($donnees['client_id']);
            $date = Carbon::parse($donnees['date_vente'])->startOfDay();
            $categorie = CategorieOperation::from($donnees['categorie']);

            if ((int) $client->exploitation_id !== (int) $user->exploitation_id) {
                throw new RegleMetierException('Client étranger à votre exploitation.');
            }

            if ($date->isFuture()) {
                throw new RegleMetierException('La date de vente ne peut pas être dans le futur.');
            }

            $vente = Vente::create([
                'exploitation_id' => $user->exploitation_id,
                'client_id' => $client->id,
                'user_id' => $user->id,
                'date_vente' => $date->toDateString(),
                'total' => 0,
            ]);
            $total = BigDecimal::zero()->toScale(2);

            foreach ($lignes as $ligne) {
                $produit = Produit::findOrFail($ligne['produit_id']);

                if ((int) $produit->exploitation_id !== (int) $user->exploitation_id
                    || $produit->categorie !== CategorieProduit::ProduitFini) {
                    throw new RegleMetierException('Seuls les produits finis de votre exploitation peuvent être vendus.');
                }

                $montant = BigDecimal::of((string) $ligne['quantite'])
                    ->multipliedBy((string) $ligne['prix_unitaire'])
                    ->toScale(2, RoundingMode::HALF_UP);

                $vente->lignes()->create([
                    'produit_id' => $produit->id,
                    'quantite' => $ligne['quantite'],
                    'prix_unitaire' => $ligne['prix_unitaire'],
                    'montant' => (string) $montant,
                ]);

                $this->stock->sortir($produit, $ligne['quantite'], OrigineMouvement::Vente, $user, ['vente_id' => $vente->id]);
                $total = $total->plus($montant);
            }

            $vente->update(['total' => (string) $total]);
            $this->finance->enregistrerRecette($user, (string) $total, $categorie, "Vente à {$client->nom}", ['vente_id' => $vente->id], $date);

            return $vente;
        });
    }
}
