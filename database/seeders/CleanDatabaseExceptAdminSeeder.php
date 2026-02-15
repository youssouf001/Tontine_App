<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CleanDatabaseExceptAdminSeeder extends Seeder
{
    public function run(): void
    {
        // Supprimer toutes les données des tables sauf users
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        foreach (DB::select('SHOW TABLES') as $table) {
            $tableName = array_values((array)$table)[0];
            if ($tableName !== 'users') {
                DB::table($tableName)->truncate();
            }
        }
        // Supprimer tous les users sauf l'admin (par exemple id = 1)
        DB::table('users')->where('id', '!=', 1)->delete();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
