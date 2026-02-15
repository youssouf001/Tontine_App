<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddGerantIdToTontinesTable extends Migration
{
    public function up(): void
    {
        Schema::table('tontines', function (Blueprint $table) {
            $table->foreignId('gerant_id')->nullable()->constrained('users')->onDelete('set null')->after('id');
        });
    }

    public function down(): void
    {
        Schema::table('tontines', function (Blueprint $table) {
            $table->dropForeign(['gerant_id']);
            $table->dropColumn('gerant_id');
        });
    }
}
