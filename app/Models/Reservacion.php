<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservacion extends Model
{
    protected $fillable = [
        'persona_id',
        'inventario_id',
        'descripcion',
        'ciudad',
        'ubicacion_evento',
        'precio_servicio',
        'fecha_solicitud',
        'fecha_inicio',
        'fecha_fin',
        'estado',
        'activo'
    ];

    public function persona(){
        return $this->belongsTo(Persona::class);
    }

    public function inventario(){
        return $this->belongsTo(Inventario::class);
    }

    public function detalleReservaciones(){
        return $this->hasMany(DetalleReservacion::class);
    }
}
