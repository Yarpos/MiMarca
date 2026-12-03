@extends('layouts.app')
@section('title','Mi cuenta | Mi Marca')
@section('content')
<section class="section" style="background:var(--mm-cream);min-height:65vh">
    <div class="container">
        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        <div class="bg-white rounded-4 shadow-sm p-4 p-md-5"><span class="eyebrow">Área personal</span>
            <h1 class="section-title mt-2">¡Hola, {{ $persona?->primer_nombre ?? $user->name }}!</h1>
            <p class="text-muted">Has iniciado sesión correctamente en Mi Marca.</p>
            <hr class="my-4">
            <div class="row g-4">
                <div class="col-md-6">
                    <h5>Datos de tu cuenta</h5>
                    <p><strong>Nombre:</strong> {{ $user->name }}</p>
                    <p><strong>Correo:</strong> {{ $user->email }}</p>
                    <p><strong>Rol:</strong> {{ $user->hasRole('empleado') ? 'Empleado' : ($user->hasRole('cliente') ? 'Cliente' : 'Usuario') }}</p>
                </div>
                <div class="col-md-6">
                    <h5>Próximamente</h5>
                    <p class="text-muted">En las siguientes fases podrás administrar tu perfil, crear reservaciones, consultar su estado y realizar pagos.</p><a href="{{ route('catalogo.index') }}" class="btn btn-outline-mm">Explorar catálogo</a>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="mt-4">@csrf<button class="btn btn-mm">Cerrar sesión</button></form>
        </div>
    </div>
</section>
@endsection