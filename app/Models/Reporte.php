<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reporte extends Model
{
    protected $fillable = [
        'tipo_reporte_id',
        'usuario_id',
        'fechas_generadas'
    ];

    public function tipoReporte(){
        return $this->belongsTo(TipoReporte::class);
    }

    public function usuario(){
        return $this->belongsTo(Usuario::class);
    }

    public function historiales(){
        return $this->hasMany(Historial::class);
    }
}
