<?php

namespace App\Http\Requests;

use App\Enums\CategorieOperation;
use App\Models\Vente;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreVenteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Vente::class);
    }

    /** Les lignes laissées vides sont ignorées. */
    protected function prepareForValidation(): void
    {
        if (is_array($this->input('lignes'))) {
            $this->merge(['lignes' => array_values(array_filter(
                $this->input('lignes'),
                fn ($l) => ! is_array($l) || filled($l['produit_id'] ?? null) || filled($l['quantite'] ?? null),
            ))]);
        }
    }

    public function rules(): array
    {
        $exploitationId = $this->user()->exploitation_id;

        return [
            'client_id' => ['required', 'integer', Rule::exists('clients', 'id')->where('exploitation_id', $exploitationId)],
            'date_vente' => ['required', 'date', 'before_or_equal:today'],
            'categorie' => ['required', Rule::in([CategorieOperation::VenteMiel->value, CategorieOperation::VenteAutresProduits->value])],
            'lignes' => ['required', 'array', 'min:1', 'max:10'],
            'lignes.*.produit_id' => ['required', 'integer', Rule::exists('produits', 'id')->where('exploitation_id', $exploitationId)->whereNull('deleted_at')],
            'lignes.*.quantite' => ['required', 'numeric', 'gt:0', 'max:999999', 'decimal:0,3'],
            'lignes.*.prix_unitaire' => ['required', 'numeric', 'gt:0', 'max:99999999', 'decimal:0,2'],
        ];
    }

    public function messages(): array
    {
        return [
            'lignes.required' => 'Ajoutez au moins un produit à la vente.',
            'lignes.*.prix_unitaire.required' => 'Indiquez le prix unitaire.',
            'lignes.*.quantite.required' => 'Indiquez la quantité.',
        ];
    }
}
