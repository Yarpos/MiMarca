@extends('layouts.app')
@section('title','Nueva contraseña | Mi Marca')
@section('content')
<section class="py-5" style="background:var(--mm-cream);min-height:65vh"><div class="container py-4"><div class="row justify-content-center"><div class="col-md-7 col-lg-5">
<div class="bg-white rounded-4 shadow-sm p-4 p-md-5">
<div class="text-center mb-4"><span class="eyebrow">Código verificado</span><h1 class="section-title mt-2">Nueva contraseña</h1><p class="text-muted">Crea una contraseña segura para tu cuenta.</p></div>
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<form method="POST" action="{{ route('password.recovery.reset') }}">@csrf
<div class="mb-3"><label class="form-label">Nueva contraseña</label><input type="password" name="password" class="form-control" required minlength="8" autocomplete="new-password"></div>
<div class="mb-4"><label class="form-label">Confirmar nueva contraseña</label><input type="password" name="password_confirmation" class="form-control" required minlength="8" autocomplete="new-password"></div>
<button class="btn btn-mm w-100">Guardar nueva contraseña</button></form>
</div></div></div></div></section>
@endsection
