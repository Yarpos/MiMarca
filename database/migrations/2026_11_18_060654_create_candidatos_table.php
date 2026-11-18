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
        Schema::create('candidatos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('usuario_id')
                  ->nullable()
                  ->constrained('usuarios')
                  ->restrictOnDelete();

            $table->text('nombre')->nullable();
            $table->text('apellido')->nullable();
            $table->text('correo')->nullable();
            $table->text('descripcion')->nullable();
            $table->string('estado', 50)->nullable()->default('Pendiente');
            $table->boolean('activo')->nullable()->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('candidatos');
    }
};
