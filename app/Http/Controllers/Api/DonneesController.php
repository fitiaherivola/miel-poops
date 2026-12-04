<?php

namespace App\Http\Controllers\Api;

use App\Exceptions\ProduitArchiveException;
use App\Exceptions\RegleMetierException;
use App\Exceptions\StockInsuffisantException;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreActiviteRequest;
use App\Models\Activite;
use App\Models\Campagne;
use App\Models\Produit;
use App\Models\Ruche;
use App\Models\Rucher;
use App\Services\ActiviteService;
use Illuminate\Http\JsonResponse;
use InvalidArgumentException;

/** Le filtrage par exploitation est assuré par le scope global des modèles. */
class DonneesController extends Controller
{
    public function ruchers(): JsonResponse
    {
        return response()->json(Rucher::withCount('ruches')->orderBy('nom')->paginate(20));
    }

    public function ruches(): JsonResponse
    {
        return response()->json(Ruche::with('colonieActive')->orderBy('code')->paginate(20));
    }

    public function ruche(Ruche $ruche): JsonResponse
    {
        $this->authorize('view', $ruche);

        return response()->json($ruche->load(['rucher', 'colonieActive']));
    }

    public function campagnes(): JsonResponse
    {
        return response()->json(Campagne::with('rucher')->orderByDesc('date_debut')->paginate(20));
    }

    public function produits(): JsonResponse
    {
        return response()->json(Produit::orderBy('nom')->paginate(20));
    }

    public function activites(): JsonResponse
    {
        return response()->json(Activite::orderByDesc('date_activite')->orderByDesc('id')->paginate(20));
    }

    public function enregistrerActivite(StoreActiviteRequest $request, ActiviteService $service): JsonResponse
    {
        try {
            $activite = $service->enregistrer(
                $request->user(),
                $request->safe()->except('intrants'),
                $request->validated('intrants') ?? [],
            );
        } catch (RegleMetierException|StockInsuffisantException|ProduitArchiveException|InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json($activite->load('mouvements'), 201);
    }
}
