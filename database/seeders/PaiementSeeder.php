<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Paiement;
use App\Models\Tour;
use App\Models\Member;
use App\Models\User;

class PaiementSeeder extends Seeder
{
    public function run(): void
    {
        $tour = Tour::first() ?? Tour::factory()->create();
        $membre = Member::first() ?? Member::factory()->create();
        $user = User::first() ?? User::factory()->create();

        Paiement::factory()->create([
            'tour_id' => $tour->id,
            'membre_id' => $membre->id,
            'montant' => 1000,
            'date_paiement' => now(),
            'mode_paiement' => 'especes',
            'reference' => 'REF-ENATTENTE',
            'commentaire' => 'Paiement en attente',
            'created_by' => $user->id,
            'statut' => 'en_attente',
        ]);
        Paiement::factory()->create([
            'tour_id' => $tour->id,
            'membre_id' => $membre->id,
            'montant' => 2000,
            'date_paiement' => now(),
            'mode_paiement' => 'virement',
            'reference' => 'REF-VALIDE',
            'commentaire' => 'Paiement validé',
            'created_by' => $user->id,
            'statut' => 'valide',
        ]);
        Paiement::factory()->create([
            'tour_id' => $tour->id,
            'membre_id' => $membre->id,
            'montant' => 3000,
            'date_paiement' => now(),
            'mode_paiement' => 'cheque',
            'reference' => 'REF-REFUSE',
            'commentaire' => 'Paiement refusé',
            'created_by' => $user->id,
            'statut' => 'rejete',
        ]);
    }
}
     