<?php

namespace App\Http\Requests;

use App\Enums\EtatColonie;
use App\Models\Colonie;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreColonieRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Colonie::class);
    }

    public function rules(): array
    {
        return [
            'identifiant' => [
                'required', 'string', 'max:40',
                Rule::unique('colonies', 'identifiant')->where('exploitation_id', $this->user()->exploitation_id),
            ],
            'date_installation' => ['required', 'date', 'before_or_equal:today'],
            'etat' => ['required', Rule::enum(EtatColonie::class)],
            'niveau_developpement' => ['nullable', 'integer', 'between:1,5'],
            'reine_annee' => ['nullable', 'integer', 'between:1990,'.now()->year],
            'reine_origine' => ['nullable', 'string', 'max:80'],
        ];
    }

    public function messages(): array
    {
        return [
            'identifiant.unique' => 'Cet identifiant de colonie existe déjà dans votre exploitation.',
            'date_installation.before_or_equal' => 'La date d\'installation ne peut pas être dans le futur.',
            'niveau_developpement.between' => 'Le niveau de développement va de 1 à 5.',
        ];
    }
}
