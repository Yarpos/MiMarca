@extends('layouts.app')
@section('title','Recuperar contraseña | Mi Marca')
@section('content')
<section class="py-5" style="background:var(--mm-cream);min-height:65vh"><div class="container py-4"><div class="row justify-content-center"><div class="col-md-7 col-lg-5">
<div class="bg-white rounded-4 shadow-sm p-4 p-md-5">
<div class="text-center mb-4"><span class="eyebrow">Seguridad de tu cuenta</span><h1 class="section-title mt-2">Recuperar contraseña</h1><p class="text-muted">Ingresa tu correo registrado y te enviaremos un código de verificación.</p></div>
@if(session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<form method="POST" action="{{ route('password.recovery.request') }}">@csrf
<div class="mb-4"><label class="form-label">Correo electrónico</label><input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus autocomplete="email"></div>
<button class="btn btn-mm w-100">Enviar código de verificación</button></form>
<p class="text-center mt-4 mb-0"><a href="{{ route('login') }}" style="color:var(--mm-primary);font-weight:700">Volver al inicio de sesión</a></p>
</div></div></div></div></section>
@endsection
