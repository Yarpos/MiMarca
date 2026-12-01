<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class CatalogoController extends Controller
{
    public function index()
    {
        $productos = Producto::with('tipoProducto')
            ->where('activo', true)
            ->orderBy('nombre')
            ->get();

        return view('catalogo.index', compact('productos'));
    }

    public function show(Producto $producto)
    {
        abort_unless($producto->activo, 404);

        $producto->load('tipoProducto');

        $relacionados = Producto::with('tipoProducto')
            ->where('activo', true)
            ->where('id', '!=', $producto->id)
            ->where('tipo_producto_id', $producto->tipo_producto_id)
            ->limit(3)
            ->get();

        return view('catalogo.show', compact('producto', 'relacionados'));
    }
}
