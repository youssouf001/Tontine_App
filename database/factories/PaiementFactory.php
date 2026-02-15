<?php

namespace Database\Factories;

use App\Models\Paiement;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaiementFactory extends Factory
{
    protected $model = Paiement::class;

    public function definition(): array
    {
        // On suppose qu'il existe au moins un tour, un membre et un user en base
        $tourId = \App\Models\Tour::inRandomOrder()->first()?->id ?? \App\Models\Tour::factory()->create()->id;
        $membreId = \App\Models\Member::inRandomOrder()->first()?->id ?? \App\Models\Member::factory()->create()->id;
        $userId = \App\Models\User::inRandomOrder()->first()?->id ?? \App\Models\User::factory()->create()->id;

        return [
            'tour_id' => $tourId,
            'membre_id' => $membreId,
            'montant' => $this->faker->randomFloat(2, 1000, 10000),
            'date_paiement' => $this->faker->date(),
            'mode_paiement' => $this->faker->randomElement(['especes', 'virement', 'cheque']),
            'reference' => $this->faker->uuid(),
            'commentaire' => $this->faker->sentence(),
            'created_by' => $userId,
            'statut' => 'en_attente',
        ];
    }
}
