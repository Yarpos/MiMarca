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
        Schema::create('usuario_x_rols', function (Blueprint $table) {
            $table->id();

            $table->foreignId('rol_id')
                  ->nullable()
                  ->constrained('rols')
                  ->cascadeOnDelete();

            $table->foreignId('usuario_id')
                  ->nullable()
                  ->constrained('usuarios')
                  ->cascadeOnDelete();

            $table->text('descripcion')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuario_x_rols');
    }
};
