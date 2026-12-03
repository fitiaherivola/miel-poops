<?php

namespace App\Http\Controllers;

use App\Enums\StatutRuche;
use App\Enums\TypeRuche;
use App\Exceptions\CapaciteDepasseeException;
use App\Http\Requests\StoreRucheRequest;
use App\Http\Requests\UpdateRucheRequest;
use App\Models\Ruche;
use App\Models\Rucher;
use App\Services\RucheService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RucheController extends Controller
{
    private const TRIS = ['code', 'date_installation', 'created_at'];

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Ruche::class);

        $tri = in_array($request->query('tri'), self::TRIS, true) ? $request->query('tri') : 'code';
        $sens = $request->query('sens') === 'desc' ? 'desc' : 'asc';
        $recherche = trim((string) $request->query('q', ''));
        $statut = StatutRuche::tryFrom((string) $request->query('statut'));
        $type = TypeRuche::tryFrom((string) $request->query('type'));
        $rucherId = $request->integer('rucher_id') ?: null;

        $ruches = Ruche::query()
            ->with(['rucher', 'colonieActive'])
            ->when($recherche !== '', function ($query) use ($recherche) {
                $query->where(function ($w) use ($recherche) {
                    $w->where('code', 'like', "%{$recherche}%")
                        ->orWhere('nom', 'like', "%{$recherche}%");
                });
            })
            ->when($statut, fn ($query) => $query->where('statut', $statut->value))
            ->when($type, fn ($query) => $query->where('type', $type->value))
            ->when($rucherId, fn ($query) => $query->where('rucher_id', $rucherId))
            ->orderBy($tri, $sens)
            ->paginate(15)
            ->withQueryString();

        $ruchers = Rucher::orderBy('nom')->get(['id', 'nom', 'code']);

        return view('ruches.index', compact('ruches', 'ruchers', 'recherche', 'statut', 'type', 'rucherId', 'tri', 'sens'));
    }

    public function create(Request $request): View
    {
        $this->authorize('create', Ruche::class);

        $ruche = new Ruche(['statut' => StatutRuche::Active, 'type' => TypeRuche::Langstroth]);
        $ruche->rucher_id = $request->integer('rucher_id') ?: null;

        return view('ruches.create', [
            'ruche' => $ruche,
            'ruchers' => Rucher::orderBy('nom')->get(['id', 'nom', 'code']),
        ]);
    }

    public function store(StoreRucheRequest $request, RucheService $service): RedirectResponse
    {
        $rucher = Rucher::findOrFail($request->validated('rucher_id'));

        try {
            $ruche = $service->creer($rucher, $request->safe()->except('rucher_id'));
        } catch (CapaciteDepasseeException $e) {
            return back()->withInput()->withErrors(['rucher_id' => $e->getMessage()]);
        }

        return redirect()->route('ruches.show', $ruche)->with('status', 'Ruche créée.');
    }

    public function show(Ruche $ruche): View
    {
        $this->authorize('view', $ruche);

        $ruche->load([
            'rucher',
            'colonieActive',
            'colonies' => fn ($q) => $q->orderByDesc('date_installation')->orderByDesc('id'),
        ]);

        return view('ruches.show', compact('ruche'));
    }

    public function edit(Ruche $ruche): View
    {
        $this->authorize('update', $ruche);

        $ruche->load('rucher');

        return view('ruches.edit', compact('ruche'));
    }

    public function update(UpdateRucheRequest $request, Ruche $ruche): RedirectResponse
    {
        $ruche->update($request->validated());

        return redirect()->route('ruches.show', $ruche)->with('status', 'Ruche mise à jour.');
    }

    public function destroy(Ruche $ruche): RedirectResponse
    {
        $this->authorize('delete', $ruche);

        if ($ruche->colonies()->exists()) {
            return back()->with('erreur', 'Cette ruche a un historique de colonies : mettez-la « Hors service » plutôt que de la supprimer.');
        }

        $ruche->delete();

        return redirect()->route('ruches.index')->with('status', 'Ruche supprimée.');
    }
}
