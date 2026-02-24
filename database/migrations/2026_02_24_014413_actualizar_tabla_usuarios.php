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
        Schema::table('usuarios', function (Blueprint $table) {
            // Agregamos el email y lo hacemos único
            $table->string('email')->unique()->after('id_persona');
            
            // Para la confirmación de correo (si es null, no está confirmado)
            $table->timestamp('email_verified_at')->nullable()->after('email');
            
            // Sistema de roles. Por defecto, todos los nuevos serán 'vecino'
            $table->string('rol')->default('vecino')->after('pass'); 
        });
    }

    public function down(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {
            $table->dropColumn(['email', 'email_verified_at', 'rol']);
        });
    }
};
