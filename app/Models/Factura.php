<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Factura extends Model
{
    protected $fillable = [
        'persona_id',
        'detalle',
        'fecha_factura',
        'total',
        'activo'
    ];

    public function persona(){
        return $this->belongsTo(Persona::class);
    }

    public function detalleFacturas(){
        return $this->hasMany(DetalleFactura::class);
    }
}
