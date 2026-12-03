@extends('layouts.app')

@section('title', isset($producto) ? 'Editar producto' : 'Nuevo producto')

@section('content')
<section class="section">
    <div class="container">
        <div class="service-card mx-auto" style="max-width:900px">

            <a href="{{ route('empleado.productos.index') }}"
                class="btn btn-outline-mm mb-3">
                ← Productos
            </a>

            <h1 class="section-title">
                {{ isset($producto) ? 'Editar producto' : 'Nuevo producto' }}
            </h1>

            <form method="POST"
                enctype="multipart/form-data"
                action="{{ isset($producto) ? route('empleado.productos.update', $producto) : route('empleado.productos.store') }}">

                @csrf

                @if(isset($producto))
                @method('PUT')
                @endif

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Nombre *</label>
                        <input
                            class="form-control"
                            name="nombre"
                            required
                            value="{{ old('nombre', $producto->nombre ?? '') }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Categoría *</label>
                        <select class="form-select" name="tipo_producto_id" required>
                            <option value="">Seleccione</option>

                            @foreach($categorias as $c)
                            <option
                                value="{{ $c->id }}"
                                @selected(old('tipo_producto_id', $producto->tipo_producto_id ?? '') == $c->id)>
                                {{ $c->descripcion }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Precio (HNL) *</label>
                        <input
                            class="form-control"
                            type="number"
                            min="0"
                            step=".01"
                            name="precio"
                            required
                            value="{{ old('precio', $producto->precio ?? '') }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Imagen</label>

                        <input
                            class="form-control"
                            type="file"
                            name="imagen"
                            accept="image/jpeg,image/png,image/webp">

                        @if(isset($producto) && $producto->imagen)
                        <img
                            src="{{ Storage::disk('s3')->url($producto->imagen) }}"
                            class="mt-2"
                            style="max-height:100px; max-width:100%; object-fit:contain;"
                            alt="{{ $producto->nombre }}">
                        @endif
                    </div>

                    <div class="col-12">
                        <label class="form-label">Descripción</label>
                        <textarea
                            class="form-control"
                            rows="3"
                            name="descripcion">{{ old('descripcion', $producto->descripcion ?? '') }}</textarea>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Incluye (una línea por elemento)</label>
                        <textarea
                            class="form-control"
                            rows="4"
                            name="incluye_texto">{{ old('incluye_texto', isset($producto) ? implode("\n", $producto->incluye ?? []) : '') }}</textarea>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Estado</label>

                        <select class="form-select" name="activo">
                            <option
                                value="1"
                                @selected(old('activo', $producto->activo ?? true))>
                                Activo
                            </option>

                            <option
                                value="0"
                                @selected(!old('activo', $producto->activo ?? true))>
                                Inactivo
                            </option>
                        </select>
                    </div>

                    <div class="col-12">
                        <button type="submit" class="btn btn-mm">
                            Guardar
                        </button>
                    </div>

                </div>
            </form>

        </div>
    </div>
</section>
@endsection