<?php

namespace App\Services;

use App\Enums\CategorieOperation;
use App\Enums\OrigineMouvement;
use App\Enums\TypeMouvement;
use App\Events\StockCritical;
use App\Exceptions\ProduitArchiveException;
use App\Exceptions\StockInsuffisantException;
use App\Models\Activite;
use App\Models\MouvementStock;
use App\Models\Produit;
use App\Models\User;
use Brick\Math\BigDecimal;
use Brick\Math\Exception\MathException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

/**
 * Gestion des stocks : chaque modification passe par un mouvement traçable et immuable.
 *
 * Protection contre le stock négatif et la concurrence :
 * - chaque opération s'exécute dans une transaction ;
 * - la ligne du produit est verrouillée (SELECT ... FOR UPDATE) puis relue à jour ;
 * - la disponibilité est vérifiée sous verrou, avant toute écriture ;
 * - l'événement StockCritical n'est émis qu'après validation de la transaction.
 */
class StockService
{
    private const ECHELLE = 3;

    private const ORIGINES_ENTREE = [OrigineMouvement::Achat, OrigineMouvement::Recolte, OrigineMouvement::Retour];

    private const ORIGINES_SORTIE = [OrigineMouvement::Vente, OrigineMouvement::Don, OrigineMouvement::Perte];

    public function __construct(private readonly FinanceService $finance) {}

    /** Crée un produit et son mouvement de stock initial dans la même transaction. */
    public function creerProduit(array $donnees, string|int|float $quantiteInitiale, User $user): Produit
    {
        $quantite = $this->quantite($quantiteInitiale, autoriserZero: true);

        return DB::transaction(function () use ($donnees, $quantite, $user) {
            $produit = new Produit($donnees);
            $produit->exploitation_id = $user->exploitation_id;
            $produit->quantite_disponible = '0.000';
            $produit->save();

            if ($quantite->isPositive()) {
                $this->appliquer($produit, TypeMouvement::StockInitial, $quantite, OrigineMouvement::Inventaire, $user);
            }

            return $produit->refresh();
        });
    }

    /** Entrée en stock : achat, récolte (produit fini) ou retour. */
    public function entrer(
        Produit $produit,
        string|int|float $quantite,
        OrigineMouvement $origine,
        ?User $user = null,
        array $liens = [],
    ): MouvementStock {
        if (! in_array($origine, self::ORIGINES_ENTREE, true)) {
            throw new InvalidArgumentException('Origine invalide pour une entrée (achat, récolte ou retour).');
        }

        $valeur = $this->quantite($quantite);

        $mouvement = DB::transaction(function () use ($produit, $valeur, $origine, $user, $liens) {
            $verrouille = $this->verrouiller($produit);

            return $this->appliquer($verrouille, TypeMouvement::Entree, $valeur, $origine, $user, $liens);
        });

        $produit->refresh();

        return $mouvement;
    }

    /** Sortie de stock : vente, don ou perte. Refusée si le stock disponible est insuffisant. */
    public function sortir(
        Produit $produit,
        string|int|float $quantite,
        OrigineMouvement $origine,
        ?User $user = null,
        array $liens = [],
    ): MouvementStock {
        if (! in_array($origine, self::ORIGINES_SORTIE, true)) {
            throw new InvalidArgumentException('Origine invalide pour une sortie (vente, don ou perte).');
        }

        $valeur = $this->quantite($quantite);

        $mouvement = DB::transaction(function () use ($produit, $valeur, $origine, $user, $liens) {
            $verrouille = $this->verrouiller($produit);

            return $this->appliquer($verrouille, TypeMouvement::Sortie, $valeur->negated(), $origine, $user, $liens);
        });

        $produit->refresh();

        return $mouvement;
    }

    /**
     * Consommation d'un intrant pendant une activité (opération transactionnelle principale) :
     * verrou du produit, contrôle de disponibilité, mouvement, diminution du stock,
     * rattachement à l'activité et à la campagne, dépense associée si un coût est fourni.
     * Toute erreur annule l'ensemble.
     */
    public function consommer(
        Produit $produit,
        string|int|float $quantite,
        Activite $activite,
        User $user,
        string|int|float|null $cout = null,
    ): MouvementStock {
        $valeur = $this->quantite($quantite);

        $mouvement = DB::transaction(function () use ($produit, $valeur, $activite, $user, $cout) {
            $verrouille = $this->verrouiller($produit);

            $mouvement = $this->appliquer(
                $verrouille,
                TypeMouvement::Consommation,
                $valeur->negated(),
                OrigineMouvement::Activite,
                $user,
                ['activite_id' => $activite->id, 'campagne_id' => $activite->campagne_id],
            );

            if ($cout !== null && $cout !== '' && (float) $cout > 0) {
                $this->finance->enregistrerDepense(
                    $user,
                    $cout,
                    CategorieOperation::ProduitsConsommables,
                    "Consommation de {$valeur} {$verrouille->unite->label()} de {$verrouille->nom}",
                    ['activite_id' => $activite->id, 'campagne_id' => $activite->campagne_id],
                );
            }

            return $mouvement;
        });

        $produit->refresh();

        return $mouvement;
    }

