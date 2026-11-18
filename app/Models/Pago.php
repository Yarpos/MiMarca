<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pago extends Model
{
    protected $fillable = [
        'persona_id',
        'resumen',
        'moneda',
        'forma_pago',
        'banco_pago',
        'subtotal',
        'impuesto',
        'total',
        'fecha_pago'
    ];

    public function persona(){
        return $this->belongsTo(Persona::class);
    }
}
