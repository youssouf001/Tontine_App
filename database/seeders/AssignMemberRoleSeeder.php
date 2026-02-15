<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;

class AssignMemberRoleSeeder extends Seeder
{
    public function run()
    {
        $user = User::where('email', 'saliou@gmail.com')->first();
        
        if ($user) {
            $memberRole = Role::where('name', 'member')->first();
            if ($memberRole) {
                $user->assignRole($memberRole);
                \Log::info('Role member assigned to user:', ['email' => $user->email]);
            } else {
                \Log::error('Member role not found');
            }
        } else {
            \Log::error('User not found with email: saliou@gmail.com');
        }
    }
} 