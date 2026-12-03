<?php

namespace App\Services;

use App\Enums\StatutCampagne;
use App\Enums\TypeActivite;
use App\Exceptions\RegleMetierException;
use App\Models\Activite;
use App\Models\Campagne;
use App\Models\Colonie;
use App\Models\Produit;
use App\Models\Ruche;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ActiviteService
{
    public function __construct(
        private readonly StockService $stock,
        private readonly FinanceService $finance,
    ) {}

    /**
     * Enregistre une activité technique en une seule transaction :
     * contrôles de cohérence, activité, dépense associée (si coût) et consommation des intrants.
     * Si une étape échoue (ex. stock insuffisant), tout est annulé.
     *
     * @param  array  $donnees  type, date_activite, description, etat_constate, cout, campagne_id, rucher_id, ruche_id, colonie_id
     * @param  array<int, array{produit_id: int, quantite: string|int|float}>  $intrants
     */
    public function enregistrer(User $user, array $donnees, array $intrants = []): Activite
    {
        $type = $donnees['type'] instanceof TypeActivite ? $donnees['type'] : TypeActivite::from($donnees['type']);

        return DB::transaction(function () use ($user, $donnees, $intrants, $type) {
            $campagne = ! empty($donnees['campagne_id']) ? Campagne::findOrFail($donnees['campagne_id']) : null;
            $ruche = ! empty($donnees['ruche_id']) ? Ruche::findOrFail($donnees['ruche_id']) : null;
            $colonie = ! empty($donnees['colonie_id']) ? Colonie::findOrFail($donnees['colonie_id']) : null;
            $rucherId = $donnees['rucher_id'] ?? null;

            if ($colonie) {
                if ($ruche && (int) $colonie->ruche_id !== (int) $ruche->id) {
                    throw new RegleMetierException('La colonie choisie n\'appartient pas à cette ruche.');
                }
                $ruche ??= Ruche::findOrFail($colonie->ruche_id);
            }

            if ($ruche) {
                if ($rucherId && (int) $rucherId !== (int) $ruche->rucher_id) {
                    throw new RegleMetierException('La ruche choisie n\'appartient pas à ce rucher.');
                }
                $rucherId = $ruche->rucher_id;
            }

            if ($type->estDeProduction() && ! $campagne) {
                throw new RegleMetierException("Une activité « {$type->label()} » doit être rattachée à une campagne.");
            }

            if ($campagne) {
                if ($type->estDeProduction() && $campagne->statut !== StatutCampagne::EnCours) {
                    throw new RegleMetierException('La campagne doit être « en cours » pour cette activité.');
                }

                if ($rucherId && (int) $rucherId !== (int) $campagne->rucher_id) {
                    throw new RegleMetierException('La campagne n\'est pas rattachée au rucher concerné par l\'activité.');
                }

                $rucherId = $campagne->rucher_id;

                if (Carbon::parse($donnees['date_activite'])->lt($campagne->date_debut)) {
                    throw new RegleMetierException('La date de l\'activité ne peut pas précéder le début de la campagne.');
                }
            }

            $activite = new Activite(collect($donnees)->only(['date_activite', 'description', 'etat_constate', 'cout'])->all());
            $activite->type = $type;
            $activite->exploitation_id = $user->exploitation_id;
            $activite->user_id = $user->id;
            $activite->campagne_id = $campagne?->id;
            $activite->rucher_id = $rucherId;
            $activite->ruche_id = $ruche?->id;
            $activite->colonie_id = $colonie?->id;
            $activite->save();

            // Pas de double saisie : le coût de l'activité crée automatiquement la dépense.
            if ($activite->cout !== null && (float) $activite->cout > 0) {
                $this->finance->enregistrerDepense(
                    $user,
                    $activite->cout,
                    $type->categorieDepense(),
                    "{$type->label()} du {$activite->date_activite->format('d/m/Y')}",
                    ['activite_id' => $activite->id, 'campagne_id' => $campagne?->id],
                    $activite->date_activite,
                );
            }

            foreach ($intrants as $intrant) {
                $produit = Produit::findOrFail($intrant['produit_id']);
                $this->stock->consommer($produit, $intrant['quantite'], $activite, $user);
            }

            return $activite;
        });
    }
}
