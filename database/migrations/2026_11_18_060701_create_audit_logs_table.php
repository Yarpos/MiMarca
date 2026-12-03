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
        // Bitacora. La llenan los triggers de 2026_11_18_061516_create_triggers.php
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->string('table_name', 64)->nullable()->index();
            $table->string('action_type', 10)->nullable();
            $table->jsonb('old_data')->nullable();
            $table->jsonb('new_data')->nullable();
            // users.id que ejecuto la accion. Sin FK a proposito: el registro
            // de auditoria debe conservarse aunque el usuario se elimine.
            $table->unsignedBigInteger('executed_by')->nullable()->index();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
