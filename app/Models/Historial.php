<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Historial extends Model
{
    protected $fillable = [
        'reporte_id',
        'tipo_historial_id',
        'fecha'
    ];

    public function reporte(){
        return $this->belongsTo(Reporte::class);
    }

    public function tipoHistorial(){
        return $this->belongsTo(TipoHistorial::class);
    }
}
