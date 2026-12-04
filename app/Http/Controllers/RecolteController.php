<?php

namespace App\Http\Controllers;

use App\Enums\CategorieProduit;
use App\Enums\StatutCampagne;
use App\Exceptions\ProduitArchiveException;
use App\Exceptions\RegleMetierException;
use App\Http\Requests\StoreRecolteRequest;
use App\Models\Campagne;
use App\Models\Produit;
use App\Models\Recolte;
use App\Services\RecolteService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use InvalidArgumentException;

class RecolteController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Recolte::class);

        return view('recoltes.index', [
            'recoltes' => Recolte::with(['campagne', 'produit', 'user'])
                ->orderByDesc('date_recolte')->orderByDesc('id')->paginate(15),
            'campagnes' => Campagne::where('statut', StatutCampagne::EnCours->value)->orderBy('nom')->get(),
            'produits' => Produit::where('actif', true)
                ->where('categorie', CategorieProduit::ProduitFini->value)->orderBy('nom')->get(),
        ]);
    }

    public function store(StoreRecolteRequest $request, RecolteService $service): RedirectResponse
    {
        try {
            $service->enregistrer($request->user(), $request->validated());
        } catch (RegleMetierException|ProduitArchiveException|InvalidArgumentException $e) {
            return back()->withInput()->with('erreur', $e->getMessage());
        }

        return redirect()->route('recoltes.index')->with('status', 'Récolte enregistrée et ajoutée au stock.');
    }
}
