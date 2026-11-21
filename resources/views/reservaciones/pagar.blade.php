@extends('layouts.app')

@section('title', 'Pago de reservación #' . $reservacion->id . ' | Mi Marca')

@section('content')
<section class="py-5" style="background:var(--mm-cream)">
    <div class="container py-3">
        <span class="eyebrow">Pago seguro</span>
        <h1 class="section-title mt-2">Reservación #{{ $reservacion->id }}</h1>
        <p class="section-subtitle">Confirma el importe antes de continuar a PayPal.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="service-card">
                    <h2 class="h4">{{ $reservacion->tipo_evento }}</h2>
                    <p class="text-muted">Reservación aprobada por Mi Marca.</p>

                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span>Total de la reservación</span>
                        <strong>L. {{ number_format($totalHnl, 2) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span>Tasa de conversión estimada</span>
                        <span>1 USD = L. {{ number_format($rate, 4) }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-3 fs-4">
                        <strong>Total a pagar en PayPal</strong>
                        <strong>${{ number_format($totalUsd, 2) }} USD</strong>
                    </div>

                    <div class="alert alert-info">
                        PayPal procesará el pago en dólares estadounidenses. El monto en lempiras se convierte usando la tasa configurada por Mi Marca.
                    </div>

                    <form method="POST" action="{{ route('pagos.paypal.iniciar', $reservacion) }}">
                        @csrf
                        <button type="submit" class="btn btn-mm w-100">
                            Continuar a PayPal
                        </button>
                    </form>

                    <a href="{{ route('reservaciones.show', $reservacion) }}" class="btn btn-outline-mm w-100 mt-3">
                        Volver a la reservación
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
