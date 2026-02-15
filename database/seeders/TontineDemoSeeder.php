<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tontine;
use App\Models\Tour;
use App\Models\User;
use App\Models\Member;
use App\Models\Paiement;
use Illuminate\Support\Arr;

class TontineDemoSeeder extends Seeder
{
    public function run(): void
    {
        // S'assure que les rôles 'admin' et 'gerant' existent
        if (!\Spatie\Permission\Models\Role::where('name', 'admin')->exists()) {
            \Spatie\Permission\Models\Role::create(['name' => 'admin']);
        }
        if (!\Spatie\Permission\Models\Role::where('name', 'gerant')->exists()) {
            \Spatie\Permission\Models\Role::create(['name' => 'gerant']);
        }
        // S'assure que le rôle 'member' existe
        if (!\Spatie\Permission\Models\Role::where('name', 'member')->exists()) {
            \Spatie\Permission\Models\Role::create(['name' => 'member']);
        }

        // Désactive temporairement les contraintes de clé étrangère
        \DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Supprime tous les utilisateurs existants pour éviter les doublons
        User::truncate();

        // Supprime tous les membres existants pour éviter les doublons
        Member::truncate();

        // Réactive les contraintes de clé étrangère
        \DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Supprime l'admin existant avec cet email pour éviter les doublons
        \App\Models\User::where('email', 'admin@demo.local')->delete();

        // Crée un compte admin
        $admin = \App\Models\User::factory()->create([
            'name' => 'Admin Superviseur',
            'email' => 'admin@demo.local',
            'password' => bcrypt('admin1234'),
            'role' => 'admin',
        ]);
        $admin->assignRole('admin');

        // Crée plus de gérants
        $gerants = User::factory()->count(5)->create(['role' => 'gerant']);
        foreach ($gerants as $gerant) {
            $gerant->assignRole('gerant');
        }

        // Crée plus de membres avec des numéros de téléphone uniques
        $membres = Member::factory()->count(10)->create()->each(function ($membre, $index) {
            $membre->phone = '770000' . str_pad($index + 1, 4, '0', STR_PAD_LEFT); // Génère un numéro unique
            $membre->save();
        });

        // Crée plus de tontines
        $tontines = [];
        foreach (range(1, 5) as $i) {
            $tontines[] = Tontine::factory()->create([
                'nom' => 'Tontine démo ' . $i,
                'gerant_id' => $gerants->random()->id,
            ]);
        }

        // Crée plus de sessions pour chaque tontine
        foreach ($tontines as $tontine) {
            foreach (range(1, 4) as $j) {
                $session = $tontine->sessions()->create([
                    'nom' => 'Session ' . $j . ' de ' . $tontine->nom,
                    'date_debut' => now()->addDays($j * 10),
                    'date_fin' => now()->addDays($j * 10 + 30),
                    'statut' => Arr::random(['ouverte', 'cloturee', 'en_attente']),
                ]);
                // Ajoute plus de membres à la session
                $session->members()->attach($membres->random(rand(5, 10)));
            }
        }

        // Crée plus de paiements pour chaque membre et session
        foreach ($membres as $membre) {
            foreach ($tontines as $tontine) {
                foreach ($tontine->sessions as $session) {
                    for ($k = 0; $k < rand(1, 3); $k++) {
                        Paiement::factory()->create([
                            'tour_id' => Tour::factory()->create(['tontine_id' => $tontine->id])->id,
                            'membre_id' => $membre->id,
                            'montant' => rand(1000, 5000),
                            'date_paiement' => now()->subDays(rand(0, 60)),
                            'mode_paiement' => Arr::random(['especes', 'virement', 'cheque']),
                            'reference' => 'REF-' . uniqid(),
                            'commentaire' => 'Paiement test',
                            'created_by' => $gerants->random()->id,
                            'statut' => Arr::random(['en_attente', 'valide', 'rejete']),
                        ]);
                    }
                }
            }
        }

        // Crée des cotisations pour chaque membre
        foreach ($membres as $membre) {
            foreach (range(1, 5) as $i) {
                \App\Models\Contribution::factory()->create([
                    'member_id' => $membre->id,
                    'montant' => rand(1000, 5000),
                    'date_contribution' => now()->subDays(rand(0, 60)),
                    'statut' => Arr::random(['en_attente', 'valide', 'rejete']),
                ]);
            }
        }
    }
}
