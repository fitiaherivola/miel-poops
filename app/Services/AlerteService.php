<?php

namespace App\Services;

use App\Enums\Role;
use App\Enums\StatutCampagne;
use App\Models\Campagne;
use App\Models\Produit;
use App\Models\User;
use App\Notifications\Alerte;

/** Prévient les responsables actifs de l'exploitation concernée, et eux seuls. */
class AlerteService
{
    public function stockCritique(Produit $produit): int
    {
        return $this->envoyer(
            $produit->exploitation_id,
            "stock-{$produit->id}",
            "Stock critique : {$produit->nom} (".(float) $produit->quantite_disponible." {$produit->unite->label()}, seuil ".(float) $produit->seuil_minimum.").",
            route('produits.show', $produit->id, false),
        );
    }

    public function campagneTerminee(Campagne $campagne): int
    {
        return $this->envoyer(
            $campagne->exploitation_id,
            "campagne-terminee-{$campagne->id}",
            "La campagne « {$campagne->nom} » est terminée.",
            route('campagnes.show', $campagne->id, false),
        );
    }

    public function campagneBientotEchue(Campagne $campagne): int
    {
        $date = $campagne->date_fin_prevue->format('d/m/Y');

        return $this->envoyer(
            $campagne->exploitation_id,
            "campagne-echeance-{$campagne->id}-{$campagne->date_fin_prevue->toDateString()}",
            $campagne->date_fin_prevue->lt(today())
                ? "La campagne « {$campagne->nom} » a dépassé sa fin prévue ({$date})."
                : "La campagne « {$campagne->nom} » arrive à échéance le {$date}.",
            route('campagnes.show', $campagne->id, false),
            memeLue: true,
        );
    }

    /** Campagnes en cours qui finissent dans les 7 jours ou sont en retard (toutes, ou d'une exploitation). */
    public function echeances(?int $exploitationId = null): int
    {
        return Campagne::where('statut', StatutCampagne::EnCours->value)
            ->when($exploitationId, fn ($q) => $q->where('exploitation_id', $exploitationId))
            ->whereDate('date_fin_prevue', '<=', today()->addDays(7))
            ->get()
            ->sum(fn (Campagne $campagne) => $this->campagneBientotEchue($campagne));
    }

    /** @return int nombre de notifications créées */
    private function envoyer(int $exploitationId, string $cle, string $message, string $lien, bool $memeLue = false): int
    {
        $envoyees = 0;

        User::where('exploitation_id', $exploitationId)
            ->where('role', Role::Responsable->value)
            ->where('actif', true)
            ->get()
            ->each(function (User $user) use ($cle, $message, $lien, $memeLue, &$envoyees) {
                $existantes = $memeLue ? $user->notifications() : $user->unreadNotifications();

                if ($existantes->get()->contains(fn ($n) => ($n->data['cle'] ?? null) === $cle)) {
                    return;
                }

                $user->notify(new Alerte($cle, $message, $lien));
                $envoyees++;
            });

        return $envoyees;
    }
}
