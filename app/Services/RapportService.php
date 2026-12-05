<?php

namespace App\Services;

use App\Enums\CategorieOperation;
use App\Enums\StatutColonie;
use App\Enums\TypeMouvement;
use App\Enums\TypeOperation;
use App\Enums\UniteProduit;
use App\Models\Campagne;
use App\Models\Colonie;
use App\Models\MouvementStock;
use App\Models\OperationFinanciere;
use App\Models\Produit;
use App\Models\Recolte;
use App\Models\Rucher;
use App\Models\Vente;
use Carbon\Carbon;
use Illuminate\Support\Collection;

/**
 * Indicateurs calculés d'une exploitation (montants en Ariary).
 *
 * Définitions :
 * - chiffre d'affaires : recettes des catégories de vente (les « autres revenus » en sont exclus) ;
 * - résultat : toutes les recettes − toutes les dépenses ;
 * - évolution : même période de l'année précédente (du 1er janvier à la même date pour l'année en cours) ;
 * - projection : rythme journalier moyen depuis le 1er janvier, étendu à toute l'année (indicative).
 */
class RapportService
{
    private const JOURS_CONSOMMATION = 90;

    private const CATEGORIES_VENTE = [CategorieOperation::VenteMiel, CategorieOperation::VenteAutresProduits];

    public function annuel(int $exploitationId, int $annee): array
    {
        $debut = Carbon::create($annee, 1, 1)->startOfDay();
        $enCours = $annee === (int) today()->year;
        $fin = $enCours ? today() : Carbon::create($annee, 12, 31);

        $operations = $this->operations($exploitationId, $debut, $fin);
        $precedentes = $this->operations($exploitationId, $debut->copy()->subYear(), $fin->copy()->subYearNoOverflow());

        $ca = $this->chiffreAffaires($operations);
        $caPrecedent = $this->chiffreAffaires($precedentes);
        $recettes = $this->somme($operations, TypeOperation::Recette);
        $depenses = $this->somme($operations, TypeOperation::Depense);
        $resultat = $recettes - $depenses;

        return [
            'ca' => $ca,
            'ca_precedent' => $caPrecedent,
            'evolution' => $caPrecedent > 0 ? round(($ca - $caPrecedent) / $caPrecedent * 100, 1) : null,
            'projection' => $enCours ? round($ca / ($debut->diffInDays($fin) + 1) * $debut->daysInYear) : null,
            'recettes' => $recettes,
            'depenses' => $depenses,
            'resultat' => $resultat,
            'taux_marge' => $recettes > 0 ? round($resultat / $recettes * 100, 1) : null,
            'ca_mensuel' => $this->parMois($operations),
            'ca_mensuel_precedent' => $this->parMois($this->operations($exploitationId, $debut->copy()->subYear(), $debut->copy()->subDay())),
        ];
    }

    /** Produits et clients qui pèsent le plus dans les ventes détaillées de l'année. */
    public function classements(int $exploitationId, int $annee): array
    {
        $ventes = Vente::where('exploitation_id', $exploitationId)
            ->whereYear('date_vente', $annee)
            ->with(['client', 'lignes.produit'])
            ->get();
        $total = (float) $ventes->sum('total');
        $classer = fn (Collection $groupes) => $groupes
            ->map(fn (float $montant) => ['montant' => $montant, 'part' => $total > 0 ? round($montant / $total * 100, 1) : 0])
            ->sortByDesc('montant')->take(5)->all();

        return [
            'produits' => $classer($ventes->flatMap->lignes->groupBy(fn ($l) => $l->produit->nom)
                ->map(fn ($g) => (float) $g->sum('montant'))),
            'clients' => $classer($ventes->groupBy(fn ($v) => $v->client->nom)
                ->map(fn ($g) => (float) $g->sum('total'))),
            'panier_moyen' => $ventes->count() ? round($total / $ventes->count()) : null,
        ];
    }

