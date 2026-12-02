<?php

namespace App\Http\Controllers;

use App\Enums\EtatRucher;
use App\Http\Requests\StoreRucherRequest;
use App\Http\Requests\UpdateRucherRequest;
use App\Models\Rucher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RucherController extends Controller
{
    private const TRIS = ['nom', 'code', 'capacite_max', 'created_at'];

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Rucher::class);

        $tri = in_array($request->query('tri'), self::TRIS, true) ? $request->query('tri') : 'nom';
        $sens = $request->query('sens') === 'desc' ? 'desc' : 'asc';
        $recherche = trim((string) $request->query('q', ''));
        $etat = EtatRucher::tryFrom((string) $request->query('etat'));

        $ruchers = Rucher::query()
            ->withCount('ruches')
            ->when($recherche !== '', function ($query) use ($recherche) {
                $query->where(function ($w) use ($recherche) {
                    $w->where('nom', 'like', "%{$recherche}%")
                        ->orWhere('code', 'like', "%{$recherche}%")
                        ->orWhere('localisation', 'like', "%{$recherche}%");
                });
            })
            ->when($etat, fn ($query) => $query->where('etat', $etat->value))
            ->orderBy($tri, $sens)
            ->paginate(15)
            ->withQueryString();

        return view('ruchers.index', compact('ruchers', 'recherche', 'etat', 'tri', 'sens'));
    }

    public function create(): View
    {
        $this->authorize('create', Rucher::class);

        return view('ruchers.create', ['rucher' => new Rucher(['etat' => EtatRucher::Actif])]);
    }

    public function store(StoreRucherRequest $request): RedirectResponse
    {
        $rucher = new Rucher($request->validated());
        $rucher->save(); // exploitation_id renseigné par le trait BelongsToExploitation

        return redirect()->route('ruchers.show', $rucher)->with('status', 'Rucher créé.');
    }

    public function show(Rucher $rucher): View
    {
        $this->authorize('view', $rucher);

        $rucher->load(['ruches' => fn ($q) => $q->with('colonieActive')->orderBy('code')]);

        return view('ruchers.show', compact('rucher'));
    }

    public function edit(Rucher $rucher): View
    {
        $this->authorize('update', $rucher);

        return view('ruchers.edit', compact('rucher'));
    }

    public function update(UpdateRucherRequest $request, Rucher $rucher): RedirectResponse
    {
        $rucher->update($request->validated());

        return redirect()->route('ruchers.show', $rucher)->with('status', 'Rucher mis à jour.');
    }

    public function destroy(Rucher $rucher): RedirectResponse
    {
        $this->authorize('delete', $rucher);

        if ($rucher->ruches()->exists()) {
            return back()->with('erreur', 'Ce rucher contient des ruches : passez-le à l\'état « Fermé » plutôt que de le supprimer.');
        }

        $rucher->delete();

        return redirect()->route('ruchers.index')->with('status', 'Rucher supprimé.');
    }
}
