<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $fillable = [
        'tipo_producto_id',
        'nombre',
        'descripcion',
        'incluye',
        'precio',
        'imagen',
        'activo'
    ];

    protected function casts(): array
    {
        return [
            'incluye' => 'array',
            'precio' => 'decimal:2',
            'activo' => 'boolean',
        ];
    }

    public function tipoProducto(){
        return $this->belongsTo(TipoProducto::class);
    }

    public function detalleReservaciones(){
        return $this->hasMany(DetalleReservacion::class);
    }
}
