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
        Schema::create('proveedors', function (Blueprint $table) {
            $table->id();

            $table->foreignId('inventario_id')
                  ->nullable()
                  ->constrained('inventarios')
                  ->restrictOnDelete();

            $table->foreignId('usuario_id')
                  ->nullable()
                  ->constrained('usuarios')
                  ->restrictOnDelete();

            $table->text('nombre_proveedor')->nullable();
            $table->text('email')->nullable();
            $table->text('numero_telefono')->nullable();
            $table->text('correo')->nullable();
            $table->text('ciudad')->nullable();
            $table->text('departamento')->nullable();
            $table->text('direccion')->nullable();
            $table->boolean('activo')->nullable()->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('proveedors');
    }
};
