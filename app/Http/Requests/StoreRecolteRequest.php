<?php

namespace App\Http\Requests;

use App\Models\Recolte;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRecolteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Recolte::class);
    }

    public function rules(): array
    {
        $exploitationId = $this->user()->exploitation_id;

        return [
            'campagne_id' => ['required', 'integer', Rule::exists('campagnes', 'id')->where('exploitation_id', $exploitationId)],
            'produit_id' => ['required', 'integer', Rule::exists('produits', 'id')->where('exploitation_id', $exploitationId)->whereNull('deleted_at')],
            'date_recolte' => ['required', 'date', 'before_or_equal:today'],
            'quantite' => ['required', 'numeric', 'gt:0', 'max:999999999', 'decimal:0,3'],
            'observations' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
