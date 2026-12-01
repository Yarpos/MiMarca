@extends('layouts.app')
@section('title','Verificar código | Mi Marca')
@section('content')
<section class="py-5" style="background:var(--mm-cream);min-height:65vh"><div class="container py-4"><div class="row justify-content-center"><div class="col-md-7 col-lg-5">
<div class="bg-white rounded-4 shadow-sm p-4 p-md-5">
<div class="text-center mb-4"><span class="eyebrow">Verificación</span><h1 class="section-title mt-2">Ingresa tu código</h1><p class="text-muted">Escribe el código de 6 dígitos que enviamos a tu correo. Tiene una vigencia de 5 minutos.</p></div>
@if(session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<form method="POST" action="{{ route('password.recovery.verify') }}">@csrf
<div class="mb-4"><label class="form-label">Código de verificación</label><input type="text" name="code" class="form-control text-center" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" minlength="6" placeholder="000000" required autofocus style="font-size:1.5rem;letter-spacing:.5rem"></div>
<button class="btn btn-mm w-100">Verificar código</button></form>
<p class="text-center mt-4 mb-0"><a href="{{ route('password.recovery.request') }}" style="color:var(--mm-primary);font-weight:700">Solicitar otro código</a></p>
</div></div></div></div></section>
@endsection
