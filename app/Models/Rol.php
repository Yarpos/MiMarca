<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rol extends Model
{
    protected $fillable = [
        'descripcion'
    ];

    public function usuarioXRoles(){
        return $this->hasMany(UsuarioXRol::class);
    }
}
