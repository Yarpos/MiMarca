<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservacion extends Model
{
    // Flujo: pendiente_pago -> (pago PayPal) -> pendiente -> aprobada | rechazada
    //        El cliente puede cancelar mientras este en pendiente_pago o pendiente.
    public const ESTADO_PENDIENTE_PAGO = 'pendiente_pago';
    public const ESTADO_PENDIENTE = 'pendiente';
    public const ESTADO_APROBADA = 'aprobada';
    public const ESTADO_RECHAZADA = 'rechazada';
    public const ESTADO_CANCELADA = 'cancelada';

    public const ESTADOS = [
        self::ESTADO_PENDIENTE_PAGO,
        self::ESTADO_PENDIENTE,
        self::ESTADO_APROBADA,
        self::ESTADO_RECHAZADA,
        self::ESTADO_CANCELADA,
    ];

    protected $fillable = [
        'persona_id',
        'tipo_evento',
        'cantidad_invitados',
        'descripcion',
        'ciudad',
        'ubicacion_evento',
        'precio_servicio',
        'fecha_solicitud',
        'fecha_inicio',
        'fecha_fin',
        'estado',
        'revisado_por',
        'fecha_revision',
        'motivo_rechazo',
        'activo'
    ];

    protected function casts(): array
    {
        return [
            'cantidad_invitados' => 'integer',
            'precio_servicio' => 'decimal:2',
            'fecha_solicitud' => 'datetime',
            'fecha_inicio' => 'datetime',
            'fecha_fin' => 'datetime',
            'fecha_revision' => 'datetime',
            'activo' => 'boolean',
        ];
    }

    public function persona(){
        return $this->belongsTo(Persona::class);
    }

    public function revisor(){
        return $this->belongsTo(User::class, 'revisado_por');
    }

    public function detalleReservaciones(){
        return $this->hasMany(DetalleReservacion::class);
    }

    public function productos(){
        return $this->belongsToMany(Producto::class, 'detalle_reservacions')
                    ->withPivot('cantidad', 'precio_unitario', 'subtotal')
                    ->withTimestamps();
    }

    public function pagos(){
        return $this->hasMany(Pago::class);
    }

    public function pagoCompletado(){
        return $this->hasOne(Pago::class)->where('estado', Pago::ESTADO_COMPLETADO)->latestOfMany();
    }

    public function esEditablePorCliente(): bool
    {
        return in_array($this->estado, [self::ESTADO_PENDIENTE_PAGO, self::ESTADO_PENDIENTE], true);
    }
}
