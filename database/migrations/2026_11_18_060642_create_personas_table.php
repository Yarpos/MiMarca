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
        Schema::create('personas', function (Blueprint $table) {
            $table->id();
            $table->boolean('es_empleado')->nullable()->default(false);
            $table->boolean('es_cliente')->nullable()->default(true);
            $table->text('primer_nombre');
            $table->text('segundo_nombre')->nullable();
            $table->text('primer_apellido');
            $table->text('segundo_apellido')->nullable();
            $table->text('nacionalidad')->nullable();
            $table->string('correo', 320)->unique();
            $table->text('telefono')->nullable();
            $table->text('ciudad')->nullable();
            $table->text('departamento')->nullable();
            $table->text('direccion')->nullable();
            $table->boolean('activo')->nullable()->default(true);

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personas');
    }
};
