<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoReporte extends Model
{
    protected $fillable = [
        'descripcion'
    ];

    public function reportes(){
        return $this->hasMany(Reporte::class);
    }
}
