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
        Schema::create('historials', function (Blueprint $table) {
            $table->id();

            $table->foreignId('reporte_id')
                  ->nullable()
                  ->constrained('reportes')
                  ->cascadeOnDelete();

            $table->foreignId('tipo_historial_id')
                  ->nullable()
                  ->constrained('tipo_historials')
                  ->restrictOnDelete();

            $table->dateTime('fecha', 6)->nullable()->useCurrent();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('historials');
    }
};
