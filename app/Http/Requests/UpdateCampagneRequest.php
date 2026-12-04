<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** Le rucher, la production, la date de début et le statut ne se modifient pas ici. */
class UpdateCampagneRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('campagne'));
    }

    public function rules(): array
    {
        $debut = $this->route('campagne')->date_debut->toDateString();

        return [
            'nom' => ['required', 'string', 'max:120'],
            'date_fin_prevue' => ['required', 'date', 'after:'.$debut],
            'observations' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'date_fin_prevue.after' => 'La date de fin prévue doit être postérieure à la date de début.',
        ];
    }
}
