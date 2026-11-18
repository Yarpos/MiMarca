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
        Schema::create('productos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('tipo_producto_id')
                  ->nullable()
                  ->constrained('tipo_productos')
                  ->restrictOnDelete();

            $table->foreignId('inventario_id')
                  ->nullable()
                  ->constrained('inventarios')
                  ->restrictOnDelete();

            $table->text('descripcion');
            $table->decimal('precio', 10, 2);
            $table->string('estado', 50)->nullable()->default('Available');
            $table->boolean('activo')->nullable()->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
