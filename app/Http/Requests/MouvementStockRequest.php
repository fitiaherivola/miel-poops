<?php

namespace App\Http\Requests;

use App\Enums\OrigineMouvement;
use App\Models\MouvementStock;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Une seule requête pour les trois opérations manuelles (entrée, sortie, ajustement) :
 * les règles dépendent de la route appelée.
 */
class MouvementStockRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', MouvementStock::class);
    }

    public function rules(): array
    {
        if ($this->routeIs('produits.ajustements.store')) {
            return [
                'nouvelle_quantite' => ['required', 'numeric', 'min:0', 'max:999999999', 'decimal:0,3'],
                'motif' => ['required', 'string', 'max:255'],
            ];
        }

        $origines = $this->routeIs('produits.entrees.store')
            ? [OrigineMouvement::Achat, OrigineMouvement::Retour]
            : [OrigineMouvement::Don, OrigineMouvement::Perte];

        return [
            'quantite' => ['required', 'numeric', 'gt:0', 'max:999999999', 'decimal:0,3'],
            'origine' => ['required', Rule::in(array_map(fn ($o) => $o->value, $origines))],
            'motif' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'quantite.gt' => 'La quantité doit être strictement positive.',
            'quantite.decimal' => 'La quantité accepte 3 décimales au maximum.',
            'nouvelle_quantite.decimal' => 'La quantité accepte 3 décimales au maximum.',
            'motif.required' => 'Le motif est obligatoire pour un ajustement.',
        ];
    }
}
