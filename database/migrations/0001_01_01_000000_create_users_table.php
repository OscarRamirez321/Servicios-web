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
        // Creamos la tabla con el nombre correcto: 'usuarios'
        Schema::create('usuarios', function (Blueprint $table) {
            // --- CAMBIO CLAVE ---
            // Le decimos que la columna de ID principal se llama 'usuario_id'
            $table->id('usuario_id');

            // Añadimos las otras columnas según la base de datos de tu profesor
            $table->string('nombre', 100);
            $table->string('apellido', 100);
            $table->string('email', 100)->unique();
            $table->string('password');
            $table->enum('tipo', ['estudiante', 'docente', 'publico'])->default('publico');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};