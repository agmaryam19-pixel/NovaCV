<?php

namespace Database\Factories;

use App\Models\CV;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Loisir>
 */
class LoisirFactory extends Factory
{
    public function definition()
    {
        return [
            'cv_id' => CV::factory(),
            'nom_loisir' => $this->faker->randomElement(['Sport', 'Lecture', 'Musique']),
        ];
    }
}
