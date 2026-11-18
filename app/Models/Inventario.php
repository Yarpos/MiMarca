<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventario extends Model
{
    protected $fillable = [
        'cantidad_disponible',
        'stock_minimo',
        'estado'
    ];

    public function productos(){
        return $this->hasMany(Producto::class);
    }

    public function reservaciones(){
        return $this->hasMany(Reservacion::class);
    }

    public function proveedores(){
        return $this->hasMany(Proveedor::class);
    }
}
