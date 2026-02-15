<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::create([
            'name' => 'Gérant',
            'email' => 'gerant@example.com',
            'password' => Hash::make('password'),
        ]);

        $user->assignRole('gerant');
    }
} 