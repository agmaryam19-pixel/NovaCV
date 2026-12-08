<?php

namespace Database\Factories;

use App\Models\CV;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Experience>
 */
class ExperienceFactory extends Factory
{
    public function definition()
    {   
        $dateDebut = $this->faker->dateTimeBetween('-8 years', '-6 months');
        $enCours = $this->faker->boolean(25);

        return [
            'cv_id' => CV::factory(),
            'poste' => $this->faker->jobTitle(),
            'entreprise' => $this->faker->company(),
            'date_debut' => $dateDebut->format('Y-m-d'),
            'date_fin' => $enCours ? null : $this->faker->dateTimeBetween($dateDebut, 'now')->format('Y-m-d'),
            'en_cours' => $enCours,
            'description' => $this->faker->sentence(),
        ];
    }
}
