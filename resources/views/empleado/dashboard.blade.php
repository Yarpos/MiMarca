@extends('layouts.app')

@section('title', 'Panel de empleado | Mi Marca')

@section('content')
<section class="py-5" style="background:var(--mm-cream)">
    <div class="container py-3">
        <span class="eyebrow">Área administrativa</span>
        <h1 class="section-title mt-2">Panel de empleado</h1>
        <p class="section-subtitle">Resumen general de las solicitudes de reservación de Mi Marca.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="row g-3 mb-4">
            @foreach([
                ['Total de reservaciones', $total, 'primary'],
                ['Pendientes', $pendientes, 'warning'],
                ['Aprobadas', $aprobadas, 'success'],
                ['Rechazadas', $rechazadas, 'danger'],
                ['Canceladas', $canceladas, 'secondary']
            ] as [$label, $value, $color])
                <div class="col-6 col-lg">
                    <div class="service-card text-center">
                        <div class="small text-muted">{{ $label }}</div>
                        <div class="display-5 fw-bold text-{{ $color }}">{{ $value }}</div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <h2 class="h4 mb-0">Reservaciones recientes</h2>
            <a href="{{ route('empleado.reservaciones.index') }}" class="btn btn-mm">Administrar reservaciones</a>
            <a href="{{ route('empleado.ingresos.index') }}" class="btn btn-outline-mm">Ingresos y ventas</a>
            <a href="{{ route('empleado.clientes.index') }}" class="btn btn-outline-mm">Clientes</a>
            <a href="{{ route('empleado.productos.index') }}" class="btn btn-outline-mm">Productos</a>
            <a href="{{ route('empleado.reportes.index') }}" class="btn btn-outline-mm">Reportes</a>
        </div>

        <div class="service-card">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Cliente</th>
                            <th>Evento</th>
                            <th>Fecha</th>
                            <th>Estado</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($recientes as $reservacion)
                        <tr>
                            <td>{{ $reservacion->id }}</td>
                            <td>{{ $reservacion->persona?->nombre_completo ?? 'Cliente' }}</td>
                            <td>{{ $reservacion->tipo_evento }}</td>
                            <td>{{ $reservacion->fecha_inicio?->format('d/m/Y H:i') }}</td>
                            <td><span class="badge text-bg-light border">{{ ucfirst(str_replace('_', ' ', $reservacion->estado)) }}</span></td>
                            <td><a href="{{ route('empleado.reservaciones.show', $reservacion) }}" class="btn btn-sm btn-outline-mm">Ver</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Todavía no hay reservaciones.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
@endsection
