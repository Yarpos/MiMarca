@extends('layouts.app')

@section('title', 'Reservación #' . $reservacion->id . ' | Administración')

@section('content')
<section class="py-5" style="background:var(--mm-cream)">
    <div class="container py-3">
        <span class="eyebrow">Administración</span>
        <h1 class="section-title mt-2">Reservación #{{ $reservacion->id }}</h1>
        <p class="section-subtitle">Revisa los datos del cliente y decide sobre la solicitud.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
        @if($errors->any())<div class="alert alert-danger">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="service-card">
                    <div class="d-flex justify-content-between flex-wrap gap-2">
                        <h2 class="h4">{{ $reservacion->tipo_evento }}</h2>
                        <span class="badge text-bg-light border fs-6">{{ ucfirst(str_replace('_', ' ', $reservacion->estado)) }}</span>
                    </div>
                    <div class="row g-3 mt-2">
                        <div class="col-md-6"><span class="text-muted small">Cliente</span><div class="fw-semibold">{{ $reservacion->persona?->nombre_completo }}</div></div>
                        <div class="col-md-6"><span class="text-muted small">Correo</span><div class="fw-semibold">{{ $reservacion->persona?->correo }}</div></div>
                        <div class="col-md-6"><span class="text-muted small">Teléfono</span><div class="fw-semibold">{{ $reservacion->persona?->telefono ?? 'No registrado' }}</div></div>
                        <div class="col-md-6"><span class="text-muted small">Invitados</span><div class="fw-semibold">{{ number_format($reservacion->cantidad_invitados) }}</div></div>
                        <div class="col-md-6"><span class="text-muted small">Ciudad</span><div class="fw-semibold">{{ $reservacion->ciudad }}</div></div>
                        <div class="col-md-6"><span class="text-muted small">Ubicación</span><div class="fw-semibold">{{ $reservacion->ubicacion_evento }}</div></div>
                        <div class="col-md-6"><span class="text-muted small">Inicio</span><div class="fw-semibold">{{ $reservacion->fecha_inicio?->format('d/m/Y H:i') }}</div></div>
                        <div class="col-md-6"><span class="text-muted small">Finalización</span><div class="fw-semibold">{{ $reservacion->fecha_fin?->format('d/m/Y H:i') }}</div></div>
                        <div class="col-12"><span class="text-muted small">Detalles adicionales</span><p class="mb-0">{{ $reservacion->descripcion ?: 'Sin detalles adicionales.' }}</p></div>
                    </div>

                    <hr class="my-4">
                    <h3 class="h5">Productos seleccionados</h3>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead><tr><th>Producto</th><th>Cantidad</th><th>Precio</th><th>Subtotal</th></tr></thead>
                            <tbody>
                            @forelse($reservacion->detalleReservaciones as $detalle)
                                <tr>
                                    <td>{{ $detalle->producto?->nombre ?? 'Producto' }}</td>
                                    <td>{{ $detalle->cantidad }}</td>
                                    <td>L. {{ number_format((float)$detalle->precio_unitario, 2) }}</td>
                                    <td>L. {{ number_format((float)$detalle->subtotal, 2) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted">Sin productos registrados.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="text-end fs-4 fw-bold">Total: L. {{ number_format((float)$reservacion->precio_servicio, 2) }}</div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="service-card">
                    <h3 class="h5">Revisión de solicitud</h3>
                    <p class="small text-muted">Solicitud creada: {{ $reservacion->fecha_solicitud?->format('d/m/Y H:i') }}</p>
                    @if($reservacion->revisor)
                        <p class="small text-muted">Revisada por: {{ $reservacion->revisor->name }}<br>Fecha: {{ $reservacion->fecha_revision?->format('d/m/Y H:i') }}</p>
                    @endif
                    @if($reservacion->motivo_rechazo)
                        <div class="alert alert-danger"><strong>Motivo del rechazo:</strong><br>{{ $reservacion->motivo_rechazo }}</div>
                    @endif

                    @if(in_array($reservacion->estado, [\App\Models\Reservacion::ESTADO_PENDIENTE, \App\Models\Reservacion::ESTADO_PENDIENTE_PAGO], true))
                        <form method="POST" action="{{ route('empleado.reservaciones.aprobar', $reservacion) }}" class="mb-3" onsubmit="return confirm('¿Confirmas que deseas aprobar esta reservación?')">
                            @csrf
                            <button class="btn btn-success w-100">Aprobar reservación</button>
                        </form>
                        <form method="POST" action="{{ route('empleado.reservaciones.rechazar', $reservacion) }}" onsubmit="return confirm('¿Confirmas que deseas rechazar esta reservación?')">
                            @csrf
                            <label class="form-label fw-semibold">Motivo del rechazo</label>
                            <textarea name="motivo_rechazo" class="form-control mb-3" rows="4" required minlength="5" maxlength="2000" placeholder="Explica por qué no puede aprobarse..."></textarea>
                            <button class="btn btn-outline-danger w-100">Rechazar reservación</button>
                        </form>
                    @else
                        <div class="alert alert-secondary">Esta reservación ya fue procesada y no admite otra revisión.</div>
                    @endif

                    <a href="{{ route('empleado.reservaciones.index') }}" class="btn btn-outline-mm w-100 mt-3">Volver al listado</a>
                    <a href="{{ route('empleado.dashboard') }}" class="btn btn-outline-mm w-100 mt-2">Panel administrativo</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
