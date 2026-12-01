@extends('layouts.app')
@section('title','Iniciar sesión | Mi Marca')
@section('content')
<section class="py-5" style="background:var(--mm-cream);min-height:65vh"><div class="container py-4"><div class="row justify-content-center"><div class="col-md-7 col-lg-5">
<div class="bg-white rounded-4 shadow-sm p-4 p-md-5">
<div class="text-center mb-4"><span class="eyebrow">Bienvenido de vuelta</span><h1 class="section-title mt-2">Iniciar sesión</h1><p class="text-muted">Ingresa a tu cuenta de Mi Marca.</p></div>
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<form method="POST" action="{{ route('login') }}">@csrf
<div class="mb-3"><label class="form-label">Correo electrónico</label><input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus autocomplete="username"></div>
<div class="mb-3"><label class="form-label">Contraseña</label><input type="password" name="password" class="form-control" required autocomplete="current-password"></div>
<div class="text-end mb-3"><a href="{{ route('password.recovery.request') }}" style="color:var(--mm-primary);font-weight:700">¿Olvidaste tu contraseña?</a></div>
<div class="form-check mb-4"><input class="form-check-input" type="checkbox" name="remember" value="1" id="remember"><label class="form-check-label" for="remember">Recordarme</label></div>
<button class="btn btn-mm w-100">Ingresar</button></form>
<p class="text-center mt-4 mb-0">¿No tienes cuenta? <a href="{{ route('register') }}" style="color:var(--mm-primary);font-weight:700">Regístrate</a></p>
</div></div></div></div></section>
@endsection
