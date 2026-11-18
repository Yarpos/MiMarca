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
        Schema::create('reservacions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('persona_id')
                  ->nullable()
                  ->constrained('personas')
                  ->restrictOnDelete();

            $table->foreignId('inventario_id')
                  ->nullable()
                  ->constrained('inventarios')
                  ->restrictOnDelete();

            $table->text('descripcion');
            $table->text('ciudad')->nullable();
            $table->text('ubicacion_evento')->nullable();
            $table->decimal('precio_servicio', 10, 2);
            $table->dateTime('fecha_solicitud', 6)->nullable()->useCurrent();
            $table->dateTime('fecha_inicio', 6);
            $table->dateTime('fecha_fin', 6);
            $table->string('estado', 50)->nullable()->default('Pending');
            $table->boolean('activo')->nullable()->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservacions');
    }
};
