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

    public function reservacion(){
        return $this->belongsTo(Reservacion::class);
    }

    public function producto(){
        return $this->belongsTo(Producto::class);
    }
}
