@extends('layouts.app')

@section('title', $producto->nombre . ' | Mi Marca')

@section('content')
<section class="section">
    <div class="container">
        <a href="{{ route('catalogo.index') }}" class="text-decoration-none mb-4 d-inline-block" style="color:var(--mm-primary)">← Volver al catálogo</a>
        <div class="row g-5 align-items-start">
            <div class="col-lg-6">
                @if($producto->imagen)
                    <img src="{{ Storage::url($producto->imagen) }}" alt="{{ $producto->nombre }}" class="w-100 rounded-4" style="max-height:550px;object-fit:cover">
                @else
                    <div class="rounded-4 d-flex align-items-center justify-content-center" style="min-height:420px;background:linear-gradient(135deg,#f8e7df,#f7f4ef)">
                        <span style="font-family:'Playfair Display',serif;font-size:3rem;color:var(--mm-primary)">Mi Marca</span>
                    </div>
                @endif
            </div>
            <div class="col-lg-6">
                @if($producto->tipoProducto)
                    <span class="eyebrow">{{ $producto->tipoProducto->descripcion }}</span>
                @endif
                <h1 class="section-title mt-2">{{ $producto->nombre }}</h1>
                <div class="fs-3 fw-bold mt-3 mb-4" style="color:var(--mm-primary)">L. {{ number_format((float)$producto->precio, 2) }}</div>
                <p class="text-secondary" style="line-height:1.8">{{ $producto->descripcion }}</p>

                @if($producto->incluye)
                    <h5 class="fw-bold mt-4">Este paquete incluye:</h5>
                    @php
                        $incluye = is_array($producto->incluye) ? $producto->incluye : json_decode($producto->incluye, true);
                    @endphp
                    @if(is_array($incluye))
                        <ul class="list-unstyled mt-3">
                            @foreach($incluye as $item)
                                <li class="mb-2">✓ {{ is_array($item) ? ($item['nombre'] ?? json_encode($item)) : $item }}</li>
                            @endforeach
                        </ul>
                    @else
                        <p>{{ $producto->incluye }}</p>
                    @endif
                @endif

                <div class="mt-4">
                    <a href="{{ route('reservaciones.create', ['producto' => $producto->id]) }}" class="btn btn-mm">Reservar este paquete</a>
                    <p class="small text-muted mt-3">El precio y los detalles pueden ajustarse según las características de tu evento.</p>
                </div>
            </div>
        </div>
    </div>
</section>

@if($relacionados->isNotEmpty())
<section class="section pt-0">
    <div class="container">
        <h2 class="section-title mb-4">También podría interesarte</h2>
        <div class="row g-4">
            @foreach($relacionados as $relacionado)
                <div class="col-md-4">
                    <article class="service-card">
                        <h3>{{ $relacionado->nombre }}</h3>
                        <p>{{ $relacionado->descripcion }}</p>
                        <strong>L. {{ number_format((float)$relacionado->precio, 2) }}</strong>
                        <div class="mt-3"><a href="{{ route('catalogo.show', $relacionado) }}" class="btn btn-outline-mm">Ver producto</a></div>
                    </article>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
