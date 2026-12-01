@extends('layouts.app')

@section('title', 'Catálogo | Mi Marca')

@section('content')
<section class="py-5" style="background:var(--mm-cream)">
    <div class="container py-4">
        <span class="eyebrow">Nuestro catálogo</span>
        <h1 class="section-title mt-2">Encuentra la experiencia ideal</h1>
        <p class="section-subtitle mt-3">Explora nuestros servicios y paquetes disponibles. Cada propuesta puede adaptarse a las necesidades de tu evento.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        @if($productos->isEmpty())
            <div class="text-center py-5">
                <h3>No hay productos disponibles por el momento.</h3>
                <p class="text-muted">Estamos preparando nuevas experiencias para vos.</p>
                <a href="{{ route('home') }}" class="btn btn-outline-mm">Volver al inicio</a>
            </div>
        @else
            <div class="row g-4">
                @foreach($productos as $producto)
                    <div class="col-md-6 col-lg-4">
                        <article class="service-card p-0 overflow-hidden">
                            @if($producto->imagen)
                                <img src="{{ Storage::url($producto->imagen) }}" alt="{{ $producto->nombre }}" class="w-100" style="height:240px;object-fit:cover">
                            @else
                                <div class="d-flex align-items-center justify-content-center" style="height:240px;background:linear-gradient(135deg,#f8e7df,#f7f4ef)">
                                    <span style="font-family:'Playfair Display',serif;font-size:2rem;color:var(--mm-primary)">Mi Marca</span>
                                </div>
                            @endif
                            <div class="p-4">
                                @if($producto->tipoProducto)
                                    <span class="eyebrow">{{ $producto->tipoProducto->descripcion }}</span>
                                @endif
                                <h3 class="mt-2">{{ $producto->nombre }}</h3>
                                <p>{{ $producto->descripcion }}</p>
                                <div class="d-flex justify-content-between align-items-center mt-4">
                                    <strong class="fs-5">L. {{ number_format((float)$producto->precio, 2) }}</strong>
                                    <a href="{{ route('catalogo.show', $producto) }}" class="btn btn-mm btn-sm">Ver detalles</a>
                                </div>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
