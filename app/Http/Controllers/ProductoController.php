<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\TipoProducto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductoController extends Controller
{
    public function index(Request $request)
    {
        $q = Producto::with('tipoProducto');

        if ($request->filled('buscar')) {
            $q->where('nombre', 'like', '%' . trim($request->buscar) . '%');
        }

        if ($request->filled('categoria')) {
            $q->where('tipo_producto_id', $request->categoria);
        }

        if ($request->filled('estado')) {
            $q->where('activo', $request->estado === 'activo');
        }

        $productos = $q->latest()->paginate(15)->withQueryString();
        $categorias = TipoProducto::orderBy('descripcion')->get();

        return view('empleado.productos.index', compact('productos', 'categorias'));
    }

    public function create()
    {
        $categorias = TipoProducto::where('activo', true)
            ->orderBy('descripcion')
            ->get();

        return view('empleado.productos.form', compact('categorias'));
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);

        if ($request->hasFile('imagen')) {
            $data['imagen'] = $request->file('imagen')->store('productos', 's3');

            if (!$data['imagen']) {
                return back()->withInput()
                    ->with('error', 'No se pudo guardar la imagen del producto.');
            }
        }

        Producto::create($data);

        return redirect()->route('empleado.productos.index')
            ->with('success', 'Producto creado correctamente.');
    }

    public function edit(Producto $producto)
    {
        $categorias = TipoProducto::orderBy('descripcion')->get();

        return view('empleado.productos.form', compact('producto', 'categorias'));
    }

    public function update(Request $request, Producto $producto)
    {
        $data = $this->validateData($request, $producto);

        if ($request->hasFile('imagen')) {
            $oldImagen = $producto->imagen;

            $newImagen = $request->file('imagen')->store('productos', 's3');

            if (!$newImagen) {
                return back()->withInput()
                    ->with('error', 'No se pudo guardar la nueva imagen.');
            }

            $data['imagen'] = $newImagen;
        }

        $producto->update($data);

        if (isset($newImagen) && $oldImagen) {
            Storage::disk('s3')->delete($oldImagen);
        }

        return redirect()->route('empleado.productos.index')
            ->with('success', 'Producto actualizado.');
    }

    public function destroy(Producto $producto)
    {
        if ($producto->detalleReservaciones()->exists()) {
            $producto->update(['activo' => false]);

            return back()->with(
                'success',
                'Producto desactivado porque tiene reservaciones asociadas.'
            );
        }

        if ($producto->imagen) {
            Storage::disk('s3')->delete($producto->imagen);
        }

        $producto->delete();

        return back()->with('success', 'Producto eliminado.');
    }

    private function validateData(Request $request, ?Producto $producto = null)
    {
        $request->merge([
            'incluye' => array_values(array_filter(
                array_map(
                    'trim',
                    preg_split('/\r?\n/', (string) $request->input('incluye_texto', ''))
                )
            ))
        ]);

        return $request->validate([
            'tipo_producto_id' => ['required', 'exists:tipo_productos,id'],
            'nombre' => [
                'required',
                'string',
                'max:150',
                'unique:productos,nombre' . ($producto ? ',' . $producto->id : '')
            ],
            'descripcion' => ['nullable', 'string'],
            'incluye' => ['nullable', 'array'],
            'incluye.*' => ['nullable', 'string', 'max:255'],
            'precio' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'imagen' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'activo' => ['required', 'boolean']
        ]);
    }
}
