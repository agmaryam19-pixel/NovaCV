<?php

namespace Database\Factories;

use App\Models\CV;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Formation>
 */
class FormationFactory extends Factory
{
    public function definition()
    {
        $dateDebut = $this->faker->dateTimeBetween('-8 years', '-1 year');
        $enCours = $this->faker->boolean(20);

        return [
            'cv_id' => CV::factory(),
            'diplome' => $this->faker->randomElement([
                'Licence en informatique',
                'Master en gestion',
                'Diplome en comptabilite',
                'Formation en developpement web',
                'Diplome en marketing',
            ]),
            'etablissement' => $this->faker->company(),
            'date_debut' => $dateDebut->format('Y-m-d'),
            'date_fin' => $enCours ? null : $this->faker->dateTimeBetween($dateDebut, 'now')->format('Y-m-d'),
            'en_cours' => $enCours,
            'description' => $this->faker->sentence(),
        ];
    }
}
