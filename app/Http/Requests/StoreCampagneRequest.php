<?php

namespace App\Http\Requests;

use App\Enums\StatutCampagne;
use App\Enums\TypeProduction;
use App\Models\Campagne;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCampagneRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Campagne::class);
    }

    public function rules(): array
    {
        $exploitationId = $this->user()->exploitation_id;

        return [
            'rucher_id' => [
                'required', 'integer',
                Rule::exists('ruchers', 'id')->where('exploitation_id', $exploitationId)->whereNull('deleted_at'),
            ],
            'code' => [
                'required', 'string', 'max:30',
                Rule::unique('campagnes', 'code')->where('exploitation_id', $exploitationId),
            ],
            'nom' => ['required', 'string', 'max:120'],
            'type_production' => ['required', Rule::enum(TypeProduction::class)],
            'statut' => ['required', Rule::in([StatutCampagne::Prevue->value, StatutCampagne::EnCours->value])],
            'date_debut' => ['required', 'date'],
            'date_fin_prevue' => ['required', 'date', 'after:date_debut'],
            'observations' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'rucher_id.exists' => 'Ce rucher n\'existe pas dans votre exploitation.',
            'code.unique' => 'Ce code de campagne existe déjà dans votre exploitation.',
            'date_fin_prevue.after' => 'La date de fin prévue doit être postérieure à la date de début.',
        ];
    }
}
