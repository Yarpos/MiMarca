<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Tablas auditadas y las columnas que se guardan en audit_logs.
     */
    private array $auditTables = [
        'personas' => [
            'id', 'user_id', 'es_empleado', 'es_cliente', 'primer_nombre', 'segundo_nombre',
            'primer_apellido', 'segundo_apellido', 'nacionalidad', 'correo', 'telefono',
            'ciudad', 'departamento', 'direccion', 'activo', 'created_at', 'updated_at', 'deleted_at',
        ],
        'productos' => [
            'id', 'tipo_producto_id', 'nombre', 'descripcion', 'incluye', 'precio', 'imagen',
            'activo', 'created_at', 'updated_at',
        ],
        'reservacions' => [
            'id', 'persona_id', 'tipo_evento', 'cantidad_invitados', 'descripcion', 'ciudad',
            'ubicacion_evento', 'precio_servicio', 'fecha_solicitud', 'fecha_inicio', 'fecha_fin',
            'estado', 'revisado_por', 'fecha_revision', 'motivo_rechazo', 'activo',
            'created_at', 'updated_at',
        ],
        'pagos' => [
            'id', 'reservacion_id', 'forma_pago', 'paypal_order_id', 'paypal_capture_id', 'moneda',
            'tipo_cambio', 'subtotal', 'impuesto', 'total', 'resumen', 'estado', 'fecha_pago',
            'fecha_reembolso', 'created_at', 'updated_at',
        ],
    ];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Triggers de auditoria. El backend debe establecer @mi_marca_user_id por conexion.
        // En ausencia de usuario autenticado, executed_by queda NULL.
        foreach ($this->auditTables as $table => $columns) {
            $old = $this->jsonObject('OLD', $columns);
            $new = $this->jsonObject('NEW', $columns);

            DB::unprepared("
                CREATE TRIGGER `trg_audit_{$table}_insert` AFTER INSERT ON `{$table}` FOR EACH ROW
                BEGIN
                    INSERT INTO `audit_logs` (`table_name`, `action_type`, `old_data`, `new_data`, `executed_by`, `created_at`, `updated_at`)
                    VALUES ('{$table}', 'INSERT', NULL, {$new}, @mi_marca_user_id, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);
                END
            ");

            DB::unprepared("
                CREATE TRIGGER `trg_audit_{$table}_update` AFTER UPDATE ON `{$table}` FOR EACH ROW
                BEGIN
                    INSERT INTO `audit_logs` (`table_name`, `action_type`, `old_data`, `new_data`, `executed_by`, `created_at`, `updated_at`)
                    VALUES ('{$table}', 'UPDATE', {$old}, {$new}, @mi_marca_user_id, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);
                END
            ");

            DB::unprepared("
                CREATE TRIGGER `trg_audit_{$table}_delete` AFTER DELETE ON `{$table}` FOR EACH ROW
                BEGIN
                    INSERT INTO `audit_logs` (`table_name`, `action_type`, `old_data`, `new_data`, `executed_by`, `created_at`, `updated_at`)
                    VALUES ('{$table}', 'DELETE', {$old}, NULL, @mi_marca_user_id, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);
                END
            ");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach (array_keys($this->auditTables) as $table) {
            foreach (['insert', 'update', 'delete'] as $action) {
                DB::unprepared("DROP TRIGGER IF EXISTS `trg_audit_{$table}_{$action}`");
            }
        }
    }

    /**
     * Construye JSON_OBJECT('col', OLD.`col`, ...) para el prefijo dado.
     */
    private function jsonObject(string $prefix, array $columns): string
    {
        $pairs = array_map(fn ($col) => "'{$col}', {$prefix}.`{$col}`", $columns);

        return 'JSON_OBJECT(' . implode(', ', $pairs) . ')';
    }
};
