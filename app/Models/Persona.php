<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Persona extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'es_empleado',
        'es_cliente',
        'primer_nombre',
        'segundo_nombre',
        'primer_apellido',
        'segundo_apellido',
        'nacionalidad',
        'correo',
        'telefono',
        'ciudad',
        'departamento',
        'direccion',
        'foto',
        'activo'
    ];

    protected function casts(): array
    {
        return [
            'es_empleado' => 'boolean',
            'es_cliente' => 'boolean',
            'activo' => 'boolean',
        ];
    }

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function reservaciones(){
        return $this->hasMany(Reservacion::class);
    }

    public function pagos(){
        return $this->hasManyThrough(Pago::class, Reservacion::class);
    }

    public function getNombreCompletoAttribute(): string
    {
        return trim("{$this->primer_nombre} {$this->primer_apellido}");
    }
}
