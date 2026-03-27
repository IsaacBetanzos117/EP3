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
            // Incluir nuevo campo en la tabla, comando php artisan make:migration add_maternal_last_name_to_users_table
            $table->string('maternal_last_name')->nullable()->after('paternal_last_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Revertir la creación de la columna en caso de ser necesario, para guerdar campos a tablas que ya existen.
            $table->dropColumn('maternal_last_name');
        });
    }
};
