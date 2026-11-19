<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleReservacion extends Model
{
    protected $fillable = [
        'reservacion_id',
        'producto_id',
        'cantidad',
        'precio_unitario',
        'subtotal'
    ];

    protected function casts(): array
    {
        return [
            'cantidad' => 'integer',
            'precio_unitario' => 'decimal:2',
            'subtotal' => 'decimal:2',
        ];
    }

    public function reservacion(){
        return $this->belongsTo(Reservacion::class);
    }

    public function producto(){
        return $this->belongsTo(Producto::class);
    }
}
