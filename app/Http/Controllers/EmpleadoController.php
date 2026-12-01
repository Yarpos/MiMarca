<?php

namespace App\Http\Controllers;

use App\Models\Reservacion;
use App\Models\Pago;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EmpleadoController extends Controller
{
    public function dashboard()
    {
        return view('empleado.dashboard', [
            'total' => Reservacion::count(),
            'pendientes' => Reservacion::whereIn('estado', [Reservacion::ESTADO_PENDIENTE_PAGO, Reservacion::ESTADO_PENDIENTE])->count(),
            'aprobadas' => Reservacion::where('estado', Reservacion::ESTADO_APROBADA)->count(),
            'rechazadas' => Reservacion::where('estado', Reservacion::ESTADO_RECHAZADA)->count(),
            'canceladas' => Reservacion::where('estado', Reservacion::ESTADO_CANCELADA)->count(),
            'recientes' => Reservacion::with('persona')->latest()->take(8)->get(),
        ]);
    }

    public function index(Request $request)
    {
        $query = Reservacion::with(['persona', 'detalleReservaciones.producto'])->latest();

        if ($request->filled('estado') && in_array($request->estado, Reservacion::ESTADOS, true)) {
            $query->where('estado', $request->estado);
        }

        if ($request->filled('buscar')) {
            $buscar = trim($request->buscar);
            $query->where(function ($q) use ($buscar) {
                if (ctype_digit($buscar)) {
                    $q->where('id', (int) $buscar);
                }
                $q->orWhere('tipo_evento', 'like', "%{$buscar}%")
                    ->orWhere('ciudad', 'like', "%{$buscar}%")
                    ->orWhereHas('persona', function ($persona) use ($buscar) {
                        $persona->where('primer_nombre', 'like', "%{$buscar}%")
                            ->orWhere('primer_apellido', 'like', "%{$buscar}%")
                            ->orWhere('correo', 'like', "%{$buscar}%");
                    });
            });
        }

        $reservaciones = $query->paginate(15)->withQueryString();

        return view('empleado.reservaciones.index', compact('reservaciones'));
    }

    public function show(Reservacion $reservacion)
    {
        $reservacion->load(['persona.user', 'detalleReservaciones.producto', 'pagos', 'revisor']);

        return view('empleado.reservaciones.show', compact('reservacion'));
    }

    public function ingresos(Request $request)
    {
        $validated = $request->validate([
            'desde' => ['nullable', 'date'],
            'hasta' => ['nullable', 'date', 'after_or_equal:desde'],
        ]);

        $query = Pago::with(['reservacion.persona', 'reservacion.detalleReservaciones.producto'])
            ->where('estado', Pago::ESTADO_COMPLETADO)
            ->whereNotNull('fecha_pago')
            ->latest('fecha_pago');

        if (!empty($validated['desde'])) {
            $query->whereDate('fecha_pago', '>=', $validated['desde']);
        }

        if (!empty($validated['hasta'])) {
            $query->whereDate('fecha_pago', '<=', $validated['hasta']);
        }

        $pagos = $query->paginate(15)->withQueryString();
        $ingresosFiltrados = (clone $query)->sum(DB::raw('total * COALESCE(tipo_cambio, 1)'));

        $ingresosTotales = Pago::where('estado', Pago::ESTADO_COMPLETADO)
            ->sum(DB::raw('total * COALESCE(tipo_cambio, 1)'));
        $ingresosHoy = Pago::where('estado', Pago::ESTADO_COMPLETADO)
            ->whereDate('fecha_pago', today())
            ->sum(DB::raw('total * COALESCE(tipo_cambio, 1)'));
        $ventasTotales = Pago::where('estado', Pago::ESTADO_COMPLETADO)->count();
        $pendienteCobro = Reservacion::where('estado', Reservacion::ESTADO_APROBADA)
            ->whereDoesntHave('pagoCompletado')->sum('precio_servicio');

        return view('empleado.ingresos.index', compact(
            'pagos', 'ingresosFiltrados', 'ingresosTotales', 'ingresosHoy',
            'ventasTotales', 'pendienteCobro', 'validated'
        ));
    }

    public function aprobar(Reservacion $reservacion)
    {
        if (!in_array($reservacion->estado, [Reservacion::ESTADO_PENDIENTE, Reservacion::ESTADO_PENDIENTE_PAGO], true)) {
            return back()->with('error', 'Esta reservación no puede aprobarse porque su estado actual es '.$reservacion->estado.'.');
        }

        $reservacion->update([
            'estado' => Reservacion::ESTADO_APROBADA,
            'revisado_por' => Auth::id(),
            'fecha_revision' => now(),
            'motivo_rechazo' => null,
            'activo' => true,
        ]);

        return redirect()->route('empleado.reservaciones.show', $reservacion)
            ->with('success', 'La reservación fue aprobada correctamente.');
    }

    public function rechazar(Request $request, Reservacion $reservacion)
    {
        if (!in_array($reservacion->estado, [Reservacion::ESTADO_PENDIENTE, Reservacion::ESTADO_PENDIENTE_PAGO], true)) {
            return back()->with('error', 'Esta reservación no puede rechazarse porque su estado actual es '.$reservacion->estado.'.');
        }

        $validated = $request->validate([
            'motivo_rechazo' => ['required', 'string', 'min:5', 'max:2000'],
        ], [
            'motivo_rechazo.required' => 'Debes indicar el motivo del rechazo.',
            'motivo_rechazo.min' => 'El motivo debe contener al menos 5 caracteres.',
        ]);

        $reservacion->update([
            'estado' => Reservacion::ESTADO_RECHAZADA,
            'revisado_por' => Auth::id(),
            'fecha_revision' => now(),
            'motivo_rechazo' => $validated['motivo_rechazo'],
            'activo' => false,
        ]);

        return redirect()->route('empleado.reservaciones.show', $reservacion)
            ->with('success', 'La reservación fue rechazada.');
    }
}
