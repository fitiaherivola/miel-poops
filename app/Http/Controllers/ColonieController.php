<?php

namespace App\Http\Controllers;

use App\Enums\StatutColonie;
use App\Exceptions\RucheDejaOccupeeException;
use App\Http\Requests\StoreColonieRequest;
use App\Models\Colonie;
use App\Models\Ruche;
use App\Services\ColonieService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ColonieController extends Controller
{
    public function store(StoreColonieRequest $request, Ruche $ruche, ColonieService $service): RedirectResponse
    {
        try {
            $service->installer($ruche, $request->validated());
        } catch (RucheDejaOccupeeException $e) {
            return back()->withInput()->with('erreur', $e->getMessage());
        }

        return redirect()->route('ruches.show', $ruche)->with('status', 'Colonie installée.');
    }

    public function terminer(Request $request, Colonie $colonie, ColonieService $service): RedirectResponse
    {
        $this->authorize('update', $colonie);

        $donnees = $request->validate([
            'statut' => ['required', Rule::in([
                StatutColonie::Essaimee->value,
                StatutColonie::Morte->value,
                StatutColonie::Fusionnee->value,
            ])],
        ]);

        if ($colonie->statut !== StatutColonie::Active) {
            return back()->with('erreur', 'Cette colonie est déjà terminée.');
        }

        $service->terminer($colonie, StatutColonie::from($donnees['statut']));

        return redirect()->route('ruches.show', $colonie->ruche_id)->with('status', 'La colonie a été clôturée.');
    }
}
