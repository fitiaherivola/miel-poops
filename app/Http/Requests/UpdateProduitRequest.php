<?php

namespace App\Http\Requests;

use App\Enums\CategorieProduit;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * L'unité et la quantité ne se modifient pas ici : l'unité est figée à la création
 * (les mouvements existants y sont rattachés) et la quantité ne change que par un mouvement.
 */
class UpdateProduitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('produit'));
    }

    public function rules(): array
    {
        return [
            'code' => [
                'required', 'string', 'max:30',
                Rule::unique('produits', 'code')
                    ->where('exploitation_id', $this->user()->exploitation_id)
                    ->ignore($this->route('produit')),
            ],
            'nom' => ['required', 'string', 'max:120'],
            'categorie' => ['required', Rule::enum(CategorieProduit::class)],
            'seuil_minimum' => ['required', 'numeric', 'min:0', 'max:999999999', 'decimal:0,3'],
            'prix_reference' => ['nullable', 'numeric', 'min:0', 'max:999999999', 'decimal:0,2'],
        ];
    }

    public function messages(): array
    {
        return [
            'code.unique' => 'Ce code de produit existe déjà dans votre exploitation.',
        ];
    }
}
