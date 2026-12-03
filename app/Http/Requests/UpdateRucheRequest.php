<?php

namespace App\Http\Requests;

use App\Enums\StatutRuche;
use App\Enums\TypeRuche;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateRucheRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('ruche'));
    }

    public function rules(): array
    {
        return [
            'code' => [
                'required', 'string', 'max:30',
                Rule::unique('ruches', 'code')
                    ->where('exploitation_id', $this->user()->exploitation_id)
                    ->ignore($this->route('ruche')),
            ],
            'nom' => ['nullable', 'string', 'max:80'],
            'type' => ['required', Rule::enum(TypeRuche::class)],
            'statut' => ['required', Rule::enum(StatutRuche::class)],
            'date_installation' => ['nullable', 'date', 'before_or_equal:today'],
            'etat_general' => ['nullable', 'string', 'max:60'],
            'observations' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * Une ruche qui abrite une colonie active ne peut pas être désactivée ou mise hors service.
     */
    public function after(): array
    {
        return [
            function (Validator $validator) {
                $ruche = $this->route('ruche');

                if ($this->input('statut') !== StatutRuche::Active->value
                    && $ruche->colonieActive()->exists()) {
                    $validator->errors()->add(
                        'statut',
                        'Cette ruche abrite une colonie active : terminez d\'abord la colonie avant de désactiver la ruche.'
                    );
                }
            },
        ];
    }

    public function messages(): array
    {
        return [
            'code.unique' => 'Ce code de ruche existe déjà dans votre exploitation.',
            'date_installation.before_or_equal' => 'La date d\'installation ne peut pas être dans le futur.',
        ];
    }
}
