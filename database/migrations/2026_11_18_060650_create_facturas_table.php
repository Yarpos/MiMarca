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
        Schema::create('facturas', function (Blueprint $table) {
            $table->id();

            $table->foreignId('persona_id')
                  ->nullable()
                  ->constrained('personas')
                  ->restrictOnDelete();

            $table->text('detalle')->nullable();
            $table->dateTime('fecha_factura', 6)->nullable()->useCurrent();
            $table->decimal('total', 10, 2);
            $table->boolean('activo')->nullable()->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('facturas');
    }
};
