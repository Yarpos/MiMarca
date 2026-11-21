@extends('layouts.app')

@section('title', 'Mis reservaciones | Mi Marca')

@section('content')

<section class="py-5" style="background:var(--mm-cream)">
    <div class="container py-3">
        <span class="eyebrow">Mi cuenta</span>

        <h1 class="section-title mt-2">
            Mis reservaciones
        </h1>

        <p class="section-subtitle">
            Consulta tus solicitudes y el estado de cada evento.
        </p>
    </div>
</section>

<section class="section">
    <div class="container">

        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <strong>Acceso denegado.</strong>
            {{ session('error') }}

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Cerrar">
            </button>
        </div>
        @endif

        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            {{ session('success') }}

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Cerrar">
            </button>
        </div>
        @endif

        @if($reservaciones->isEmpty())

        <div class="text-center py-5">
            <h3>Aún no tienes reservaciones</h3>

            <p class="text-muted">
                Explora nuestro catálogo y encuentra la experiencia ideal para tu evento.
            </p>

            <a href="{{ route('catalogo.index') }}" class="btn btn-mm">
                Explorar catálogo
            </a>
        </div>

        @else

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="h4 mb-0">
                Tus solicitudes
            </h2>

            <a href="{{ route('catalogo.index') }}" class="btn btn-outline-mm">
                Nueva reservación
            </a>
        </div>

        <div class="row g-3">

            @foreach($reservaciones as $reservacion)

            @php
            $estado = strtolower($reservacion->estado);

            $estadoTexto = match($estado) {
            'pendiente' => 'Pendiente',
            'pendiente_pago' => 'Pendiente de pago',
            'aprobada' => 'Aprobada',
            'rechazada' => 'Rechazada',
            'cancelada' => 'Cancelada',
            default => ucfirst(str_replace('_', ' ', $estado)),
            };

            $estadoClase = match($estado) {
            'pendiente', 'pendiente_pago' => 'bg-warning-subtle text-warning-emphasis border-warning-subtle',
            'aprobada' => 'bg-success-subtle text-success-emphasis border-success-subtle',
            'rechazada' => 'bg-danger-subtle text-danger-emphasis border-danger-subtle',
            'cancelada' => 'bg-secondary-subtle text-secondary-emphasis border-secondary-subtle',
            default => 'bg-light text-dark border',
            };

            $estadoIcono = match($estado) {
            'pendiente', 'pendiente_pago' => '⏳',
            'aprobada' => '✓',
            'rechazada' => '✕',
            'cancelada' => '⊘',
            default => '',
            };
            @endphp

            <div class="col-12">

                <article class="service-card">

                    <div class="d-flex flex-column flex-md-row justify-content-between gap-3">

                        <div>

                            <span class="text-muted small">
                                Reservación #{{ $reservacion->id }}
                            </span>

                            <h3 class="mt-2 mb-1">
                                {{ $reservacion->tipo_evento }}
                            </h3>

                            <p class="text-muted mb-2">
                                {{ $reservacion->fecha_inicio->format('d/m/Y H:i') }}
                                —
                                {{ $reservacion->fecha_fin->format('d/m/Y H:i') }}
                            </p>

                            <span class="badge rounded-pill border {{ $estadoClase }}">
                                {{ $estadoIcono }}
                                {{ $estadoTexto }}
                            </span>

                            <div class="small mt-2">
                                @if($reservacion->pagos->contains('estado', 'completado'))
                                    <span class="text-success fw-semibold">Pago completado</span>
                                @elseif($estado === 'aprobada')
                                    <span class="text-success fw-semibold">Pago habilitado</span>
                                @endif
                            </div>

                            <div class="small mt-2">

                                @if($estado === 'pendiente' || $estado === 'pendiente_pago')

                                <span class="text-muted">
                                    Tu solicitud está pendiente de revisión por el equipo de Mi Marca.
                                </span>

                                @elseif($estado === 'aprobada')

                                <span class="text-success">
                                    Tu reservación ha sido confirmada.
                                </span>

                                @elseif($estado === 'rechazada')

                                <span class="text-danger">
                                    Esta solicitud no fue aprobada.
                                </span>

                                @elseif($estado === 'cancelada')

                                <span class="text-muted">
                                    Esta reservación fue cancelada y ya no está pendiente de confirmación.
                                </span>

                                @endif

                            </div>

                        </div>

                        <div class="text-md-end">

                            <strong class="fs-4">
                                L. {{ number_format((float)$reservacion->precio_servicio, 2) }}
                            </strong>

                            <div class="mt-3">

                                <a
                                    href="{{ route('reservaciones.show', $reservacion) }}"
                                    class="btn btn-mm">

                                    Ver detalles

                                </a>

                            </div>

                        </div>

                    </div>

                </article>

            </div>

            @endforeach

        </div>

        <div class="mt-4">
            {{ $reservaciones->links() }}
        </div>

        @endif

    </div>
</section>

@endsection