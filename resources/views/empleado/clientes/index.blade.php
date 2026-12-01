@extends('layouts.app')
@section('title','Clientes | Mi Marca')
@section('content')
<section class="py-5" style="background:var(--mm-cream)"><div class="container"><span class="eyebrow">Administración</span><h1 class="section-title">Clientes</h1><p class="section-subtitle">Consulta y administra los clientes registrados.</p></div></section>
<section class="section"><div class="container">
<form class="row g-2 mb-4"><div class="col-md-5"><input class="form-control" name="buscar" value="{{ request('buscar') }}" placeholder="Nombre, correo o teléfono"></div><div class="col-md-3"><select class="form-select" name="estado"><option value="">Todos</option><option value="activo" @selected(request('estado')==='activo')>Activos</option><option value="inactivo" @selected(request('estado')==='inactivo')>Inactivos</option></select></div><div class="col"><button class="btn btn-mm">Buscar</button><a href="{{ route('empleado.clientes.index') }}" class="btn btn-outline-secondary">Limpiar</a></div></form>
<div class="service-card"><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Cliente</th><th>Correo</th><th>Teléfono</th><th>Reservaciones</th><th>Estado</th><th></th></tr></thead><tbody>
@forelse($clientes as $c)<tr><td>{{ $c->nombre_completo }}</td><td>{{ $c->correo }}</td><td>{{ $c->telefono ?: '—' }}</td><td>{{ $c->reservaciones_count }}</td><td><span class="badge text-bg-{{ $c->activo?'success':'secondary' }}">{{ $c->activo?'Activo':'Inactivo' }}</span></td><td><a class="btn btn-sm btn-outline-mm" href="{{ route('empleado.clientes.show',$c) }}">Ver</a></td></tr>
@empty<tr><td colspan="6" class="text-center py-4">No se encontraron clientes.</td></tr>@endforelse
</tbody></table></div>{{ $clientes->links() }}</div></div></section>
@endsection
