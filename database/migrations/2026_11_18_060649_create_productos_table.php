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
        // Paquetes / servicios que el cliente puede reservar.
        Schema::create('productos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('tipo_producto_id')
                  ->nullable()
                  ->constrained('tipo_productos')
                  ->restrictOnDelete();

            $table->string('nombre', 150)->unique();
            $table->text('descripcion')->nullable();
            $table->json('incluye')->nullable();          // ["Decorador x1", "Plano del evento 3D", ...]
            $table->decimal('precio', 10, 2);             // En lempiras (HNL)
            $table->string('imagen', 255)->nullable();    // Ruta en storage
            $table->boolean('activo')->default(true);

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