    /**
     * Rentabilité des campagnes qui touchent l'année (chiffres sur toute la campagne).
     * La valeur est ESTIMÉE : quantité récoltée × prix de référence du produit.
     */
    public function campagnes(int $exploitationId, int $annee): Collection
    {
        return Campagne::where('exploitation_id', $exploitationId)
            ->whereDate('date_debut', '<=', "{$annee}-12-31")
            ->whereRaw('COALESCE(date_fin_reelle, date_fin_prevue) >= ?', ["{$annee}-01-01"])
            ->with('rucher')
            ->orderBy('date_debut')
            ->get()
            ->map(function (Campagne $campagne) {
                $recoltes = Recolte::where('campagne_id', $campagne->id)->with('produit')->get();
                $kilos = (float) $recoltes->filter(fn ($r) => $r->produit->unite === UniteProduit::Kg)->sum('quantite');
                // Sans récolte saisie, aucune estimation (une marge négative serait trompeuse).
                $valeur = $recoltes->isEmpty() ? null
                    : (float) $recoltes->sum(fn ($r) => (float) $r->quantite * (float) $r->produit->prix_reference);
                $depenses = (float) OperationFinanciere::where('campagne_id', $campagne->id)
                    ->where('type', TypeOperation::Depense->value)->sum('montant');

                return [
                    'campagne' => $campagne,
                    'kilos' => $kilos,
                    'depenses' => $depenses,
                    'valeur' => $valeur,
                    'marge' => $valeur === null ? null : $valeur - $depenses,
                    'cout_au_kilo' => $kilos > 0 ? round($depenses / $kilos) : null,
                ];
            });
    }

    /** Kilos récoltés dans l'année par rucher, rapportés au nombre actuel de colonies actives. */
    public function rendements(int $exploitationId, int $annee): Collection
    {
        $recoltes = Recolte::where('exploitation_id', $exploitationId)
            ->whereYear('date_recolte', $annee)
            ->with(['campagne', 'produit'])
            ->get()
            ->filter(fn ($r) => $r->produit->unite === UniteProduit::Kg);

        return Rucher::where('exploitation_id', $exploitationId)->orderBy('nom')->get()
            ->map(function (Rucher $rucher) use ($recoltes) {
                $kilos = (float) $recoltes->filter(fn ($r) => (int) $r->campagne->rucher_id === $rucher->id)->sum('quantite');
                $colonies = Colonie::where('statut', StatutColonie::Active->value)
                    ->whereHas('ruche', fn ($q) => $q->where('rucher_id', $rucher->id))
                    ->count();

                return [
                    'rucher' => $rucher->nom,
                    'kilos' => $kilos,
                    'colonies' => $colonies,
                    'par_colonie' => $colonies > 0 ? round($kilos / $colonies, 2) : null,
                ];
            })
            ->sortByDesc('par_colonie')->values();
    }

    /** Jours de stock restants au rythme des sorties et consommations des 90 derniers jours. */
    public function autonomie(int $exploitationId): Collection
    {
        $sorties = MouvementStock::where('exploitation_id', $exploitationId)
            ->whereIn('type', [TypeMouvement::Sortie->value, TypeMouvement::Consommation->value])
            ->where('date_mouvement', '>=', now()->subDays(self::JOURS_CONSOMMATION))
            ->get()
            ->groupBy('produit_id');

        return Produit::where('exploitation_id', $exploitationId)->where('actif', true)->get()
            ->filter(fn (Produit $p) => $sorties->has($p->id))
            ->map(function (Produit $produit) use ($sorties) {
                $parJour = (float) $sorties[$produit->id]->sum('quantite') / self::JOURS_CONSOMMATION;
                $jours = (int) floor((float) $produit->quantite_disponible / $parJour);

                return [
                    'produit' => $produit,
                    'par_mois' => round($parJour * 30, 2),
                    'jours' => $jours,
                    'rupture' => today()->addDays($jours),
                ];
            })
            ->sortBy('jours')->values();
    }

    private function operations(int $exploitationId, Carbon $debut, Carbon $fin): Collection
    {
        return OperationFinanciere::where('exploitation_id', $exploitationId)
            ->whereDate('date_operation', '>=', $debut->toDateString())
            ->whereDate('date_operation', '<=', $fin->toDateString())
            ->get();
    }

    private function ventes(Collection $operations): Collection
    {
        return $operations->filter(fn ($o) => in_array($o->categorie, self::CATEGORIES_VENTE, true));
    }

    private function chiffreAffaires(Collection $operations): float
    {
        return (float) $this->ventes($operations)->sum('montant');
    }

    private function somme(Collection $operations, TypeOperation $type): float
    {
        return (float) $operations->filter(fn ($o) => $o->type === $type)->sum('montant');
    }

    /** @return array<int, float> douze valeurs, de janvier à décembre */
    private function parMois(Collection $operations): array
    {
        $ventes = $this->ventes($operations);

        return array_map(
            fn (int $mois) => (float) $ventes->filter(fn ($o) => $o->date_operation->month === $mois)->sum('montant'),
            range(1, 12),
        );
    }
}
