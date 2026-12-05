<?php

namespace Database\Seeders;

use App\Enums\CategorieOperation;
use App\Enums\OrigineMouvement;
use App\Enums\Role;
use App\Enums\StatutCampagne;
use App\Models\Campagne;
use App\Models\Client;
use App\Models\Exploitation;
use App\Models\OperationFinanciere;
use App\Models\Produit;
use App\Models\Recolte;
use App\Models\Rucher;
use App\Models\User;
use App\Services\ActiviteService;
use App\Services\CampagneService;
use App\Services\ColonieService;
use App\Services\FinanceService;
use App\Services\RecolteService;
use App\Services\RucheService;
use App\Services\StockService;
use App\Services\VenteService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Données de démonstration (codes préfixés « DEMO- »), créées via les services métier
 * pour respecter les mêmes règles que l'application. Peut être relancé sans doublon.
 *
 * Cible l'exploitation « Miel Poops Test » si elle existe, sinon la crée.
 * Comptes de test : voir le README.
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            $this->command?->warn('Données de démonstration ignorées en production.');

            return;
        }

        DB::transaction(function () {
            $exploitation = Exploitation::where('nom', 'Miel Poops Test')->first()
                ?? Exploitation::create([
                    'code' => 'DEMO-EXP',
                    'nom' => 'Miel Poops Test',
                    'localisation' => 'Antsirabe',
                    'type' => 'professionnelle',
                    'capacite_ruches' => 100,
                    'statut' => 'active',
                ]);

            $responsable = $this->compte('responsable@mielpoops.test', 'Responsable Démo', Role::Responsable, $exploitation);
            $agent = $this->compte('agent@mielpoops.test', 'Agent Démo', Role::Agent, $exploitation);

            $this->compte('admin@mielpoops.test', 'Administrateur Démo', Role::Administrateur, null);

            if (Rucher::withoutGlobalScopes()->where('exploitation_id', $exploitation->id)->where('code', 'DEMO-R1')->exists()) {
                $this->completer($responsable, $agent);
                $this->ventes($responsable);
                $this->anneePrecedente($responsable);

                return;
            }

            $utilisateurPrecedent = Auth::user();
            Auth::setUser($responsable);

            try {
                $this->remplir($responsable, $agent);
                $this->completer($responsable, $agent);
                $this->ventes($responsable);
                $this->anneePrecedente($responsable);
            } finally {
                $utilisateurPrecedent ? Auth::setUser($utilisateurPrecedent) : Auth::forgetUser();
            }
        });
    }

    private function compte(string $email, string $nom, Role $role, ?Exploitation $exploitation): User
    {
        $user = User::firstOrNew(['email' => $email]);

        if (! $user->exists) {
            $user->name = $nom;
            $user->password = 'password';
        }

        $user->forceFill([
            'role' => $role,
            'actif' => true,
            'exploitation_id' => $exploitation?->id,
            'email_verified_at' => now(),
        ])->save();

        return $user;
    }

    /** Récoltes et opérations étalées sur plusieurs mois, pour les graphiques. Ajoutées une seule fois. */
    private function completer(User $responsable, User $agent): void
    {
        $exploitation = $responsable->exploitation_id;
        $campagne = Campagne::withoutGlobalScopes()->where('exploitation_id', $exploitation)->where('code', 'DEMO-C2')->first();
        $miel = Produit::withoutGlobalScopes()->where('exploitation_id', $exploitation)->where('code', 'DEMO-MIEL')->first();

        if (! $campagne || ! $miel || Recolte::withoutGlobalScopes()->where('campagne_id', $campagne->id)->exists()) {
            return;
        }

        $precedent = Auth::user();
        Auth::setUser($responsable);

        try {
            if ($campagne->statut === StatutCampagne::EnCours) {
                foreach ([[45, 28], [30, 42], [12, 55], [3, 37]] as [$jours, $quantite]) {
                    app(RecolteService::class)->enregistrer($agent, [
                        'campagne_id' => $campagne->id,
                        'produit_id' => $miel->id,
                        'date_recolte' => now()->subDays($jours)->toDateString(),
                        'quantite' => $quantite,
                    ]);
                }
            }

            $finance = app(FinanceService::class);
            foreach ([6 => [380000, 90000], 5 => [620000, 150000], 4 => [450000, 110000], 2 => [700000, 210000], 1 => [830000, 160000]] as $recul => [$recette, $depense]) {
                $date = now()->startOfMonth()->subMonths($recul)->addDays(10);
                $finance->enregistrerRecette($responsable, $recette, CategorieOperation::VenteMiel, 'Vente de miel (démo)', [], $date);
                $finance->enregistrerDepense($responsable, $depense, $recul % 2 ? CategorieOperation::MainOeuvre : CategorieOperation::Transport, 'Charges (démo)', [], $date);
            }
        } finally {
            $precedent ? Auth::setUser($precedent) : Auth::forgetUser();
        }
    }

    /** Ventes et charges de l'année précédente, pour la comparaison du rapport annuel. Une seule fois. */
    private function anneePrecedente(User $responsable): void
    {
        if (OperationFinanciere::withoutGlobalScopes()->where('exploitation_id', $responsable->exploitation_id)
            ->where('libelle', 'Vente de miel (démo N-1)')->exists()) {
            return;
        }

        $finance = app(FinanceService::class);
        $annee = (int) now()->year - 1;

        foreach ([3 => 310000, 4 => 420000, 6 => 380000, 8 => 1250000, 9 => 540000, 11 => 900000, 12 => 460000] as $mois => $montant) {
            $date = now()->setDate($annee, $mois, 12);
            $finance->enregistrerRecette($responsable, $montant, CategorieOperation::VenteMiel, 'Vente de miel (démo N-1)', [], $date);
            $finance->enregistrerDepense($responsable, (int) ($montant / 4), CategorieOperation::MainOeuvre, 'Charges (démo N-1)', [], $date);
        }
    }

    /** Clients et ventes de démonstration, ajoutés une seule fois. */
    private function ventes(User $responsable): void
    {
        $exploitation = $responsable->exploitation_id;
        $miel = Produit::withoutGlobalScopes()->where('exploitation_id', $exploitation)->where('code', 'DEMO-MIEL')->first();

        if (! $miel || ! $miel->actif || (float) $miel->quantite_disponible < 40
            || Client::withoutGlobalScopes()->where('exploitation_id', $exploitation)->where('nom', 'Épicerie Soa')->exists()) {
            return;
        }

        $precedent = Auth::user();
        Auth::setUser($responsable);

        try {
            foreach ([['Épicerie Soa', 'Antsirabe', 20, 21], ['Hôtel des Thermes', 'Antsirabe', 12, 8], ['Coopérative Tantely', 'Ambositra', 8, 2]] as [$nom, $ville, $quantite, $jours]) {
                $client = Client::create(['nom' => $nom, 'adresse' => $ville]);
                app(VenteService::class)->enregistrer($responsable, [
                    'client_id' => $client->id,
                    'date_vente' => now()->subDays($jours)->toDateString(),
                    'categorie' => CategorieOperation::VenteMiel->value,
                ], [['produit_id' => $miel->id, 'quantite' => $quantite, 'prix_unitaire' => 18000]]);
            }
        } finally {
            $precedent ? Auth::setUser($precedent) : Auth::forgetUser();
        }
    }

    private function remplir(User $responsable, User $agent): void
    {
        $stock = app(StockService::class);
        $ruches = app(RucheService::class);
        $colonies = app(ColonieService::class);
        $campagnes = app(CampagneService::class);
        $activites = app(ActiviteService::class);
        $finance = app(FinanceService::class);

        // Produits : [code, nom, catégorie, unité, seuil, prix, quantité initiale]
        $produits = [];
        foreach ([
            ['SIROP', 'Sirop de nourrissement', 'nourrissement', 'litre', 20, 4000, 80],
            ['CIRE', 'Feuilles de cire gaufrée', 'materiel_apicole', 'piece', 50, 2500, 200],
            ['POT', 'Pots en verre 500 g', 'emballage', 'piece', 100, 900, 60],
            ['COMB', 'Combustible d\'enfumoir', 'combustible', 'kg', 5, 3000, 12],
            ['GANT', 'Gants de protection', 'equipement_protection', 'piece', 4, 15000, 10],
            ['TRAIT', 'Traitement anti-varroa', 'entretien_traitement', 'piece', 10, 6000, 8],
            ['MIEL', 'Miel de litchi', 'produit_fini', 'kg', 15, 18000, 140],
        ] as [$code, $nom, $categorie, $unite, $seuil, $prix, $quantite]) {
            $produits[$code] = $stock->creerProduit([
                'code' => "DEMO-{$code}",
                'nom' => $nom,
                'categorie' => $categorie,
                'unite' => $unite,
                'seuil_minimum' => $seuil,
                'prix_reference' => $prix,
                'actif' => true,
            ], $quantite, $responsable);
        }

        // Ruchers : [code, nom, lieu, type de site, nombre de ruches]
        $ruchers = [];
        foreach ([
            ['DEMO-R1', 'Rucher des eucalyptus', 'Antsirabe', 'eucalyptus', 12],
            ['DEMO-R2', 'Rucher des litchis', 'Toamasina', 'verger', 10],
            ['DEMO-R3', 'Rucher de la forêt', 'Ambositra', 'forêt', 8],
        ] as $i => [$code, $nom, $lieu, $site, $nombre]) {
            $rucher = Rucher::create([
                'code' => $code,
                'nom' => $nom,
                'localisation' => $lieu,
                'type_site' => $site,
                'capacite_max' => 20,
                'etat' => 'actif',
                'date_installation' => now()->subYears(2)->toDateString(),
            ]);
            $liste = [];

            for ($n = 1; $n <= $nombre; $n++) {
                $reference = sprintf('DEMO-%d%02d', $i + 1, $n);
                $statut = $n === $nombre ? 'inactive' : 'active';
                $ruche = $ruches->creer($rucher, [
                    'code' => $reference,
                    'type' => ['langstroth', 'dadant', 'kenyane'][$n % 3],
                    'statut' => $statut,
                    'date_installation' => now()->subMonths(18)->toDateString(),
                ]);

                if ($statut === 'active') {
                    $colonies->installer($ruche, [
                        'identifiant' => "COL-{$reference}",
                        'date_installation' => now()->subMonths(12)->toDateString(),
                        'etat' => ['forte', 'forte', 'moyenne', 'faible'][$n % 4],
                        'niveau_developpement' => 2 + $n % 4,
                        'reine_annee' => (int) now()->subYear()->format('Y'),
                    ]);
                }

                $liste[] = $ruche;
            }

            $ruchers[] = [$rucher, $liste];
        }

        // Campagnes : une terminée, deux en cours, une prévue.
        $creerCampagne = fn (int $r, string $code, string $nom, string $production, int $debut, int $fin, StatutCampagne $statut) => $campagnes->creer($ruchers[$r][0], [
            'code' => $code,
            'nom' => $nom,
            'type_production' => $production,
            'date_debut' => now()->addDays($debut)->toDateString(),
            'date_fin_prevue' => now()->addDays($fin)->toDateString(),
        ], $statut);

        $passee = $creerCampagne(0, 'DEMO-C1', 'Miel d\'eucalyptus', 'miel', -200, -100, StatutCampagne::EnCours);
        $finance->enregistrerDepense($responsable, 120000, CategorieOperation::Transport, 'Transport de la récolte', ['campagne_id' => $passee->id], now()->subDays(120));
        $finance->enregistrerRecette($responsable, 1450000, CategorieOperation::VenteMiel, 'Vente de miel d\'eucalyptus', ['campagne_id' => $passee->id], now()->subDays(95));
        $campagnes->terminer($passee, now()->subDays(100));

        $litchi = $creerCampagne(1, 'DEMO-C2', 'Miel de litchi', 'miel', -60, 45, StatutCampagne::EnCours);
        $cire = $creerCampagne(0, 'DEMO-C3', 'Production de cire', 'cire', -30, 90, StatutCampagne::EnCours);
        $creerCampagne(2, 'DEMO-C4', 'Miel de forêt', 'miel', 30, 150, StatutCampagne::Prevue);
        $finance->enregistrerRecette($responsable, 540000, CategorieOperation::VenteMiel, 'Vente de miel de litchi', ['campagne_id' => $litchi->id], now()->subDays(5));

        // Activités : [auteur, rucher, campagne, type, jours écoulés, coût, produit, quantité]
        foreach ([
            [$agent, 0, null, 'inspection_ruche', 40, null, null, null],
            [$agent, 1, $litchi, 'nourrissement', 35, 25000, 'SIROP', 15],
            [$agent, 0, $cire, 'nourrissement', 25, 18000, 'SIROP', 10],
            [$responsable, 1, null, 'intervention_sanitaire', 20, 30000, 'TRAIT', 3],
            [$agent, 2, null, 'nettoyage_entretien', 18, 10000, null, null],
            [$agent, 1, $litchi, 'preparation_recolte', 14, null, 'COMB', 2],
            [$agent, 1, $litchi, 'recolte', 10, 45000, 'COMB', 3],
            [$responsable, 1, $litchi, 'pesee', 9, null, null, null],
            [$agent, 0, null, 'verification_colonie', 6, null, null, null],
            [$agent, 2, null, 'reparation_materiel', 4, 22000, 'CIRE', 20],
            [$agent, 1, $litchi, 'nourrissement', 2, 15000, 'SIROP', 40],
            [$agent, 0, null, 'inspection_ruche', 1, null, null, null],
        ] as $j => [$auteur, $r, $campagne, $type, $jours, $cout, $produit, $quantite]) {
            $ruche = $ruchers[$r][1][$j % 5];

            $activites->enregistrer($auteur, [
                'type' => $type,
                'date_activite' => now()->subDays($jours)->toDateString(),
                'campagne_id' => $campagne?->id,
                'rucher_id' => $ruchers[$r][0]->id,
                'ruche_id' => $ruche->id,
                'description' => 'Intervention de démonstration.',
                'etat_constate' => 'Conforme',
                'cout' => $cout,
            ], $produit ? [['produit_id' => $produits[$produit]->id, 'quantite' => $quantite]] : []);
        }

        $stock->sortir(Produit::findOrFail($produits['MIEL']->id), 30, OrigineMouvement::Don, $responsable);
        $stock->entrer(Produit::findOrFail($produits['CIRE']->id), 50, OrigineMouvement::Achat, $responsable);
    }
}
