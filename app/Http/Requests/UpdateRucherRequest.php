<?php

namespace App\Http\Requests;

use App\Enums\EtatRucher;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRucherRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('rucher'));
    }

    public function rules(): array
    {
        $rucher = $this->route('rucher');

        return [
            'code' => [
                'required', 'string', 'max:30',
                Rule::unique('ruchers', 'code')
                    ->where('exploitation_id', $this->user()->exploitation_id)
                    ->ignore($rucher),
            ],
            'nom' => ['required', 'string', 'max:120'],
            'localisation' => ['required', 'string', 'max:150'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            // On ne peut pas descendre sous le nombre de ruches déjà présentes.
            'capacite_max' => ['required', 'integer', 'min:'.max(1, $rucher->ruches()->count()), 'max:10000'],
            'type_site' => ['nullable', 'string', 'max:60'],
            'etat' => ['required', Rule::enum(EtatRucher::class)],
            'date_installation' => ['nullable', 'date', 'before_or_equal:today'],
            'observations' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'code.unique' => 'Ce code de rucher existe déjà dans votre exploitation.',
            'capacite_max.min' => 'La capacité ne peut pas être inférieure au nombre de ruches déjà présentes dans ce rucher.',
            'date_installation.before_or_equal' => 'La date d\'installation ne peut pas être dans le futur.',
        ];
    }
}
