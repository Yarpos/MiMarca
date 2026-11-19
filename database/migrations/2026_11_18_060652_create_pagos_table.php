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

            $table->foreignId('reservacion_id')
                  ->constrained('reservacions')
                  ->restrictOnDelete();

            $table->string('forma_pago', 30)->default('PayPal');
            $table->string('paypal_order_id', 64)->nullable()->unique();
            $table->string('paypal_capture_id', 64)->nullable();
            $table->char('moneda', 3)->default('USD');          // PayPal no acepta HNL
            $table->decimal('tipo_cambio', 10, 4)->nullable();  // HNL por 1 USD al momento del cobro
            $table->decimal('subtotal', 10, 2);
            $table->decimal('impuesto', 10, 2)->default(0);
            $table->decimal('total', 10, 2);
            $table->text('resumen')->nullable();

            // pendiente | completado | reembolsado | fallido
            $table->string('estado', 30)->default('pendiente')->index();
            $table->dateTime('fecha_pago')->nullable();
            $table->dateTime('fecha_reembolso')->nullable();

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
