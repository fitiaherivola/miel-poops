<?php

namespace App\Http\Controllers;

use App\Enums\StatutCampagne;
use App\Enums\TypeProduction;
use App\Exceptions\RegleMetierException;
use App\Http\Requests\StoreCampagneRequest;
use App\Http\Requests\UpdateCampagneRequest;
use App\Models\Campagne;
use App\Models\Rucher;
use App\Services\CampagneService;
use App\Services\FinanceService;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CampagneController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Campagne::class);

        $statut = StatutCampagne::tryFrom((string) $request->query('statut'));
        $production = TypeProduction::tryFrom((string) $request->query('type_production'));
        $rucherId = $request->integer('rucher_id') ?: null;

        $campagnes = Campagne::query()
            ->with('rucher')
            ->when($statut, fn ($q) => $q->where('statut', $statut->value))
            ->when($production, fn ($q) => $q->where('type_production', $production->value))
            ->when($rucherId, fn ($q) => $q->where('rucher_id', $rucherId))
            ->orderByDesc('date_debut')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $ruchers = Rucher::orderBy('nom')->get(['id', 'nom', 'code']);

        return view('campagnes.index', compact('campagnes', 'ruchers', 'statut', 'production', 'rucherId'));
    }

    public function create(): View
    {
        $this->authorize('create', Campagne::class);

        return view('campagnes.create', ['ruchers' => Rucher::orderBy('nom')->get(['id', 'nom', 'code'])]);
    }

    public function store(StoreCampagneRequest $request, CampagneService $service): RedirectResponse
    {
        $rucher = Rucher::findOrFail($request->validated('rucher_id'));

        try {
            $campagne = $service->creer(
                $rucher,
                $request->safe()->except(['rucher_id', 'statut']),
                StatutCampagne::from($request->validated('statut')),
            );
        } catch (RegleMetierException $e) {
            return back()->withInput()->with('erreur', $e->getMessage());
        }

        return redirect()->route('campagnes.show', $campagne)->with('status', 'Campagne créée.');
    }

    public function show(Request $request, Campagne $campagne, FinanceService $finance): View
    {
        $this->authorize('view', $campagne);

        $campagne->load('rucher');

        $activites = $campagne->activites()
            ->with(['user', 'ruche'])
            ->orderByDesc('date_activite')
            ->orderByDesc('id')
            ->paginate(10);

        // Le bilan financier est réservé au responsable.
        $bilan = $request->user()->isResponsable()
            ? $finance->bilan($campagne->exploitation_id, campagneId: $campagne->id)
            : null;

        return view('campagnes.show', compact('campagne', 'activites', 'bilan'));
    }

    public function edit(Campagne $campagne): View
    {
        $this->authorize('update', $campagne);

        return view('campagnes.edit', compact('campagne'));
    }

    public function update(UpdateCampagneRequest $request, Campagne $campagne): RedirectResponse
    {
        $campagne->update($request->validated());

        return redirect()->route('campagnes.show', $campagne)->with('status', 'Campagne mise à jour.');
    }

    public function demarrer(Campagne $campagne, CampagneService $service): RedirectResponse
    {
        return $this->transition($campagne, 'Campagne démarrée.', fn () => $service->demarrer($campagne));
    }

    public function terminer(Campagne $campagne, CampagneService $service): RedirectResponse
    {
        return $this->transition($campagne, 'Campagne terminée.', fn () => $service->terminer($campagne));
    }

    public function annuler(Campagne $campagne, CampagneService $service): RedirectResponse
    {
        return $this->transition($campagne, 'Campagne annulée.', fn () => $service->annuler($campagne));
    }

    private function transition(Campagne $campagne, string $succes, Closure $operation): RedirectResponse
    {
        $this->authorize('update', $campagne);

        try {
            $operation();
        } catch (RegleMetierException $e) {
            return redirect()->route('campagnes.show', $campagne)->with('erreur', $e->getMessage());
        }

        return redirect()->route('campagnes.show', $campagne)->with('status', $succes);
    }
}
