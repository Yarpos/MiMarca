<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UsuarioXRol extends Model
{
    protected $fillable = [
        'rol_id',
        'usuario_id',
        'descripcion'
    ];

    public function rol(){
        return $this->belongsTo(Rol::class);
    }

    public function usuario(){
        return $this->belongsTo(Usuario::class);
    }
}
