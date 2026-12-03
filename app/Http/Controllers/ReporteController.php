<?php

namespace App\Http\Controllers;

use App\Models\Pago;
use App\Models\Reservacion;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReporteController extends Controller
{
    public function index(Request $request)
    {
        $f = $request->validate(['desde' => ['nullable', 'date'], 'hasta' => ['nullable', 'date', 'after_or_equal:desde']]);
        $pagos = Pago::where('estado', Pago::ESTADO_COMPLETADO)->whereNotNull('fecha_pago');
        if ($f['desde'] ?? null) $pagos->whereDate('fecha_pago', '>=', $f['desde']);
        if ($f['hasta'] ?? null) $pagos->whereDate('fecha_pago', '<=', $f['hasta']);
        $ingresos = (clone $pagos)->sum(DB::raw('total * COALESCE(tipo_cambio,1)'));
        $ventas = (clone $pagos)->count();
        $reservas = Reservacion::query();
        if ($f['desde'] ?? null) $reservas->whereDate('created_at', '>=', $f['desde']);
        if ($f['hasta'] ?? null) $reservas->whereDate('created_at', '<=', $f['hasta']);
        $totalReservas = (clone $reservas)->count();
        $porEstado = (clone $reservas)->select('estado', DB::raw('COUNT(*) as total'))->groupBy('estado')->get();
        $topProductos = Producto::withCount(['detalleReservaciones as unidades' => function ($q) use ($f) {
            if ($f['desde'] ?? null) $q->whereDate('created_at', '>=', $f['desde']);
            if ($f['hasta'] ?? null) $q->whereDate('created_at', '<=', $f['hasta']);
        }])->orderByDesc('unidades')->take(10)->get();
        $pagosPorMes = Pago::where('estado', Pago::ESTADO_COMPLETADO)->whereNotNull('fecha_pago')->select(DB::raw("TO_CHAR(fecha_pago, 'YYYY-MM') as mes"), DB::raw('SUM(total * COALESCE(tipo_cambio,1)) as total'))->groupBy('mes')->orderBy('mes')->take(12)->get();
        return view('empleado.reportes.index', compact('ingresos', 'ventas', 'totalReservas', 'porEstado', 'topProductos', 'pagosPorMes', 'f'));
    }
}
