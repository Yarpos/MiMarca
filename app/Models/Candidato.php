<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Candidato extends Model
{
    protected $fillable = [
        'usuario_id',
        'nombre',
        'apellido',
        'correo',
        'descripcion',
        'estado',
        'activo'
    ];

    public function usuario(){
        return $this->belongsTo(Usuario::class);
    }
}
