<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pago extends Model
{
    public const ESTADO_PENDIENTE = 'pendiente';
    public const ESTADO_COMPLETADO = 'completado';
    public const ESTADO_REEMBOLSADO = 'reembolsado';
    public const ESTADO_FALLIDO = 'fallido';

    public const ESTADOS = [
        self::ESTADO_PENDIENTE,
        self::ESTADO_COMPLETADO,
        self::ESTADO_REEMBOLSADO,
        self::ESTADO_FALLIDO,
    ];

    protected $fillable = [
        'reservacion_id',
        'forma_pago',
        'paypal_order_id',
        'paypal_capture_id',
        'moneda',
        'tipo_cambio',
        'subtotal',
        'impuesto',
        'total',
        'resumen',
        'estado',
        'fecha_pago',
        'fecha_reembolso'
    ];

    protected function casts(): array
    {
        return [
            'tipo_cambio' => 'decimal:4',
            'subtotal' => 'decimal:2',
            'impuesto' => 'decimal:2',
            'total' => 'decimal:2',
            'fecha_pago' => 'datetime',
            'fecha_reembolso' => 'datetime',
        ];
    }

    public function reservacion(){
        return $this->belongsTo(Reservacion::class);
    }
}
