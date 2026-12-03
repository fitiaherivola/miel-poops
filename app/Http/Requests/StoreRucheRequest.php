<?php

namespace App\Http\Requests;

use App\Enums\StatutRuche;
use App\Enums\TypeRuche;
use App\Models\Ruche;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRucheRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Ruche::class);
    }

    public function rules(): array
    {
        $exploitationId = $this->user()->exploitation_id;

        return [
            // Le rucher doit appartenir à l'exploitation de l'utilisateur (anti-manipulation d'identifiant).
            'rucher_id' => [
                'required', 'integer',
                Rule::exists('ruchers', 'id')->where('exploitation_id', $exploitationId)->whereNull('deleted_at'),
            ],
            'code' => [
                'required', 'string', 'max:30',
                Rule::unique('ruches', 'code')->where('exploitation_id', $exploitationId),
            ],
            'nom' => ['nullable', 'string', 'max:80'],
            'type' => ['required', Rule::enum(TypeRuche::class)],
            'statut' => ['required', Rule::enum(StatutRuche::class)],
            'date_installation' => ['nullable', 'date', 'before_or_equal:today'],
            'etat_general' => ['nullable', 'string', 'max:60'],
            'observations' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'rucher_id.exists' => 'Ce rucher n\'existe pas dans votre exploitation.',
            'code.unique' => 'Ce code de ruche existe déjà dans votre exploitation.',
            'date_installation.before_or_equal' => 'La date d\'installation ne peut pas être dans le futur.',
        ];
    }
}
