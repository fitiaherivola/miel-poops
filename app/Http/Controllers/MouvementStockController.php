<?php

namespace App\Http\Controllers;

use App\Enums\OrigineMouvement;
use App\Enums\TypeMouvement;
use App\Exceptions\ProduitArchiveException;
use App\Exceptions\StockInsuffisantException;
use App\Http\Requests\MouvementStockRequest;
use App\Models\MouvementStock;
use App\Models\Produit;
use App\Services\StockService;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;

class MouvementStockController extends Controller
{
    /** Liste globale des mouvements, filtrable (produit, type, période). */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', MouvementStock::class);

        $type = TypeMouvement::tryFrom((string) $request->query('type'));
        $produitId = (int) $request->query('produit_id');
        $debut = $this->date($request->query('du'));
        $fin = $this->date($request->query('au'));
        $sens = $request->query('sens') === 'asc' ? 'asc' : 'desc';

        $mouvements = MouvementStock::query()
            ->with(['produit', 'user'])
            ->when($type, fn ($q) => $q->where('type', $type->value))
            ->when($produitId > 0, fn ($q) => $q->where('produit_id', $produitId))
            ->when($debut, fn ($q) => $q->where('date_mouvement', '>=', $debut.' 00:00:00'))
            ->when($fin, fn ($q) => $q->where('date_mouvement', '<=', $fin.' 23:59:59'))
            ->orderBy('date_mouvement', $sens)
            ->orderBy('id', $sens)
            ->paginate(15)
            ->withQueryString();

        $produits = Produit::withTrashed()->orderBy('nom')->get(['id', 'nom', 'code']);

        return view('mouvements.index', compact('mouvements', 'produits', 'type', 'produitId', 'debut', 'fin', 'sens'));
    }

    public function entree(MouvementStockRequest $request, Produit $produit, StockService $stock): RedirectResponse
    {
        return $this->executer($produit, 'Entrée enregistrée.', fn () => $stock->entrer(
            $produit,
            $request->validated('quantite'),
            OrigineMouvement::from($request->validated('origine')),
            $request->user(),
        ));
    }

    public function sortie(MouvementStockRequest $request, Produit $produit, StockService $stock): RedirectResponse
    {
        return $this->executer($produit, 'Sortie enregistrée.', fn () => $stock->sortir(
            $produit,
            $request->validated('quantite'),
            OrigineMouvement::from($request->validated('origine')),
            $request->user(),
        ));
    }

    public function ajustement(MouvementStockRequest $request, Produit $produit, StockService $stock): RedirectResponse
    {
        return $this->executer($produit, 'Stock ajusté.', fn () => $stock->ajuster(
            $produit,
            $request->validated('nouvelle_quantite'),
            $request->validated('motif'),
            $request->user(),
        ));
    }

    /** Les règles métier du service remontent à l'utilisateur sous forme de message, sans erreur 500. */
    private function executer(Produit $produit, string $succes, Closure $operation): RedirectResponse
    {
        try {
            $operation();
        } catch (StockInsuffisantException|ProduitArchiveException|InvalidArgumentException $e) {
            return redirect()->route('produits.show', $produit)->withInput()->with('erreur', $e->getMessage());
        }

        return redirect()->route('produits.show', $produit)->with('status', $succes);
    }

    private function date(mixed $valeur): ?string
    {
        return is_string($valeur) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $valeur) && strtotime($valeur) !== false
            ? $valeur
            : null;
    }
}
