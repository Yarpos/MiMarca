@extends('layouts.app')

@section('title', 'Reservación #' . $reservacion->id . ' | Mi Marca')

@section('content')

{{-- Encabezado --}}
<section class="py-5" style="background: var(--mm-cream)">
    <div class="container py-3">
        <span class="eyebrow">Solicitud registrada</span>

        <h1 class="section-title mt-2">
            Reservación #{{ $reservacion->id }}
        </h1>

        <p class="section-subtitle">
            Revisa la información de tu solicitud.
        </p>
    </div>
</section>

{{-- Contenido --}}
<section class="section">
    <div class="container">

        <div class="row g-4">

            {{-- Información de la reservación --}}
            <div class="col-lg-8">

                <div class="service-card">

                    <div class="d-flex justify-content-between flex-wrap gap-2">

                        <h2 class="h4">
                            {{ $reservacion->tipo_evento }}
                        </h2>

                        <span class="badge rounded-pill text-bg-light border fs-6">
                            {{ ucfirst(str_replace('_', ' ', $reservacion->estado)) }}
                        </span>

                    </div>

                    <div class="row g-3 mt-2">

                        <div class="col-md-6">
                            <span class="text-muted small">
                                Fecha de inicio
                            </span>

                            <div class="fw-semibold">
                                {{ $reservacion->fecha_inicio->format('d/m/Y H:i') }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <span class="text-muted small">
                                Fecha de finalización
                            </span>

                            <div class="fw-semibold">
                                {{ $reservacion->fecha_fin->format('d/m/Y H:i') }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <span class="text-muted small">
                                Invitados
                            </span>

                            <div class="fw-semibold">
                                {{ number_format($reservacion->cantidad_invitados) }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <span class="text-muted small">
                                Ciudad
                            </span>

                            <div class="fw-semibold">
                                {{ $reservacion->ciudad }}
                            </div>
                        </div>

                        <div class="col-12">
                            <span class="text-muted small">
                                Ubicación del evento
                            </span>

                            <div class="fw-semibold">
                                {{ $reservacion->ubicacion_evento }}
                            </div>
                        </div>

                        {{-- Detalles adicionales --}}
                        @if($reservacion->descripcion)

                        <div class="col-12">

                            <span class="text-muted small">
                                Detalles adicionales
                            </span>

                            <p class="mb-0">
                                {{ $reservacion->descripcion }}
                            </p>

                        </div>

                        @endif

                    </div>

                    <hr class="my-4">

                    {{-- Productos seleccionados --}}
                    <h3 class="h5">
                        Productos seleccionados
                    </h3>

                    <div class="table-responsive">

                        <table class="table align-middle">

                            <thead>
                                <tr>
                                    <th>Producto</th>
                                    <th>Cantidad</th>
                                    <th>Precio</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($reservacion->detalleReservaciones as $detalle)

                                <tr>

                                    <td>
                                        {{ $detalle->producto->nombre ?? 'Producto' }}
                                    </td>

                                    <td>
                                        {{ $detalle->cantidad }}
                                    </td>

                                    <td>
                                        L.
                                        {{ number_format((float) $detalle->precio_unitario, 2) }}
                                    </td>

                                    <td>
                                        L.
                                        {{ number_format((float) $detalle->subtotal, 2) }}
                                    </td>

                                </tr>

                                @empty

                                <tr>
                                    <td colspan="4" class="text-center text-muted">
                                        No hay productos asociados a esta reservación.
                                    </td>
                                </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    {{-- Total --}}
                    <div class="text-end fs-4 fw-bold">
                        Total:
                        L. {{ number_format((float) $reservacion->precio_servicio, 2) }}
                    </div>

                </div>

            </div>

            {{-- Estado y acciones --}}
            <div class="col-lg-4">

                <div class="service-card">

                    <h3 class="h5">
                        Estado de la solicitud
                    </h3>
                    <p class="text-muted">

                        @if($reservacion->estado === 'cancelada')

                        Esta reservación ha sido cancelada.
                        Ya no se encuentra pendiente de revisión ni confirmación.

                        @elseif($reservacion->estado === 'aprobada')

                        ¡Tu reservación ha sido aprobada!
                        El equipo de Mi Marca ha confirmado tu solicitud.

                        @elseif($reservacion->estado === 'rechazada')

                        Esta solicitud no fue aprobada por el equipo de Mi Marca.

                        @else

                        Tu solicitud está registrada.
                        El equipo de Mi Marca revisará los detalles y se comunicará contigo.

                        @endif

                    </p>

                    <div class="small text-muted">
                        Solicitud creada
                    </div>

                    <strong>
                        {{ $reservacion->fecha_solicitud->format('d/m/Y H:i') }}
                    </strong>

                    {{-- Pago PayPal --}}
                    @if($reservacion->estado === 'aprobada')
                        @if($reservacion->pagoCompletado)
                            <div class="alert alert-success mt-3">
                                <strong>Pago completado</strong><br>
                                Registrado el {{ $reservacion->pagoCompletado->fecha_pago?->format('d/m/Y H:i') }}.<br>
                                Total: L. {{ number_format((float) $reservacion->precio_servicio, 2) }}
                            </div>
                        @else
                            <div class="alert alert-info mt-3">
                                <strong>Pago habilitado</strong><br>
                                Tu reservación fue aprobada. Ya puedes realizar el pago seguro mediante PayPal.
                            </div>
                            <a href="{{ route('pagos.checkout', $reservacion) }}" class="btn btn-mm w-100 mt-2">
                                Pagar con PayPal
                            </a>
                        @endif
                    @elseif($reservacion->estado === 'pendiente')
                        <div class="alert alert-warning mt-3">
                            El pago estará disponible cuando el equipo de Mi Marca apruebe tu reservación.
                        </div>
                    @elseif(in_array($reservacion->estado, ['rechazada', 'cancelada']))
                        <div class="alert alert-secondary mt-3">
                            Esta reservación no está habilitada para realizar pagos.
                        </div>
                    @endif

                    {{-- Motivo de rechazo --}}
                    @if($reservacion->motivo_rechazo)

                    <div class="alert alert-danger mt-3">

                        <strong>Motivo:</strong>

                        {{ $reservacion->motivo_rechazo }}

                    </div>

                    @endif

                    {{-- Cancelación --}}
                    @if($reservacion->esEditablePorCliente())

                    <form
                        method="POST"
                        action="{{ route('reservaciones.cancel', $reservacion) }}"
                        class="mt-4"
                        onsubmit="return confirm('¿Seguro que deseas cancelar esta reservación?')">

                        @csrf

                        <button
                            type="submit"
                            class="btn btn-outline-danger w-100">
                            Cancelar reservación
                        </button>

                    </form>

                    @endif

                    {{-- Navegación --}}
                    <a
                        href="{{ route('reservaciones.index') }}"
                        class="btn btn-outline-mm w-100 mt-3">
                        Mis reservaciones
                    </a>

                    <a
                        href="{{ route('catalogo.index') }}"
                        class="btn btn-mm w-100 mt-3">
                        Volver al catálogo
                    </a>

                </div>

            </div>

        </div>

    </div>
</section>

@endsection