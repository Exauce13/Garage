<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReparationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'marque' => 'required|string|max:255',
            'annee' => 'required|integer|min:1900|max:' . date('Y'),
            'immatriculation' => 'required|string|unique:motos,immatriculation|unique:voitures,immatriculation|unique:camions,immatriculation',
            'modele' => 'required|string|max:255',
            'type' => 'required|in:moto,voiture,camion',
            'services' => 'required|array|min:1',
            'services.*' => 'string|in:Diagnostic Test,Engine Servicing,Tires Replacement,Oil Changing',

        ];
    }
    public function messages()
    {
        return [
            'marque.required' => 'La marque est requis',
            'annee.required' => 'L\'annee est requis',
            'immatriculation.required' => 'L\'immatriculation est requis',
            'immatriculation.unique' => 'Cette immatriculation  est déjà lié à un véhicule',
            'modele.required' => 'Le modele est requis',
            'type.required' => 'Le type est requis',
            'services.required' => 'Veuillez sélectionner au moins un service.',
            'services.array' => 'Les services doivent être sous forme de liste.',
            'services.*.in' => 'Un des services sélectionnés est invalide.',
        ];

    }
}
