<?php

namespace App\Support;

class CvValidationRules
{
    // Regles utilisees lors de la creation d'un CV.
    public static function createRules(): array
    {
       //إنشاء CV جديد
//ما كاينش ID معناها:

        return self::buildRules(null);
    }

    // Regles utilisees lors de la modification d'un CV existant.
    public static function updateRules(int $cvId): array
    {
        return self::buildRules($cvId);
    }

    // Messages de validation personnalises (avec traductions).
    public static function validationMessages(): array
    {
        return [
            'email.required' => __('messages.validation.email_required'),
            'email.email' => __('messages.validation.email_invalid'),
            'email.unique' => __('messages.validation.email_unique'),
            'nom.required' => __('messages.validation.required'),
            'prenom.required' => __('messages.validation.required'),
            'date_naissance.required' => __('messages.validation.required'),
            'telephone.required' => __('messages.validation.required'),
            '*.required' => __('messages.validation.required'),
            '*.string' => __('messages.validation.string'),
            '*.max' => __('messages.validation.max'),
            '*.regex' => __('messages.validation.regex'),
            '*.email' => __('messages.validation.email'),
            '*.unique' => __('messages.validation.unique'),
            '*.date' => __('messages.validation.date'),
            '*.before' => __('messages.validation.before'),
            '*.array' => __('messages.validation.array'),
            '*.required_with' => __('messages.validation.required_with'),
            '*.in' => __('messages.validation.in'),
            '*.image' => __('messages.validation.image'),
            '*.mimes' => __('messages.validation.mimes'),
            '*.not_regex' => __('messages.validation.not_regex'),
            '*.after_or_equal' => __('messages.validation.after_or_equal'),
        ];
    }

    public static function validationAttributes(): array
    {
        // Noms lisibles affiches dans les erreurs de validation.
        return [
            'nom' => __('messages.last_name'),
            'prenom' => __('messages.first_name'),
            'titre' => __('messages.title'),
            'date_naissance' => __('messages.birth_date'),
            'adresse' => __('messages.address'),
            'email' => __('messages.email'),
            'telephone' => __('messages.phone'),
            'photo' => __('messages.new_photo'),
            'profil' => __('messages.profile'),
            'formations' => __('messages.formations'),
            'formations.*.diplome' => __('messages.diploma'),
            'formations.*.etablissement' => __('messages.school'),
            'formations.*.date_debut' => __('messages.start_date'),
            'formations.*.date_fin' => __('messages.end_date'),
            'formations.*.description' => __('messages.description'),
            'experiences' => __('messages.experiences'),
            'experiences.*.poste' => __('messages.position'),
            'experiences.*.entreprise' => __('messages.company'),
            'experiences.*.date_debut' => __('messages.start_date'),
            'experiences.*.date_fin' => __('messages.end_date'),
            'experiences.*.description' => __('messages.description'),
            'competences' => __('messages.competences'),
            'competences.*.nom_competence' => __('messages.skill_name'),
            'competences.*.niveau' => __('messages.level'),
            'langues' => __('messages.langues'),
            'langues.*.nom_langue' => __('messages.language_name'),
            'langues.*.niveau' => __('messages.level'),
            'loisirs' => __('messages.loisirs'),
            'loisirs.*.nom_loisir' => __('messages.hobby_name'),
        ];
    }

    public static function cleanInput(array $input): array
    {
        // Nettoyage recursif de toutes les chaines (trim).
        return self::cleanValue($input);
    }

