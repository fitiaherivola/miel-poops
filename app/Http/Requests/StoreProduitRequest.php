<?php

namespace App\Http\Requests;

use App\Enums\CategorieProduit;
use App\Enums\UniteProduit;
use App\Models\Produit;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProduitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Produit::class);
    }

    public function rules(): array
    {
        return [
            'code' => [
                'required', 'string', 'max:30',
                Rule::unique('produits', 'code')->where('exploitation_id', $this->user()->exploitation_id),
            ],
            'nom' => ['required', 'string', 'max:120'],
            'categorie' => ['required', Rule::enum(CategorieProduit::class)],
            'unite' => ['required', Rule::enum(UniteProduit::class)],
            'seuil_minimum' => ['required', 'numeric', 'min:0', 'max:999999999', 'decimal:0,3'],
            'prix_reference' => ['nullable', 'numeric', 'min:0', 'max:999999999', 'decimal:0,2'],
            'quantite_initiale' => ['required', 'numeric', 'min:0', 'max:999999999', 'decimal:0,3'],
        ];
    }

    public function messages(): array
    {
        return [
            'code.unique' => 'Ce code de produit existe déjà dans votre exploitation.',
            'seuil_minimum.decimal' => 'Le seuil accepte 3 décimales au maximum.',
            'quantite_initiale.decimal' => 'La quantité accepte 3 décimales au maximum.',
            'prix_reference.decimal' => 'Le prix accepte 2 décimales au maximum.',
        ];
    }
}
