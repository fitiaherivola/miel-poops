<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Enums\StatutCampagne;
use App\Enums\StatutColonie;
use App\Enums\TypeOperation;
use App\Models\Activite;
use App\Models\Campagne;
use App\Models\Colonie;
use App\Models\Exploitation;
use App\Models\OperationFinanciere;
use App\Models\Produit;
use App\Models\Recolte;
use App\Models\Ruche;
use App\Models\Rucher;
use App\Models\User;
use App\Services\FinanceService;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

/** Un tableau de bord différent par rôle. */
class DashboardController extends Controller
{
    public function __invoke(Request $request, FinanceService $finance): View
    {
        $user = $request->user();

        if ($user->isAdministrateur()) {
            return $this->administrateur();
        }

        // Compte sans exploitation : aucune donnée métier.
        if (! $user->can('viewAny', Rucher::class)) {
            return view('dashboard.sans-acces');
        }

        return $user->isResponsable() ? $this->responsable($user, $finance) : $this->agent($user);
    }

    /** L'administrateur gère la plateforme, sans accès aux données métier des exploitations. */
    private function administrateur(): View
    {
        $exploitations = Exploitation::withCount('users')->orderBy('nom')->get();
        $roles = Role::cases();

        return view('dashboard.administrateur', [
            'exploitations' => $exploitations,
            'total' => User::count(),
            'actifs' => User::where('actif', true)->count(),
            'sansExploitation' => User::whereNull('exploitation_id')->where('role', '!=', Role::Administrateur->value)->count(),
            'parRole' => [
                'labels' => array_map(fn (Role $r) => $r->label(), $roles),
                'series' => [['nom' => 'Comptes', 'valeurs' => array_map(fn (Role $r) => User::where('role', $r->value)->count(), $roles)]],
            ],
            'parExploitation' => [
                'labels' => $exploitations->pluck('nom')->all(),
                'series' => [['nom' => 'Comptes', 'valeurs' => $exploitations->pluck('users_count')->all()]],
            ],
        ]);
    }

    private function responsable(User $user, FinanceService $finance): View
    {
        $mois = $this->mois();
        $operations = OperationFinanciere::where('date_operation', '>=', $mois->first()->toDateString())->get();
        $parMois = fn (TypeOperation $type) => $mois->map(fn ($m) => (float) $operations
            ->filter(fn ($o) => $o->type === $type && $o->date_operation->isSameMonth($m))
            ->sum('montant'))->all();

        $recoltes = Recolte::where('date_recolte', '>=', $mois->first()->toDateString())->get();
        $depenses = $operations->filter(fn ($o) => $o->type === TypeOperation::Depense)
            ->groupBy(fn ($o) => $o->categorie->label())
            ->map(fn (Collection $groupe) => (float) $groupe->sum('montant'));

        return view('dashboard.responsable', [
            'chiffres' => [
                ['Ruchers', Rucher::count(), route('ruchers.index')],
                ['Ruches', Ruche::count(), route('ruches.index')],
                ['Colonies actives', Colonie::where('statut', StatutColonie::Active->value)->count(), route('ruches.index')],
                ['Campagnes en cours', Campagne::where('statut', StatutCampagne::EnCours->value)->count(), route('campagnes.index', ['statut' => 'en_cours'])],
            ],
            'bilan' => $finance->bilan($user->exploitation_id),
            'finances' => [
                'labels' => $this->libelles($mois),
                'series' => [
                    ['nom' => 'Recettes (Ar)', 'valeurs' => $parMois(TypeOperation::Recette)],
                    ['nom' => 'Dépenses (Ar)', 'valeurs' => $parMois(TypeOperation::Depense)],
                ],
            ],
            'depenses' => [
                'labels' => $depenses->keys()->all(),
                'series' => [['nom' => 'Dépenses (Ar)', 'valeurs' => $depenses->values()->all()]],
            ],
            'recoltes' => [
                'labels' => $this->libelles($mois),
                'series' => [['nom' => 'Quantité récoltée', 'valeurs' => $mois->map(fn ($m) => (float) $recoltes
                    ->filter(fn ($r) => $r->date_recolte->isSameMonth($m))->sum('quantite'))->all()]],
            ],
            'critiques' => $this->critiques(),
            'campagnes' => Campagne::with('rucher')->where('statut', StatutCampagne::EnCours->value)
                ->orderBy('date_fin_prevue')->limit(5)->get(),
        ]);
    }

    private function agent(User $user): View
    {
        $mois = $this->mois();
        $miennes = Activite::where('user_id', $user->id)->get();
        $parType = $miennes->groupBy(fn ($a) => $a->type->label())->map->count();

        return view('dashboard.agent', [
            'chiffres' => [
                ['Mes activités', $miennes->count(), route('activites.index')],
                ['Ce mois-ci', $miennes->filter(fn ($a) => $a->date_activite->isSameMonth(now()))->count(), route('activites.index')],
                ['Ruches à suivre', Ruche::count(), route('ruches.index')],
                ['Campagnes en cours', Campagne::where('statut', StatutCampagne::EnCours->value)->count(), route('campagnes.index', ['statut' => 'en_cours'])],
            ],
            'evolution' => [
                'labels' => $this->libelles($mois),
                'series' => [['nom' => 'Mes activités', 'valeurs' => $mois->map(fn ($m) => $miennes
                    ->filter(fn ($a) => $a->date_activite->isSameMonth($m))->count())->all()]],
            ],
            'types' => [
                'labels' => $parType->keys()->all(),
                'series' => [['nom' => 'Activités', 'valeurs' => $parType->values()->all()]],
            ],
            'activites' => Activite::with('rucher')->where('user_id', $user->id)
                ->orderByDesc('date_activite')->orderByDesc('id')->limit(6)->get(),
            'critiques' => $this->critiques(),
        ]);
    }

    /** Les huit derniers mois, du plus ancien au mois en cours. */
    private function mois(): Collection
    {
        return collect(range(7, 0))->map(fn (int $i) => now()->startOfMonth()->subMonths($i));
    }

    private function libelles(Collection $mois): array
    {
        return $mois->map(fn ($m) => $m->locale('fr')->isoFormat('MMM YY'))->all();
    }

    private function critiques(): Collection
    {
        return Produit::where('actif', true)->whereColumn('quantite_disponible', '<', 'seuil_minimum')
            ->orderBy('nom')->limit(6)->get();
    }
}
