<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $fillable = [
        'tipo_producto_id',
        'inventario_id',
        'descripcion',
        'precio',
        'estado',
        'activo'
    ];

    public function tipoProducto(){
        return $this->belongsTo(TipoProducto::class);
    }

    public function inventario(){
        return $this->belongsTo(Inventario::class);
    }

    public function detalleFacturas(){
        return $this->hasMany(DetalleFactura::class);
    }

    public function detalleReservaciones(){
        return $this->hasMany(DetalleReservacion::class);
    }
}
