<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class CreateMemberUserSeeder extends Seeder
{
    public function run()
    {
        $user = User::create([
            'name' => 'Saliou',
            'email' => 'saliou@gmail.com',
            'password' => Hash::make('password'),
            'is_active' => true
        ]);

        $memberRole = Role::where('name', 'member')->first();
        if ($memberRole) {
            $user->assignRole($memberRole);
            \Log::info('User created and role assigned:', ['email' => $user->email]);
        } else {
            \Log::error('Member role not found');
        }
    }
} 