    /** Correction d'inventaire : motif obligatoire, réservé au responsable. */
    public function ajuster(Produit $produit, string|int|float $nouvelleQuantite, string $motif, User $user): MouvementStock
    {
        if (! $user->isResponsable()) {
            throw new AuthorizationException('Seul le responsable peut ajuster un stock.');
        }

        $motif = trim($motif);

        if ($motif === '') {
            throw new InvalidArgumentException('Le motif est obligatoire pour un ajustement.');
        }

        $cible = $this->quantite($nouvelleQuantite, autoriserZero: true);

        $mouvement = DB::transaction(function () use ($produit, $cible, $motif, $user) {
            $verrouille = $this->verrouiller($produit, autoriserArchive: true);
            $delta = $cible->minus(BigDecimal::of((string) $verrouille->quantite_disponible));

            if ($delta->isZero()) {
                throw new InvalidArgumentException('La quantité saisie est identique au stock actuel.');
            }

            return $this->appliquer($verrouille, TypeMouvement::Ajustement, $delta, OrigineMouvement::Inventaire, $user, [], $motif);
        });

        $produit->refresh();

        return $mouvement;
    }

    /** Relit le produit sous verrou : la quantité utilisée est toujours celle de la base, jamais celle d'un objet périmé. */
    private function verrouiller(Produit $produit, bool $autoriserArchive = false): Produit
    {
        $verrouille = Produit::lockForUpdate()->findOrFail($produit->id);

        if (! $autoriserArchive && ! $verrouille->actif) {
            throw ProduitArchiveException::pour($verrouille);
        }

        return $verrouille;
    }

    /**
     * Applique un delta (positif ou négatif) sur un produit DÉJÀ verrouillé, dans une transaction.
     */
    private function appliquer(
        Produit $produit,
        TypeMouvement $type,
        BigDecimal $delta,
        OrigineMouvement $origine,
        ?User $user,
        array $liens = [],
        ?string $motif = null,
    ): MouvementStock {
        $avant = BigDecimal::of((string) $produit->quantite_disponible);
        $apres = $avant->plus($delta);

        if ($apres->isNegative()) {
            throw StockInsuffisantException::pour($produit, (string) $delta->abs());
        }

        $produit->quantite_disponible = (string) $apres->toScale(self::ECHELLE);
        $produit->save();

        $mouvement = new MouvementStock;
        $mouvement->exploitation_id = $produit->exploitation_id;
        $mouvement->produit_id = $produit->id;
        $mouvement->user_id = $user?->id;
        $mouvement->type = $type;
        $mouvement->quantite = (string) $delta->abs()->toScale(self::ECHELLE);
        $mouvement->quantite_avant = (string) $avant->toScale(self::ECHELLE);
        $mouvement->quantite_apres = (string) $apres->toScale(self::ECHELLE);
        $mouvement->origine = $origine;
        $mouvement->motif = $motif;
        $mouvement->date_mouvement = now();

        foreach (Arr::only($liens, ['activite_id', 'campagne_id', 'recolte_id', 'vente_id']) as $colonne => $valeur) {
            $mouvement->{$colonne} = $valeur;
        }

        $mouvement->save();

        // StockCritical : uniquement quand le seuil est franchi, et après validation (commit) de la transaction.
        $seuil = BigDecimal::of((string) $produit->seuil_minimum);

        if ($delta->isNegative()
            && $seuil->isPositive()
            && $avant->isGreaterThanOrEqualTo($seuil)
            && $apres->isLessThan($seuil)) {
            DB::afterCommit(fn () => event(new StockCritical($produit)));
        }

        return $mouvement;
    }

    private function quantite(string|int|float $valeur, bool $autoriserZero = false): BigDecimal
    {
        try {
            $quantite = BigDecimal::of((string) $valeur)->toScale(self::ECHELLE);
        } catch (MathException) {
            throw new InvalidArgumentException('Quantité invalide (nombre à 3 décimales maximum attendu).');
        }

        if ($quantite->isNegative() || (! $autoriserZero && $quantite->isZero())) {
            throw new InvalidArgumentException('La quantité doit être strictement positive.');
        }

        return $quantite;
    }
}
