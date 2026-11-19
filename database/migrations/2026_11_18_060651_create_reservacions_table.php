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

            // Cliente que solicita
            $table->foreignId('persona_id')
                  ->constrained('personas')
                  ->restrictOnDelete();

            $table->string('tipo_evento', 100);
            $table->unsignedInteger('cantidad_invitados');
            $table->text('descripcion')->nullable();      // Detalles adicionales del evento
            $table->string('ciudad', 100)->nullable();
            $table->string('ubicacion_evento', 255);
            $table->decimal('precio_servicio', 10, 2);    // Total en HNL (suma del detalle)
            $table->dateTime('fecha_solicitud')->useCurrent();
            $table->dateTime('fecha_inicio');
            $table->dateTime('fecha_fin');

            // pendiente_pago | pendiente | aprobada | rechazada | cancelada
            $table->string('estado', 30)->default('pendiente_pago')->index();

            // Revision del empleado
            $table->foreignId('revisado_por')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();
            $table->dateTime('fecha_revision')->nullable();
            $table->text('motivo_rechazo')->nullable();

            $table->boolean('activo')->default(true);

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
