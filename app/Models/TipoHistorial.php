<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoHistorial extends Model
{
    protected $fillable = [
        'descripcion'
    ];

    public function historiales(){
        return $this->hasMany(Historial::class);
    }
}
