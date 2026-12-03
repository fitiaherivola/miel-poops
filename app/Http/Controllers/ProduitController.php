<?php

namespace App\Http\Controllers;

use App\Enums\CategorieProduit;
use App\Http\Requests\StoreProduitRequest;
use App\Http\Requests\UpdateProduitRequest;
use App\Models\Produit;
use App\Services\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProduitController extends Controller
{
    private const TRIS = ['nom', 'code', 'quantite_disponible', 'created_at'];

    private const STATUTS = ['actifs', 'archives', 'critiques'];

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Produit::class);

        $tri = in_array($request->query('tri'), self::TRIS, true) ? $request->query('tri') : 'nom';
        $sens = $request->query('sens') === 'desc' ? 'desc' : 'asc';
        $recherche = trim((string) $request->query('q', ''));
        $categorie = CategorieProduit::tryFrom((string) $request->query('categorie'));
        $statut = in_array($request->query('statut'), self::STATUTS, true) ? $request->query('statut') : null;

        $produits = Produit::query()
            ->when($recherche !== '', function ($query) use ($recherche) {
                $query->where(function ($w) use ($recherche) {
                    $w->where('nom', 'like', "%{$recherche}%")
                        ->orWhere('code', 'like', "%{$recherche}%");
                });
            })
            ->when($categorie, fn ($query) => $query->where('categorie', $categorie->value))
            ->when($statut === 'actifs', fn ($query) => $query->where('actif', true))
            ->when($statut === 'archives', fn ($query) => $query->where('actif', false))
            ->when($statut === 'critiques', fn ($query) => $query->where('actif', true)
                ->whereColumn('quantite_disponible', '<', 'seuil_minimum'))
            ->orderBy($tri, $sens)
            ->paginate(15)
            ->withQueryString();

        return view('produits.index', compact('produits', 'recherche', 'categorie', 'statut', 'tri', 'sens'));
    }

    public function create(): View
    {
        $this->authorize('create', Produit::class);

        return view('produits.create', ['produit' => new Produit]);
    }

    public function store(StoreProduitRequest $request, StockService $stock): RedirectResponse
    {
        $donnees = $request->safe()->except('quantite_initiale');
        $donnees['actif'] = true;

        $produit = $stock->creerProduit($donnees, $request->validated('quantite_initiale'), $request->user());

        return redirect()->route('produits.show', $produit)->with('status', 'Produit créé.');
    }

    public function show(Produit $produit): View
    {
        $this->authorize('view', $produit);

        $mouvements = $produit->mouvements()
            ->with('user')
            ->orderByDesc('date_mouvement')
            ->orderByDesc('id')
            ->paginate(15);

        return view('produits.show', compact('produit', 'mouvements'));
    }

    public function edit(Produit $produit): View
    {
        $this->authorize('update', $produit);

        return view('produits.edit', compact('produit'));
    }

    public function update(UpdateProduitRequest $request, Produit $produit): RedirectResponse
    {
        $produit->update($request->validated());

        return redirect()->route('produits.show', $produit)->with('status', 'Produit mis à jour.');
    }

    /** Archive ou réactive un produit (un produit archivé n'accepte plus aucun mouvement). */
    public function archivage(Produit $produit): RedirectResponse
    {
        $this->authorize('update', $produit);

        $produit->actif = ! $produit->actif;
        $produit->save();

        return back()->with('status', $produit->actif ? 'Produit réactivé.' : 'Produit archivé.');
    }

    public function destroy(Produit $produit): RedirectResponse
    {
        $this->authorize('delete', $produit);

        if ($produit->mouvements()->exists()) {
            return back()->with('erreur', 'Ce produit a un historique de mouvements : archivez-le plutôt que de le supprimer.');
        }

        $produit->delete();

        return redirect()->route('produits.index')->with('status', 'Produit supprimé.');
    }
}
