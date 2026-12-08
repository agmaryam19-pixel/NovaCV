<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules(): array
    {
        return [
            // Infos de base obligatoires
            'nom' => ['required', 'string', 'max:255'],
            'prenom' => ['required', 'string', 'max:255'],
            // L'email doit etre unique sauf pour l'utilisateur connecte.
                                            //مايمكنش جوج users يكون عندهم نفس email
            'email' => ['email', 'max:255', Rule::unique(User::class)->ignore($this->user()->id)],
                                //- email: خاص يكون صحيح
//- max:255: مايطولش بزاف
//- unique: مايتعاودش فـ database
//- ignore(user_id): نخلي user الحالي يستعمل email ديالو عادي
        ];
    }
}
