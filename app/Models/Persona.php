<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Persona extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'es_empleado',
        'es_cliente',
        'primer_nombre',
        'segundo_nombre',
        'primer_apellido',
        'segundo_apellido',
        'nacionalidad',
        'correo',
        'telefono',
        'ciudad',
        'departamento',
        'direccion',
        'activo'
    ];

    public function usuarios(){
        return $this->hasMany(Usuario::class);
    }

    public function facturas(){
        return $this->hasMany(Factura::class);
    }

    public function reservaciones(){
        return $this->hasMany(Reservacion::class);
    }

    public function pagos(){
        return $this->hasMany(Pago::class);
    }
}
