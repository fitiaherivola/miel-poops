<?php

namespace App\Http\Controllers;

use App\Enums\StatutCampagne;
use App\Enums\StatutColonie;
use App\Models\Activite;
use App\Models\Campagne;
use App\Models\Colonie;
use App\Models\Produit;
use App\Models\Ruche;
use App\Models\Rucher;
use App\Services\FinanceService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request, FinanceService $finance): View
    {
        $user = $request->user();

        // Les administrateurs et les comptes sans exploitation n'ont accès à aucune donnée métier.
        if (! $user->can('viewAny', Rucher::class)) {
            return view('dashboard', ['aAcces' => false]);
        }

        return view('dashboard', [
            'aAcces' => true,
            'indicateurs' => [
                ['Ruchers', Rucher::count(), route('ruchers.index')],
                ['Ruches', Ruche::count(), route('ruches.index')],
                ['Colonies actives', Colonie::where('statut', StatutColonie::Active->value)->count(), route('ruches.index')],
                ['Campagnes en cours', Campagne::where('statut', StatutCampagne::EnCours->value)->count(), route('campagnes.index', ['statut' => 'en_cours'])],
            ],
            'critiques' => Produit::where('actif', true)
                ->whereColumn('quantite_disponible', '<', 'seuil_minimum')
                ->orderBy('nom')->limit(6)->get(),
            'activites' => Activite::with(['rucher', 'user'])
                ->orderByDesc('date_activite')->orderByDesc('id')->limit(6)->get(),
            'campagnes' => Campagne::with('rucher')
                ->where('statut', StatutCampagne::EnCours->value)
                ->orderBy('date_fin_prevue')->limit(5)->get(),
            // Le bilan financier est réservé au responsable.
            'bilan' => $user->isResponsable() ? $finance->bilan($user->exploitation_id) : null,
        ]);
    }
}
