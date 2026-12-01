@extends('layouts.app')
@section('title', 'Solicitar reservación | Mi Marca')
@section('content')
<section class="py-5" style="background:var(--mm-cream)">
    <div class="container py-3"><span class="eyebrow">Reserva tu experiencia</span>
        <h1 class="section-title mt-2">Solicitar reservación</h1>
        <p class="section-subtitle">Cuéntanos sobre tu evento y selecciona los paquetes o servicios que deseas.</p>
    </div>
</section>
<section class="section">
    <div class="container">
        <form method="POST" action="{{ route('reservaciones.store') }}">@csrf
            @if($errors->any())<div class="alert alert-danger"><strong>Revisa los datos del formulario:</strong>
                <ul class="mb-0 mt-2">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>@endif
            <div class="row g-4">
                <div class="col-lg-7">
                    <div class="service-card">
                        <h2 class="h4 mb-4">Información del evento</h2>
                        <div class="row g-3">
                            <div class="col-md-6"><label class="form-label fw-semibold">Tipo de evento *</label><input name="tipo_evento" class="form-control" required maxlength="100" value="{{ old('tipo_evento') }}" placeholder="Boda, cumpleaños, activación..." /></div>
                            <div class="col-md-6"><label class="form-label fw-semibold">Cantidad de invitados *</label><input type="number" min="1" max="100000" name="cantidad_invitados" class="form-control" required value="{{ old('cantidad_invitados') }}" /></div>
                            <div class="col-md-6"><label class="form-label fw-semibold">Ciudad *</label><input name="ciudad" class="form-control" required maxlength="100" value="{{ old('ciudad', auth()->user()->persona->ciudad ?? '') }}" /></div>
                            <div class="col-md-6"><label class="form-label fw-semibold">Ubicación del evento *</label><input name="ubicacion_evento" class="form-control" required maxlength="255" value="{{ old('ubicacion_evento') }}" placeholder="Dirección o lugar" /></div>
                            <div class="col-md-6"><label class="form-label fw-semibold">Fecha y hora de inicio *</label><input type="datetime-local" name="fecha_inicio" class="form-control" required value="{{ old('fecha_inicio') }}" /></div>
                            <div class="col-md-6"><label class="form-label fw-semibold">Fecha y hora de finalización *</label><input type="datetime-local" name="fecha_fin" class="form-control" required value="{{ old('fecha_fin') }}" /></div>
                            <div class="col-12"><label class="form-label fw-semibold">Detalles adicionales</label><textarea name="descripcion" rows="4" maxlength="5000" class="form-control" placeholder="Cuéntanos sobre temática, colores, necesidades especiales...">{{ old('descripcion') }}</textarea></div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="service-card">
                        <h2 class="h4 mb-3">Paquetes y servicios *</h2>
                        <p class="text-muted small">Selecciona los productos que deseas incluir. El precio se calcula automáticamente.</p>
                        @if($productos->isEmpty())<p>No hay productos disponibles actualmente.</p>@else
                        <div class="d-flex flex-column gap-3">@foreach($productos as $producto)<div class="border rounded-3 p-3">
                                <div class="d-flex justify-content-between gap-2">
                                    <div><strong>{{ $producto->nombre }}</strong>@if($producto->tipoProducto)<div class="small text-muted">{{ $producto->tipoProducto->descripcion }}</div>@endif<div class="fw-semibold mt-1">L. {{ number_format((float)$producto->precio,2) }}</div>
                                    </div>
                                    <div class="text-end"><label class="small text-muted">Cantidad</label><input type="number" min="0" max="1000" name="productos[{{ $producto->id }}][cantidad]" class="form-control producto-cantidad" style="width:90px" value="{{ old('productos.'.$producto->id.'.cantidad', $seleccionInicial[$producto->id] ?? 0) }}" data-precio="{{ $producto->precio }}"></div>
                                </div>
                            </div>@endforeach</div>
                        <div class="border-top mt-4 pt-3 d-flex justify-content-between align-items-center"><strong>Total estimado</strong><strong class="fs-4" style="color:var(--mm-primary)" id="total">L. 0.00</strong></div>
                        <p class="small text-muted mt-2">El precio se registra en tu solicitud y puede ser revisado por el equipo de Mi Marca.</p>
                        @endif
                        <div class="d-grid mt-4"><button type="submit" class="btn btn-mm btn-lg" @if($productos->isEmpty()) disabled @endif>Enviar solicitud</button></div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>
@endsection
@push('scripts')<script>
    function calcularTotal() {
        let total = 0;
        document.querySelectorAll('.producto-cantidad').forEach(input => {
            const cantidad = parseInt(input.value || 0);
            const precio = parseFloat(input.dataset.precio || 0);
            if (cantidad > 0) total += cantidad * precio;
        });
        const target = document.getElementById('total');
        if (target) target.textContent = 'L. ' + total.toLocaleString('es-HN', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }
    document.querySelectorAll('.producto-cantidad').forEach(input => input.addEventListener('input', calcularTotal));
    calcularTotal();
</script>@endpush