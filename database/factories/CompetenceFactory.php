<?php

namespace Database\Factories;

use App\Models\CV;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Competence>
 */
class CompetenceFactory extends Factory
{
    public function definition()
    {
        return [
            'cv_id' => CV::factory(),
            'nom_competence' => $this->faker->word(),
            'niveau' => $this->faker->randomElement(['Debutant', 'Intermediaire', 'Avance', 'Expert']),
        ];
    }
}
