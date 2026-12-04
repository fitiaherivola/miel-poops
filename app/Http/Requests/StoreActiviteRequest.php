<?php

namespace App\Http\Requests;

use App\Enums\TypeActivite;
use App\Models\Activite;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreActiviteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Activite::class);
    }

    /** Les lignes d'intrants laissées entièrement vides sont ignorées. */
    protected function prepareForValidation(): void
    {
        $intrants = $this->input('intrants');

        if (is_array($intrants)) {
            $this->merge(['intrants' => array_values(array_filter(
                $intrants,
                fn ($ligne) => ! is_array($ligne) || filled($ligne['produit_id'] ?? null) || filled($ligne['quantite'] ?? null),
            ))]);
        }
    }

    public function rules(): array
    {
        $exploitationId = $this->user()->exploitation_id;

        // Chaque identifiant doit appartenir à l'exploitation de l'utilisateur.
        $existe = fn (string $table) => Rule::exists($table, 'id')->where('exploitation_id', $exploitationId);

        return [
            'type' => ['required', Rule::enum(TypeActivite::class)],
            'date_activite' => ['required', 'date', 'before_or_equal:today'],
            'campagne_id' => ['nullable', 'integer', $existe('campagnes')],
            'rucher_id' => ['nullable', 'integer', $existe('ruchers')->whereNull('deleted_at')],
            'ruche_id' => ['nullable', 'integer', $existe('ruches')->whereNull('deleted_at')],
            'description' => ['nullable', 'string', 'max:2000'],
            'etat_constate' => ['nullable', 'string', 'max:255'],
            'cout' => ['nullable', 'numeric', 'min:0', 'max:9999999999', 'decimal:0,2'],
            'intrants' => ['nullable', 'array', 'max:10'],
            'intrants.*.produit_id' => ['required', 'integer', $existe('produits')->whereNull('deleted_at')],
            'intrants.*.quantite' => ['required', 'numeric', 'gt:0', 'max:999999999', 'decimal:0,3'],
        ];
    }

    public function messages(): array
    {
        return [
            'date_activite.before_or_equal' => 'La date de l\'activité ne peut pas être dans le futur.',
            'intrants.*.produit_id.required' => 'Choisissez le produit consommé.',
            'intrants.*.produit_id.exists' => 'Ce produit n\'existe pas dans votre exploitation.',
            'intrants.*.quantite.required' => 'Indiquez la quantité consommée.',
            'intrants.*.quantite.gt' => 'La quantité doit être strictement positive.',
        ];
    }
}
