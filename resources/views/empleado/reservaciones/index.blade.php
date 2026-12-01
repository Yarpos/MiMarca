@extends('layouts.app')

@section('title', 'Administrar reservaciones | Mi Marca')

@section('content')
<section class="py-5" style="background:var(--mm-cream)">
    <div class="container py-3">
        <span class="eyebrow">Área administrativa</span>
        <h1 class="section-title mt-2">Reservaciones</h1>
        <p class="section-subtitle">Consulta y administra las solicitudes de todos los clientes.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif

        <form method="GET" class="service-card mb-4">
            <div class="row g-3 align-items-end">
                <div class="col-md-7">
                    <label class="form-label fw-semibold">Buscar</label>
                    <input name="buscar" class="form-control" value="{{ request('buscar') }}" placeholder="Número, cliente, correo, evento o ciudad">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Estado</label>
                    <select name="estado" class="form-select">
                        <option value="">Todos los estados</option>
                        @foreach(\App\Models\Reservacion::ESTADOS as $estado)
                            <option value="{{ $estado }}" @selected(request('estado') === $estado)>{{ ucfirst(str_replace('_', ' ', $estado)) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-grid">
                    <button class="btn btn-mm">Buscar</button>
                </div>
            </div>
        </form>

        <div class="service-card">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Reservación</th>
                            <th>Cliente</th>
                            <th>Evento</th>
                            <th>Fecha</th>
                            <th>Total</th>
                            <th>Estado</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($reservaciones as $reservacion)
                        <tr>
                            <td>#{{ $reservacion->id }}</td>
                            <td>{{ $reservacion->persona?->nombre_completo ?? 'Cliente' }}<div class="small text-muted">{{ $reservacion->persona?->correo }}</div></td>
                            <td>{{ $reservacion->tipo_evento }}</td>
                            <td>{{ $reservacion->fecha_inicio?->format('d/m/Y H:i') }}</td>
                            <td>L. {{ number_format((float)$reservacion->precio_servicio, 2) }}</td>
                            <td><span class="badge text-bg-light border">{{ ucfirst(str_replace('_', ' ', $reservacion->estado)) }}</span></td>
                            <td><a href="{{ route('empleado.reservaciones.show', $reservacion) }}" class="btn btn-sm btn-outline-mm">Detalles</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">No se encontraron reservaciones.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            {{ $reservaciones->links() }}
        </div>
    </div>
</section>
@endsection
