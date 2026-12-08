<?php

namespace Database\Factories;

use App\Models\CV;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Langue>
 */
class LangueFactory extends Factory
{
    public function definition()
    {
        return [
            'cv_id' => CV::factory(),
            'nom_langue' => $this->faker->randomElement(['Francais', 'Anglais', 'Arabe']),
            'niveau' => $this->faker->randomElement(['Debutant', 'Intermediaire', 'Avance', 'Expert']),
        ];
    }
}