    private static function buildRules(?int $cvId): array
    {
        // Regle commune pour les noms/prenoms: lettres, espaces, apostrophe, tiret.
        $nameRule = ['required', 'string', 'max:255', "regex:/^[\\pL\\s'\\-]+$/u"];
        // Texte "sur": optionnel, limite en taille, blocage simple des balises script.
        $safeTextRule = ['nullable', 'string', 'max:255', 'not_regex:/<\\s*script\\b/i'];

        return [
            // Informations principales
            'nom' => $nameRule,
            'prenom' => $nameRule,
            'titre' => $safeTextRule,
            'date_naissance' => ['required', 'date', 'before:today'],
            'adresse' => ['required', 'string', 'max:255', 'not_regex:/<\\s*script\\b/i'],
            // En update, on ignore l'id courant dans la contrainte unique.
            'email' => ['required', 'email', 'max:255', 'unique:cvs,email' . ($cvId ? ',' . $cvId : '')],
            'telephone' => ['required', 'regex:/^[0-9]{10}$/'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'profil' => ['nullable', 'string', 'max:400', 'not_regex:/<\\s*script\\b/i'],

            // Formations (tableau d'objets)
            'formations' => ['nullable', 'array'],
            'formations.*.diplome' => ['nullable', 'required_with:formations.*.etablissement,formations.*.date_debut,formations.*.description', 'string', 'max:255', 'not_regex:/<\\s*script\\b/i'],
            'formations.*.etablissement' => ['nullable', 'required_with:formations.*.diplome,formations.*.date_debut,formations.*.description', 'string', 'max:255', 'not_regex:/<\\s*script\\b/i'],
            'formations.*.date_debut' => ['nullable', 'required_with:formations.*.diplome,formations.*.etablissement,formations.*.description', 'date'],
            'formations.*.date_fin' => ['nullable', 'date', 'after_or_equal:formations.*.date_debut'],
            'formations.*.description' => ['nullable', 'string', 'max:600', 'not_regex:/<\\s*script\\b/i'],

            // Experiences (tableau d'objets)
            'experiences' => ['nullable', 'array'],
            'experiences.*.poste' => ['nullable', 'required_with:experiences.*.entreprise,experiences.*.date_debut,experiences.*.description', 'string', 'max:255', 'not_regex:/<\\s*script\\b/i'],
            'experiences.*.entreprise' => ['nullable', 'required_with:experiences.*.poste,experiences.*.date_debut,experiences.*.description', 'string', 'max:255', 'not_regex:/<\\s*script\\b/i'],
            'experiences.*.date_debut' => ['nullable', 'required_with:experiences.*.poste,experiences.*.entreprise,experiences.*.description', 'date'],
            'experiences.*.date_fin' => ['nullable', 'date', 'after_or_equal:experiences.*.date_debut'],
            'experiences.*.description' => ['nullable', 'string', 'max:600', 'not_regex:/<\\s*script\\b/i'],

            // Competences
            'competences' => ['nullable', 'array'],
            'competences.*.nom_competence' => ['nullable', 'required_with:competences.*.niveau', 'string', 'max:255', 'not_regex:/<\\s*script\\b/i'],
            'competences.*.niveau' => ['nullable', 'required_with:competences.*.nom_competence', 'in:Debutant,Intermediaire,Avance,Expert'],

            // Langues
            'langues' => ['nullable', 'array'],
            'langues.*.nom_langue' => ['nullable', 'required_with:langues.*.niveau', 'string', 'max:255', 'not_regex:/<\\s*script\\b/i'],
            'langues.*.niveau' => ['nullable', 'required_with:langues.*.nom_langue', 'in:Debutant,Intermediaire,Avance,Expert'],

            // Loisirs
            'loisirs' => ['nullable', 'array'],
            'loisirs.*.nom_loisir' => ['nullable', 'string', 'max:255', 'not_regex:/<\\s*script\\b/i'],
        ];
    }
//اد function كيدير تنظيف (cleaning) ديال أي input جا من المستخدم.
    private static function cleanValue($value)
    {
        //إلا لقا array (مثلاً formations)
// كيمشي لكل عنصر داخلو
// وكيعاود ينقيهم واحد بواحد (recursion)
        if (is_array($value)) {
            $clean = [];
            foreach ($value as $key => $item) {
                $clean[$key] = self::cleanValue($item);
            }
            return $clean;
        }

        if (is_string($value)) {
            // Supprime les espaces inutiles en debut/fin de chaine.
            return trim($value);
        }

        return $value;
    }
}
