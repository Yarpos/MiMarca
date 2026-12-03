<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Tablas auditadas y columnas que se guardan en audit_logs.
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

    public function up(): void
    {
        // Función genérica: registra solo las columnas indicadas en cada trigger.
        DB::unprepared(<<<'SQL'
            CREATE OR REPLACE FUNCTION mi_marca_audit_trigger()
            RETURNS TRIGGER
            LANGUAGE plpgsql
            AS $function$
            DECLARE
                v_old_data JSONB := NULL;
                v_new_data JSONB := NULL;
                v_executed_by BIGINT := NULL;
            BEGIN
                v_executed_by := NULLIF(current_setting('app.mi_marca_user_id', true), '')::BIGINT;

                IF TG_OP = 'INSERT' THEN
                    SELECT COALESCE(jsonb_object_agg(key, value), '{}'::jsonb)
                    INTO v_new_data
                    FROM jsonb_each(to_jsonb(NEW))
                    WHERE key = ANY (TG_ARGV);
                ELSIF TG_OP = 'UPDATE' THEN
                    SELECT COALESCE(jsonb_object_agg(key, value), '{}'::jsonb)
                    INTO v_old_data
                    FROM jsonb_each(to_jsonb(OLD))
                    WHERE key = ANY (TG_ARGV);

                    SELECT COALESCE(jsonb_object_agg(key, value), '{}'::jsonb)
                    INTO v_new_data
                    FROM jsonb_each(to_jsonb(NEW))
                    WHERE key = ANY (TG_ARGV);
                ELSIF TG_OP = 'DELETE' THEN
                    SELECT COALESCE(jsonb_object_agg(key, value), '{}'::jsonb)
                    INTO v_old_data
                    FROM jsonb_each(to_jsonb(OLD))
                    WHERE key = ANY (TG_ARGV);
                END IF;

                INSERT INTO audit_logs
                    (table_name, action_type, old_data, new_data, executed_by, created_at, updated_at)
                VALUES
                    (TG_TABLE_NAME, TG_OP, v_old_data, v_new_data, v_executed_by, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);

                IF TG_OP = 'DELETE' THEN
                    RETURN OLD;
                END IF;

                RETURN NEW;
            END;
            $function$;
        SQL);

        foreach ($this->auditTables as $table => $columns) {
            $this->dropTableTriggers($table);

            $arguments = implode(', ', array_map(
                fn (string $column) => DB::getPdo()->quote($column),
                $columns
            ));

            foreach (['INSERT', 'UPDATE', 'DELETE'] as $operation) {
                $trigger = 'trg_audit_' . $table . '_' . strtolower($operation);

                DB::unprepared(sprintf(
                    'CREATE TRIGGER %s AFTER %s ON %s FOR EACH ROW EXECUTE FUNCTION mi_marca_audit_trigger(%s)',
                    $this->quoteIdentifier($trigger),
                    $operation,
                    $this->quoteIdentifier($table),
                    $arguments
                ));
            }
        }
    }

    public function down(): void
    {
        foreach (array_keys($this->auditTables) as $table) {
            $this->dropTableTriggers($table);
        }

        DB::unprepared('DROP FUNCTION IF EXISTS mi_marca_audit_trigger()');
    }

    private function dropTableTriggers(string $table): void
    {
        foreach (['insert', 'update', 'delete'] as $action) {
            $trigger = 'trg_audit_' . $table . '_' . $action;
            DB::unprepared(sprintf(
                'DROP TRIGGER IF EXISTS %s ON %s',
                $this->quoteIdentifier($trigger),
                $this->quoteIdentifier($table)
            ));
        }
    }

    private function quoteIdentifier(string $identifier): string
    {
        return '"' . str_replace('"', '""', $identifier) . '"';
    }
};
