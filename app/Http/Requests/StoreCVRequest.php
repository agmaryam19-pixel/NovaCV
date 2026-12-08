<?php

namespace App\Http\Requests;

use App\Support\CvValidationRules;
use Illuminate\Foundation\Http\FormRequest;

class StoreCVRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Autorise seulement les utilisateurs connectes.
        return auth()->check();
    }

    public function rules(): array
    {
        // Reutilise les regles centralisees de creation.
        return CvValidationRules::createRules();
    }

    public function messages(): array
    {
         // Messages d’erreur personnalisés de validation
        return CvValidationRules::validationMessages();
    }

    public function attributes(): array
    {
        // Noms lisibles des champs pour les messages d’erreur
        return CvValidationRules::validationAttributes();
    }

    protected function prepareForValidation(): void
    {
        // Nettoie les champs avant validation (ex: espaces inutiles).
        $this->merge(CvValidationRules::cleanInput($this->all()));
    }
}
