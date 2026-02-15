<?php

namespace Database\Factories;

use App\Models\Tontine;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TontineFactory extends Factory
{
    protected $model = Tontine::class;

    public function definition(): array
    {
        return [
            'nom' => $this->faker->words(2, true),
            'montant' => $this->faker->randomFloat(2, 1000, 10000),
            'frequence' => 'mensuelle',
            'date_debut' => $this->faker->date(),
            'date_fin' => $this->faker->date(),
            'statut' => 'active',
            'gerant_id' => User::factory(),
        ];
    }
}
