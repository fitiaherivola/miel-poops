<?php

namespace App\Services;

use App\Enums\StatutCampagne;
use App\Enums\TypeProduction;
use App\Events\CampaignCompleted;
use App\Exceptions\RegleMetierException;
use App\Models\Campagne;
use App\Models\Rucher;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;

/**
 * Cycle de vie d'une campagne : prévue → en cours → terminée (ou annulée).
 */
class CampagneService
{
    public function creer(Rucher $rucher, array $donnees, StatutCampagne $statut = StatutCampagne::Prevue): Campagne
    {
        if (! in_array($statut, [StatutCampagne::Prevue, StatutCampagne::EnCours], true)) {
            throw new RegleMetierException('Une campagne se crée « prévue » ou « en cours ».');
        }

        $debut = Carbon::parse($donnees['date_debut']);
        $finPrevue = Carbon::parse($donnees['date_fin_prevue']);

        if (! $finPrevue->greaterThan($debut)) {
            throw new RegleMetierException('La date de fin prévue doit être postérieure à la date de début.');
        }

        return DB::transaction(function () use ($rucher, $donnees, $statut) {
            $rucher = Rucher::lockForUpdate()->findOrFail($rucher->id);
            $production = TypeProduction::from($donnees['type_production'] instanceof TypeProduction
                ? $donnees['type_production']->value
                : $donnees['type_production']);

            if ($statut === StatutCampagne::EnCours) {
                $this->verifierUniciteEnCours($rucher, $production);
            }

            $campagne = new Campagne($donnees);
            $campagne->exploitation_id = $rucher->exploitation_id;
            $campagne->rucher()->associate($rucher);
            $campagne->statut = $statut;
            $campagne->save();

            return $campagne;
        });
    }

    public function demarrer(Campagne $campagne): Campagne
    {
        return DB::transaction(function () use ($campagne) {
            $rucher = Rucher::lockForUpdate()->findOrFail($campagne->rucher_id);
            $campagne = Campagne::lockForUpdate()->findOrFail($campagne->id);

            if ($campagne->statut !== StatutCampagne::Prevue) {
                throw new RegleMetierException('Seule une campagne « prévue » peut être démarrée.');
            }

            $this->verifierUniciteEnCours($rucher, $campagne->type_production, $campagne->id);

            $campagne->statut = StatutCampagne::EnCours;
            $campagne->save();

            return $campagne;
        });
    }

    public function terminer(Campagne $campagne, ?CarbonInterface $dateFin = null): Campagne
    {
        $terminee = DB::transaction(function () use ($campagne, $dateFin) {
            $campagne = Campagne::lockForUpdate()->findOrFail($campagne->id);

            if ($campagne->statut !== StatutCampagne::EnCours) {
                throw new RegleMetierException('Seule une campagne « en cours » peut être terminée.');
            }

            $fin = $dateFin ?? now();

            if ($fin->toDateString() < $campagne->date_debut->toDateString()) {
                throw new RegleMetierException('La date de fin réelle ne peut pas précéder la date de début.');
            }

            $campagne->statut = StatutCampagne::Terminee;
            $campagne->date_fin_reelle = $fin->toDateString();
            $campagne->save();

            DB::afterCommit(fn () => event(new CampaignCompleted($campagne)));

            return $campagne;
        });

        return $terminee;
    }

    public function annuler(Campagne $campagne): Campagne
    {
        return DB::transaction(function () use ($campagne) {
            $campagne = Campagne::lockForUpdate()->findOrFail($campagne->id);

            if (! in_array($campagne->statut, [StatutCampagne::Prevue, StatutCampagne::EnCours], true)) {
                throw new RegleMetierException('Seule une campagne « prévue » ou « en cours » peut être annulée.');
            }

            $campagne->statut = StatutCampagne::Annulee;
            $campagne->save();

            return $campagne;
        });
    }

    /** Un même rucher ne peut pas avoir deux campagnes en cours pour la même production. */
    private function verifierUniciteEnCours(Rucher $rucher, TypeProduction $production, ?int $ignorerId = null): void
    {
        $existe = Campagne::query()
            ->where('rucher_id', $rucher->id)
            ->where('type_production', $production->value)
            ->where('statut', StatutCampagne::EnCours->value)
            ->when($ignorerId, fn ($q) => $q->where('id', '!=', $ignorerId))
            ->exists();

        if ($existe) {
            throw new RegleMetierException(
                "Le rucher « {$rucher->nom} » a déjà une campagne « {$production->label()} » en cours."
            );
        }
    }
}
