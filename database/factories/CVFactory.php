<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CV>
 */
class CVFactory extends Factory
{
    public function definition()
    {
        return [
            'user_id' => \App\Models\User::factory(),
            'photo' => null,
            'nom' => $this->faker->lastName(),
            'prenom' => $this->faker->firstName(),
            'titre' => $this->faker->jobTitle(),
            'date_naissance' => $this->faker->dateTimeBetween('-55 years', '-18 years')->format('Y-m-d'),
            'adresse' => $this->faker->address(),
            'email' => $this->faker->unique()->safeEmail(),
            'telephone' => $this->faker->numerify('06########'),
            'profil' => $this->faker->paragraph(2),
        ];
    }
}
