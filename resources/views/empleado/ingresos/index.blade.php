@extends('layouts.app')

@section('title', 'Ingresos y ventas | Mi Marca')

@section('content')
<section class="py-5" style="background:var(--mm-cream)">
    <div class="container py-3">
        <span class="eyebrow">Área administrativa</span>
        <h1 class="section-title mt-2">Ingresos y ventas</h1>
        <p class="section-subtitle">Control de pagos confirmados y ventas realizadas por Mi Marca.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <a href="{{ route('empleado.dashboard') }}" class="btn btn-outline-mm">← Volver al panel</a>
            <a href="{{ route('empleado.reservaciones.index') }}" class="btn btn-mm">Administrar reservaciones</a>
        </div>

        <div class="row g-3 mb-4">
            @foreach([
                ['Ingresos acumulados', $ingresosTotales, 'success'],
                ['Ingresos de hoy', $ingresosHoy, 'primary'],
                ['Ventas completadas', $ventasTotales, 'dark'],
                ['Pendiente de cobro', $pendienteCobro, 'warning']
            ] as [$label, $value, $color])
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="service-card h-100">
                        <div class="small text-muted mb-2">{{ $label }}</div>
                        <div class="h3 fw-bold mb-0 text-{{ $color }}">
                            L. {{ number_format((float)$value, 2) }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="service-card mb-4">
            <h2 class="h5 mb-3">Filtrar ingresos por fecha</h2>
            <form method="GET" action="{{ route('empleado.ingresos.index') }}" class="row g-3 align-items-end">
                <div class="col-12 col-md-4">
                    <label for="desde" class="form-label">Desde</label>
                    <input type="date" id="desde" name="desde" class="form-control"
                        value="{{ $validated['desde'] ?? request('desde') }}">
                </div>
                <div class="col-12 col-md-4">
                    <label for="hasta" class="form-label">Hasta</label>
                    <input type="date" id="hasta" name="hasta" class="form-control"
                        value="{{ $validated['hasta'] ?? request('hasta') }}">
                </div>
                <div class="col-12 col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-mm">Aplicar filtro</button>
                    <a href="{{ route('empleado.ingresos.index') }}" class="btn btn-outline-mm">Limpiar</a>
                </div>
            </form>
        </div>

        <div class="service-card mb-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <h2 class="h4 mb-0">Ventas realizadas</h2>
                <div class="fw-bold">
                    Total del período:
                    <span class="text-success">L. {{ number_format((float)$ingresosFiltrados, 2) }}</span>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Pago</th>
                            <th>Reservación</th>
                            <th>Cliente</th>
                            <th>Fecha de pago</th>
                            <th>Forma de pago</th>
                            <th>Importe</th>
                            <th>Ingreso en Lempiras</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($pagos as $pago)
                        @php
                            $reservacion = $pago->reservacion;
                            $totalHnl = (float)$pago->total * (float)($pago->tipo_cambio ?: 1);
                        @endphp
                        <tr>
                            <td>#{{ $pago->id }}</td>
                            <td>
                                <a href="{{ route('empleado.reservaciones.show', $reservacion) }}">
                                    #{{ $reservacion?->id ?? 'N/A' }}
                                </a>
                            </td>
                            <td>{{ $reservacion?->persona?->nombre_completo ?? 'Cliente' }}</td>
                            <td>{{ $pago->fecha_pago?->format('d/m/Y H:i') ?? '—' }}</td>
                            <td>{{ $pago->forma_pago ?? '—' }}</td>
                            <td>{{ $pago->moneda ?? 'HNL' }} {{ number_format((float)$pago->total, 2) }}</td>
                            <td class="fw-bold text-success">L. {{ number_format($totalHnl, 2) }}</td>
                            <td>
                                @if($reservacion)
                                    <a href="{{ route('empleado.reservaciones.show', $reservacion) }}" class="btn btn-sm btn-outline-mm">Ver</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">
                                No hay pagos completados para el período seleccionado.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-3">
                {{ $pagos->links() }}
            </div>
        </div>
    </div>
</section>
@endsection
