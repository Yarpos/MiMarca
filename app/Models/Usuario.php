<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    protected $fillable = [
        'persona_id',
        'auth_user_id',
        'usuario',
        'activo'
    ];

    public function persona(){
        return $this->belongsTo(Persona::class);
    }

    public function authUser(){
        return $this->belongsTo(AuthUser::class);
    }

    public function reportes(){
        return $this->hasMany(Reporte::class);
    }

    public function candidatos(){
        return $this->hasMany(Candidato::class);
    }

    public function casos(){
        return $this->hasMany(Caso::class);
    }

    public function proveedores(){
        return $this->hasMany(Proveedor::class);
    }

    public function usuarioXRoles(){
        return $this->hasMany(UsuarioXRol::class);
    }
}
