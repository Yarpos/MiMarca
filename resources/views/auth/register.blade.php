@extends('layouts.app')
@section('title','Crear cuenta | Mi Marca')
@section('content')
<section class="py-5" style="background:var(--mm-cream)">
<div class="container py-3"><div class="row justify-content-center"><div class="col-lg-8 col-xl-7">
<div class="bg-white rounded-4 shadow-sm p-4 p-md-5">
<div class="text-center mb-4"><span class="eyebrow">Únete a Mi Marca</span><h1 class="section-title mt-2">Crear cuenta</h1><p class="text-muted">Regístrate para solicitar y administrar tus reservaciones.</p></div>
@if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<form method="POST" action="{{ route('register') }}">@csrf
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Primer nombre *</label><input name="primer_nombre" class="form-control" value="{{ old('primer_nombre') }}" required></div>
<div class="col-md-6"><label class="form-label">Segundo nombre</label><input name="segundo_nombre" class="form-control" value="{{ old('segundo_nombre') }}"></div>
<div class="col-md-6"><label class="form-label">Primer apellido *</label><input name="primer_apellido" class="form-control" value="{{ old('primer_apellido') }}" required></div>
<div class="col-md-6"><label class="form-label">Segundo apellido</label><input name="segundo_apellido" class="form-control" value="{{ old('segundo_apellido') }}"></div>
<div class="col-md-6"><label class="form-label">Correo electrónico *</label><input type="email" name="correo" class="form-control" value="{{ old('correo') }}" required></div>
<div class="col-md-6"><label class="form-label">Teléfono</label><input name="telefono" class="form-control" value="{{ old('telefono') }}"></div>
<div class="col-md-6"><label class="form-label">Ciudad</label><input name="ciudad" class="form-control" value="{{ old('ciudad') }}"></div>
<div class="col-md-6"><label class="form-label">Departamento</label><input name="departamento" class="form-control" value="{{ old('departamento') }}"></div>
<div class="col-12"><label class="form-label">Dirección</label><input name="direccion" class="form-control" value="{{ old('direccion') }}"></div>
<div class="col-md-6"><label class="form-label">Contraseña *</label><input type="password" name="password" class="form-control" minlength="8" required autocomplete="new-password"></div>
<div class="col-md-6"><label class="form-label">Confirmar contraseña *</label><input type="password" name="password_confirmation" class="form-control" minlength="8" required autocomplete="new-password"></div>
<div class="col-12"><div class="form-check"><input class="form-check-input" type="checkbox" name="terminos" value="1" id="terminos" required><label class="form-check-label" for="terminos">Acepto los términos y condiciones *</label></div></div>
<div class="col-12"><button class="btn btn-mm w-100">Crear mi cuenta</button></div>
</div></form>
<p class="text-center mt-4 mb-0">¿Ya tienes cuenta? <a href="{{ route('login') }}" style="color:var(--mm-primary);font-weight:700">Inicia sesión</a></p>
</div></div></div></div></section>
@endsection
