<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run()
    {
        // Créer les rôles
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $gerant = Role::firstOrCreate(['name' => 'gerant']);
        $member = Role::firstOrCreate(['name' => 'member']);

        // Créer les permissions
        $permissions = [
            'view_dashboard',
            'manage_users',
            'manage_tours',
            'manage_payments',
            'manage_members',
            'view_reports',
            'view_managers',
            'view_members',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Attribuer toutes les permissions à l'admin
        $admin->syncPermissions($permissions);

        // Attribuer des permissions spécifiques au gérant
        $gerant->givePermissionTo([
            'view_dashboard',
            'manage_tours',
            'manage_payments',
            'manage_members',
            'view_reports',
        ]);

        // Attribuer des permissions spécifiques au membre
        $member->givePermissionTo([
            'view_dashboard',
        ]);
    }
} 