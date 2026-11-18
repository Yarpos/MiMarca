<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Caso extends Model
{
    protected $fillable = [
        'usuario_id',
        'tipo_problema',
        'correo',
        'fecha_creacion',
        'descripcion',
        'estado',
        'activo'
    ];

    public function usuario(){
        return $this->belongsTo(Usuario::class);
    }
}
