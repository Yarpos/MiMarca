<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Reservacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReservacionController extends Controller
{
    public function index()
    {
        $persona = auth()->user()->persona;

        abort_unless(
            $persona && $persona->es_cliente && $persona->activo,
            403,
            'Tu cuenta no tiene un perfil de cliente activo.'
        );

        $reservaciones = Reservacion::with(['detalleReservaciones.producto'])
            ->where('persona_id', $persona->id)
            ->latest()
            ->paginate(10);

        return view('reservaciones.index', compact('reservaciones'));
    }

    public function create(Request $request)
    {
        $persona = auth()->user()->persona;

        abort_unless(
            $persona && $persona->es_cliente && $persona->activo,
            403,
            'Tu cuenta no tiene un perfil de cliente activo.'
        );

        $productos = Producto::where('activo', true)
            ->with('tipoProducto')
            ->orderBy('nombre')
            ->get();

        $seleccionInicial = [];

        if ($request->filled('producto')) {
            $producto = Producto::where('activo', true)
                ->find($request->query('producto'));

            if ($producto) {
                $seleccionInicial[$producto->id] = 1;
            }
        }

        return view(
            'reservaciones.create',
            compact('productos', 'seleccionInicial')
        );
    }

    public function store(Request $request)
    {
        $persona = auth()->user()->persona;

        abort_unless(
            $persona && $persona->es_cliente && $persona->activo,
            403,
            'Tu cuenta no tiene un perfil de cliente activo.'
        );

        $validated = $request->validate([
            'tipo_evento' => [
                'required',
                'string',
                'max:100',
            ],

            'cantidad_invitados' => [
                'required',
                'integer',
                'min:1',
                'max:100000',
            ],

            'descripcion' => [
                'nullable',
                'string',
                'max:5000',
            ],

            'ciudad' => [
                'required',
                'string',
                'max:100',
            ],

            'ubicacion_evento' => [
                'required',
                'string',
                'max:255',
            ],

            'fecha_inicio' => [
                'required',
                'date',
                'after:now',
            ],

            'fecha_fin' => [
                'required',
                'date',
                'after:fecha_inicio',
            ],

            'productos' => [
                'required',
                'array',
            ],

            'productos.*.cantidad' => [
                'required',
                'integer',
                'min:0',
                'max:1000',
            ],
        ], [
            'productos.required' => 'Selecciona al menos un paquete o servicio.',
            'fecha_inicio.after' => 'La fecha del evento debe ser futura.',
            'fecha_fin.after' => 'La fecha de finalización debe ser posterior al inicio.',
        ]);

        $productosSeleccionados = collect($validated['productos'])
            ->filter(function ($item) {
                return (int) $item['cantidad'] > 0;
            })
            ->toArray();

        if (empty($productosSeleccionados)) {
            throw ValidationException::withMessages([
                'productos' => 'Selecciona al menos un paquete o servicio.',
            ]);
        }

        $productIds = array_map(
            'intval',
            array_keys($productosSeleccionados)
        );

        $productos = Producto::where('activo', true)
            ->whereIn('id', $productIds)
            ->get()
            ->keyBy('id');

        if ($productos->count() !== count($productIds)) {
            throw ValidationException::withMessages([
                'productos' => 'Uno de los productos seleccionados ya no está disponible. Actualiza la página e intenta nuevamente.',
            ]);
        }

        $total = 0;

        foreach ($productosSeleccionados as $id => $item) {
            $producto = $productos[(int) $id];
            $cantidad = (int) $item['cantidad'];

            $total += (float) $producto->precio * $cantidad;
        }

        $reservacion = DB::transaction(function () use (
            $validated,
            $productosSeleccionados,
            $persona,
            $productos,
            $total
        ) {
            $reservacion = Reservacion::create([
                'persona_id' => $persona->id,
                'tipo_evento' => $validated['tipo_evento'],
                'cantidad_invitados' => $validated['cantidad_invitados'],
                'descripcion' => $validated['descripcion'] ?? null,
                'ciudad' => $validated['ciudad'],
                'ubicacion_evento' => $validated['ubicacion_evento'],
                'precio_servicio' => $total,
                'fecha_solicitud' => now(),
                'fecha_inicio' => $validated['fecha_inicio'],
                'fecha_fin' => $validated['fecha_fin'],
                'estado' => Reservacion::ESTADO_PENDIENTE,
                'activo' => true,
            ]);

            foreach ($productosSeleccionados as $id => $item) {
                $producto = $productos[(int) $id];
                $cantidad = (int) $item['cantidad'];
                $precio = (float) $producto->precio;
                $subtotal = $precio * $cantidad;

                $reservacion->detalleReservaciones()->create([
                    'producto_id' => $producto->id,
                    'cantidad' => $cantidad,
                    'precio_unitario' => $precio,
                    'subtotal' => $subtotal,
                ]);
            }

            return $reservacion;
        });

        return redirect()
            ->route('reservaciones.show', $reservacion)
            ->with(
                'success',
                '¡Tu solicitud de reservación se registró correctamente!'
            );
    }

    public function show(Reservacion $reservacion)
    {
        $persona = auth()->user()->persona;

        if (!$persona || (int) $reservacion->persona_id !== (int) $persona->id) {
            return redirect()
                ->route('reservaciones.index')
                ->with(
                    'error',
                    'No puedes acceder a esta reservación porque no existe o no pertenece a tu cuenta.'
                );
        }

        $reservacion->load([
            'detalleReservaciones.producto',
            'pagos',
        ]);

        return view(
            'reservaciones.show',
            compact('reservacion')
        );
    }

    public function cancel(Reservacion $reservacion)
    {
        $persona = auth()->user()->persona;

        if (!$persona || (int) $reservacion->persona_id !== (int) $persona->id) {
            return redirect()
                ->route('reservaciones.index')
                ->with(
                    'error',
                    'No puedes cancelar esta reservación porque no existe o no pertenece a tu cuenta.'
                );
        }

        if (!$reservacion->esEditablePorCliente()) {
            return back()->with(
                'error',
                'Esta reservación ya no puede cancelarse desde tu cuenta.'
            );
        }

        $reservacion->update([
            'estado' => Reservacion::ESTADO_CANCELADA,
            'activo' => false,
        ]);

        return redirect()
            ->route('reservaciones.show', $reservacion)
            ->with(
                'success',
                'La reservación fue cancelada correctamente.'
            );
    }
}
