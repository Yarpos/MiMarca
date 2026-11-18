<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
    protected $fillable = [
        'inventario_id',
        'usuario_id',
        'nombre_proveedor',
        'email',
        'numero_telefono',
        'correo',
        'ciudad',
        'departamento',
        'direccion',
        'activo'
    ];

    public function inventario(){
        return $this->belongsTo(Inventario::class);
    }

    public function usuario(){
        return $this->belongsTo(Usuario::class);
    }
}
