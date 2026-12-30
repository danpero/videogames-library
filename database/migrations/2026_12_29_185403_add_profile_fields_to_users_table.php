<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Cambiar el nombre de la columna name
            $table->renameColumn('name', 'first_name');
            // Añadir los apellidos del usuario después del nombre
            $table->string('last_name')->after('first_name');
            // Añadir la columna para Soft Deletes
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropColumn('last_name');
            $table->renameColumn('first_name', 'name');
        });
    }
};
