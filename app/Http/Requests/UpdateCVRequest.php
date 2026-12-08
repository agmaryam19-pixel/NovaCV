<?php

namespace App\Http\Requests;

use App\Support\CvValidationRules;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCVRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Autorise seulement les utilisateurs connectes.
        return auth()->check();
    }

    public function rules(): array
    {
        // Regles de mise a jour avec l'id courant pour gerer l'unicite email.
        // L'ID est utilisé pour éviter les conflits sur les champs uniques (email, etc.)
        return CvValidationRules::updateRules((int) $this->route('id'));
    }

    public function messages(): array
    {
        // Messages d'erreur personnalisés
        return CvValidationRules::validationMessages();
    }

    public function attributes(): array
    {
        // Noms lisibles des champs pour les erreurs
        return CvValidationRules::validationAttributes();
    }

    protected function prepareForValidation(): void
    {
        // Nettoie les champs avant validation (ex: espaces inutiles).
        $this->merge(CvValidationRules::cleanInput($this->all()));
    }
}
