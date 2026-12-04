<?php

namespace App\Http\Controllers;

use App\Enums\StatutCampagne;
use App\Enums\TypeActivite;
use App\Exceptions\ProduitArchiveException;
use App\Exceptions\RegleMetierException;
use App\Exceptions\StockInsuffisantException;
use App\Http\Requests\StoreActiviteRequest;
use App\Models\Activite;
use App\Models\Campagne;
use App\Models\Produit;
use App\Models\Ruche;
use App\Models\Rucher;
use App\Services\ActiviteService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;

class ActiviteController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Activite::class);

        $type = TypeActivite::tryFrom((string) $request->query('type'));
        $rucherId = $request->integer('rucher_id') ?: null;

        $activites = Activite::query()
            ->with(['rucher', 'ruche', 'campagne', 'user'])
            ->when($type, fn ($q) => $q->where('type', $type->value))
            ->when($rucherId, fn ($q) => $q->where('rucher_id', $rucherId))
            ->orderByDesc('date_activite')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $ruchers = Rucher::orderBy('nom')->get(['id', 'nom']);

        return view('activites.index', compact('activites', 'ruchers', 'type', 'rucherId'));
    }

    public function create(Request $request): View
    {
        $this->authorize('create', Activite::class);

        return view('activites.create', [
            'campagnes' => Campagne::where('statut', '!=', StatutCampagne::Annulee->value)->orderByDesc('date_debut')->get(),
            'ruchers' => Rucher::orderBy('nom')->get(['id', 'nom']),
            'ruches' => Ruche::with('rucher')->orderBy('code')->get(),
            'produits' => Produit::where('actif', true)->orderBy('nom')->get(),
            'campagneId' => $request->integer('campagne_id') ?: null,
        ]);
    }

    public function store(StoreActiviteRequest $request, ActiviteService $service): RedirectResponse
    {
        try {
            $activite = $service->enregistrer(
                $request->user(),
                $request->safe()->except('intrants'),
                $request->validated('intrants') ?? [],
            );
        } catch (RegleMetierException|StockInsuffisantException|ProduitArchiveException|InvalidArgumentException $e) {
            return back()->withInput()->with('erreur', $e->getMessage());
        }

        return redirect()->route('activites.show', $activite)->with('status', 'Activité enregistrée.');
    }

    public function show(Activite $activite): View
    {
        $this->authorize('view', $activite);

        $activite->load(['rucher', 'ruche', 'colonie', 'campagne', 'user', 'mouvements.produit']);

        return view('activites.show', compact('activite'));
    }
}
