<?php

namespace Database\Factories;

use App\Models\Tour;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TourFactory extends Factory
{
    protected $model = Tour::class;

    public function definition(): array
    {
        return [
            'nom' => $this->faker->word(),
            'description' => $this->faker->sentence(),
            'montant' => $this->faker->randomFloat(2, 1000, 10000),
            'nombre_participants' => $this->faker->numberBetween(2, 20),
            'date_debut' => $this->faker->date(),
            'date_fin' => $this->faker->date(),
            'statut' => 'en_cours',
            'created_by' => User::factory(),
        ];
    }
}
