@extends('layouts.app')
@section('title','Mi cuenta | Mi Marca')
@section('content')
<section class="py-5" style="background:var(--mm-cream)"><div class="container"><span class="eyebrow">Cuenta personal</span><h1 class="section-title">Mi cuenta</h1><p class="section-subtitle">Consulta y actualiza tu información personal.</p></div></section>
<section class="section"><div class="container"><div class="service-card mx-auto" style="max-width:850px">
@if($persona)
<form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">@csrf @method('PUT')
<div class="row g-4"><div class="col-md-4 text-center">
@if($persona->foto)<img src="{{ Storage::url($persona->foto) }}" alt="Foto de perfil" class="rounded-circle mb-3" style="width:160px;height:160px;object-fit:cover">@else<div class="rounded-circle bg-light d-flex align-items-center justify-content-center mx-auto mb-3" style="width:160px;height:160px;font-size:3rem;color:var(--mm-primary)">{{ strtoupper(substr($persona->primer_nombre,0,1)) }}</div>@endif
<label class="form-label">Foto de perfil</label><input type="file" name="foto" accept="image/*" class="form-control">
</div><div class="col-md-8"><div class="row g-3">
<div class="col-md-6"><label class="form-label">Primer nombre</label><input class="form-control" name="primer_nombre" required value="{{ old('primer_nombre',$persona->primer_nombre) }}"></div>
<div class="col-md-6"><label class="form-label">Segundo nombre</label><input class="form-control" name="segundo_nombre" value="{{ old('segundo_nombre',$persona->segundo_nombre) }}"></div>
<div class="col-md-6"><label class="form-label">Primer apellido</label><input class="form-control" name="primer_apellido" required value="{{ old('primer_apellido',$persona->primer_apellido) }}"></div>
<div class="col-md-6"><label class="form-label">Segundo apellido</label><input class="form-control" name="segundo_apellido" value="{{ old('segundo_apellido',$persona->segundo_apellido) }}"></div>
<div class="col-12"><label class="form-label">Correo electrónico</label><input class="form-control" value="{{ $persona->correo }}" readonly></div>
<div class="col-md-6"><label class="form-label">Teléfono</label><input class="form-control" name="telefono" value="{{ old('telefono',$persona->telefono) }}"></div>
<div class="col-md-6"><label class="form-label">Ciudad</label><input class="form-control" name="ciudad" value="{{ old('ciudad',$persona->ciudad) }}"></div>
<div class="col-md-6"><label class="form-label">Departamento</label><input class="form-control" name="departamento" value="{{ old('departamento',$persona->departamento) }}"></div>
<div class="col-12"><label class="form-label">Dirección</label><textarea class="form-control" name="direccion" rows="2">{{ old('direccion',$persona->direccion) }}</textarea></div>
</div></div></div><div class="d-flex justify-content-end gap-2 mt-4"><a class="btn btn-outline-mm" href="{{ route('home') }}">Inicio</a><button class="btn btn-mm" type="submit">Guardar cambios</button></div></form>
@else<div class="alert alert-warning">No se encontró información personal asociada a tu usuario.</div><a class="btn btn-outline-mm" href="{{ route('home') }}">Inicio</a>@endif
</div></div></section>
@endsection
