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
        Schema::create('pagos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('persona_id')
                  ->nullable()
                  ->constrained('personas')
                  ->restrictOnDelete();

            $table->text('resumen')->nullable();
            $table->string('moneda', 10)->nullable()->default('HNL');
            $table->text('forma_pago')->nullable();
            $table->text('banco_pago')->nullable();
            $table->decimal('subtotal', 10, 2);
            $table->decimal('impuesto', 10, 2);
            $table->decimal('total', 10, 2);
            $table->dateTime('fecha_pago', 6)->nullable()->useCurrent();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pagos');
    }
};
